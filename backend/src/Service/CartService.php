<?php

namespace App\Service;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\CartRepository;
use App\Repository\CartItemRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service de gestion du panier
 * Gère toute la logique métier liée au panier d'achat
 */
class CartService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private CartRepository $cartRepository,
        private CartItemRepository $cartItemRepository,
        private PricingService $pricingService
    ) {}

    /**
     * Obtenir ou créer le panier d'un utilisateur
     *
     * @param User $user L'utilisateur
     * @return Cart Le panier de l'utilisateur
     */
    public function getOrCreateCart(User $user): Cart
    {
        // Chercher un panier existant pour cet utilisateur
        $cart = $this->cartRepository->findOneBy(['utilisateur' => $user]);

        // Si pas de panier, en créer un nouveau
        if (!$cart) {
            $cart = new Cart();
            $cart->setUtilisateur($user);
            $this->entityManager->persist($cart);
            $this->entityManager->flush();
        }

        return $cart;
    }

    /**
     * Ajouter un produit au panier
     *
     * @param User $user L'utilisateur
     * @param Product $product Le produit à ajouter
     * @param int $quantity La quantité
     * @return Cart Le panier mis à jour
     * @throws \Exception Si stock insuffisant
     */
    public function addItem(User $user, Product $product, int $quantity): Cart
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('La quantité doit être au moins 1');
        }

        // Vérifier le stock
        if ($product->getStockTotal() < $quantity) {
            throw new \Exception(sprintf(
                'Stock insuffisant pour le produit %s. Stock disponible: %d',
                $product->getNom(),
                $product->getStockTotal()
            ));
        }

        $cart = $this->getOrCreateCart($user);

        // Chercher si le produit existe déjà dans le panier
        $existingItem = $this->cartItemRepository->findOneBy([
            'panier' => $cart,
            'produit' => $product
        ]);

        if ($existingItem) {
            // Augmenter la quantité
            $newQuantity = $existingItem->getQuantite() + $quantity;
            
            // Vérifier le stock pour la nouvelle quantité
            if ($product->getStockTotal() < $newQuantity) {
                throw new \Exception(sprintf(
                    'Stock insuffisant. Vous avez déjà %d unités dans votre panier. Stock disponible: %d',
                    $existingItem->getQuantite(),
                    $product->getStockTotal()
                ));
            }

            $existingItem->setQuantite($newQuantity);
            $this->updateItemPrice($existingItem);
        } else {
            // Créer un nouvel article
            $cartItem = new CartItem();
            $cartItem->setPanier($cart);
            $cartItem->setProduit($product);
            $cartItem->setQuantite($quantity);
            
            // Calculer le prix avec les règles dégressives
            $unitPrice = $this->pricingService->calculatePrice($product, $quantity);
            $cartItem->setPrixUnitaire($unitPrice);

            $this->entityManager->persist($cartItem);
        }

        // Mettre à jour la date de modification du panier
        $cart->setDateModification(new \DateTime());
        
        $this->entityManager->flush();

        return $cart;
    }

    /**
     * Mettre à jour la quantité d'un article du panier
     *
     * @param User $user L'utilisateur
     * @param int $itemId L'ID de l'article
     * @param int $quantity La nouvelle quantité
     * @return Cart Le panier mis à jour
     * @throws \Exception Si l'article n'existe pas ou stock insuffisant
     */
    public function updateItemQuantity(User $user, int $itemId, int $quantity): Cart
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('La quantité doit être au moins 1');
        }

        $cart = $this->getOrCreateCart($user);
        $cartItem = $this->cartItemRepository->find($itemId);

        if (!$cartItem || $cartItem->getPanier() !== $cart) {
            throw new \Exception('Article non trouvé dans votre panier');
        }

        $product = $cartItem->getProduit();

        // Vérifier le stock
        if ($product->getStockTotal() < $quantity) {
            throw new \Exception(sprintf(
                'Stock insuffisant. Stock disponible: %d',
                $product->getStockTotal()
            ));
        }

        $cartItem->setQuantite($quantity);
        $this->updateItemPrice($cartItem);

        $cart->setDateModification(new \DateTime());
        $this->entityManager->flush();

        return $cart;
    }

    /**
     * Supprimer un article du panier
     *
     * @param User $user L'utilisateur
     * @param int $itemId L'ID de l'article
     * @return Cart Le panier mis à jour
     * @throws \Exception Si l'article n'existe pas
     */
    public function removeItem(User $user, int $itemId): Cart
    {
        $cart = $this->getOrCreateCart($user);
        $cartItem = $this->cartItemRepository->find($itemId);

        if (!$cartItem || $cartItem->getPanier() !== $cart) {
            throw new \Exception('Article non trouvé dans votre panier');
        }

        $this->entityManager->remove($cartItem);
        
        $cart->setDateModification(new \DateTime());
        $this->entityManager->flush();

        return $cart;
    }

    /**
     * Vider complètement le panier
     *
     * @param User $user L'utilisateur
     * @return void
     */
    public function clearCart(User $user): void
    {
        $cart = $this->getOrCreateCart($user);

        foreach ($cart->getItems() as $item) {
            $this->entityManager->remove($item);
        }

        $cart->setDateModification(new \DateTime());
        $this->entityManager->flush();
    }

    /**
     * Calculer les totaux du panier
     *
     * @param Cart $cart Le panier
     * @return array Les totaux détaillés
     */
    public function calculateTotals(Cart $cart): array
    {
        $sousTotal = 0;
        $totalEconomies = 0;
        $totalArticles = 0;
        $items = [];

        foreach ($cart->getItems() as $item) {
            $product = $item->getProduit();
            $quantity = $item->getQuantite();
            
            // Prix actuel avec remise
            $actualPrice = $item->getPrixUnitaire();
            $itemTotal = $actualPrice * $quantity;
            
            // Prix de base sans remise
            $basePrice = $product->getPrixBase();
            $basePriceTotal = $basePrice * $quantity;
            
            // Économies
            $savings = $basePriceTotal - $itemTotal;

            $sousTotal += $itemTotal;
            $totalEconomies += $savings;
            $totalArticles += $quantity;

            $items[] = [
                'product_id' => $product->getId(),
                'product_name' => $product->getNom(),
                'quantity' => $quantity,
                'base_price' => round($basePrice, 2),
                'actual_price' => round($actualPrice, 2),
                'item_total' => round($itemTotal, 2),
                'savings' => round($savings, 2)
            ];
        }

        // Calculer les frais de livraison (logique à personnaliser)
        $fraisLivraison = $this->calculateShippingCost($sousTotal);

        // Total final
        $total = $sousTotal + $fraisLivraison;

        return [
            'sous_total' => round($sousTotal, 2),
            'total_economies' => round($totalEconomies, 2),
            'frais_livraison' => round($fraisLivraison, 2),
            'total' => round($total, 2),
            'total_articles' => $totalArticles,
            'items_count' => count($items),
            'items_details' => $items
        ];
    }

    /**
     * Mettre à jour le prix d'un article selon les règles dégressives
     *
     * @param CartItem $cartItem L'article du panier
     * @return void
     */
    private function updateItemPrice(CartItem $cartItem): void
    {
        $product = $cartItem->getProduit();
        $quantity = $cartItem->getQuantite();
        
        // Recalculer le prix unitaire avec les règles dégressives
        $newUnitPrice = $this->pricingService->calculatePrice($product, $quantity);
        $cartItem->setPrixUnitaire($newUnitPrice);
    }

    /**
     * Calculer les frais de livraison
     * À personnaliser selon la logique métier
     *
     * @param float $sousTotal Le sous-total du panier
     * @return float Les frais de livraison
     */
    private function calculateShippingCost(float $sousTotal): float
    {
        // Exemple de logique:
        // - Gratuit au-dessus de 500€
        // - 15€ entre 100€ et 500€
        // - 25€ en dessous de 100€
        
        if ($sousTotal >= 500) {
            return 0;
        } elseif ($sousTotal >= 100) {
            return 15;
        } else {
            return 25;
        }
    }

    /**
     * Vérifier la disponibilité de tous les produits du panier
     *
     * @param Cart $cart Le panier
     * @return array Résultats de la vérification
     */
    public function checkAvailability(Cart $cart): array
    {
        $unavailableItems = [];
        $allAvailable = true;

        foreach ($cart->getItems() as $item) {
            $product = $item->getProduit();
            $requestedQuantity = $item->getQuantite();

            if (!$product->isActif()) {
                $allAvailable = false;
                $unavailableItems[] = [
                    'item_id' => $item->getId(),
                    'product_id' => $product->getId(),
                    'product_name' => $product->getNom(),
                    'reason' => 'Produit non disponible',
                    'requested_quantity' => $requestedQuantity,
                    'available_stock' => 0
                ];
            } elseif ($product->getStockTotal() < $requestedQuantity) {
                $allAvailable = false;
                $unavailableItems[] = [
                    'item_id' => $item->getId(),
                    'product_id' => $product->getId(),
                    'product_name' => $product->getNom(),
                    'reason' => 'Stock insuffisant',
                    'requested_quantity' => $requestedQuantity,
                    'available_stock' => $product->getStockTotal()
                ];
            }
        }

        return [
            'all_available' => $allAvailable,
            'unavailable_items' => $unavailableItems,
            'checked_items_count' => count($cart->getItems())
        ];
    }

    /**
     * Obtenir le nombre d'articles dans le panier
     *
     * @param User $user L'utilisateur
     * @return int Le nombre d'articles
     */
    public function getItemsCount(User $user): int
    {
        $cart = $this->getOrCreateCart($user);
        return count($cart->getItems());
    }

    /**
     * Obtenir la quantité totale de produits dans le panier
     *
     * @param User $user L'utilisateur
     * @return int La quantité totale
     */
    public function getTotalQuantity(User $user): int
    {
        $cart = $this->getOrCreateCart($user);
        $total = 0;

        foreach ($cart->getItems() as $item) {
            $total += $item->getQuantite();
        }

        return $total;
    }

    /**
     * Vérifier si le panier est vide
     *
     * @param User $user L'utilisateur
     * @return bool True si le panier est vide
     */
    public function isEmpty(User $user): bool
    {
        return $this->getItemsCount($user) === 0;
    }

    /**
     * Obtenir les suggestions d'économies pour le panier
     * Propose d'acheter plus pour bénéficier de meilleurs prix
     *
     * @param Cart $cart Le panier
     * @return array Suggestions d'économies
     */
    public function getSavingsSuggestions(Cart $cart): array
    {
        $suggestions = [];

        foreach ($cart->getItems() as $item) {
            $product = $item->getProduit();
            $currentQuantity = $item->getQuantite();

            $nextTier = $this->pricingService->suggestNextTier($product, $currentQuantity);

            if ($nextTier) {
                $suggestions[] = [
                    'product_id' => $product->getId(),
                    'product_name' => $product->getNom(),
                    'current_quantity' => $currentQuantity,
                    'suggestion' => $nextTier
                ];
            }
        }

        return $suggestions;
    }

    /**
     * Mettre à jour tous les prix du panier selon les règles actuelles
     * Utile après une modification des prix ou des règles dégressives
     *
     * @param Cart $cart Le panier
     * @return void
     */
    public function refreshPrices(Cart $cart): void
    {
        foreach ($cart->getItems() as $item) {
            $this->updateItemPrice($item);
        }

        $cart->setDateModification(new \DateTime());
        $this->entityManager->flush();
    }
}
