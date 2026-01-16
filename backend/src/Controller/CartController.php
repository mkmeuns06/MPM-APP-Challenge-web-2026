<?php

namespace App\Controller;

use App\Entity\Panier;
use App\Entity\LignePanier;
use App\Repository\PanierRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/cart')]
class CartController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private PanierRepository $panierRepository,
        private ProductRepository $productRepository
    ) {}

    /**
     * Récupérer le panier de l'utilisateur connecté
     */
    #[Route('', name: 'api_cart_get', methods: ['GET'])]
    public function get(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        // Récupérer ou créer le panier de l'utilisateur
        $cart = $this->panierRepository->findOneBy(['user' => $user]);
        
        if (!$cart) {
            // Créer un panier vide si n'existe pas
            $cart = new Panier();
            $cart->setUser($user);
            $cart->setDateCreation(new \DateTime());
            $this->entityManager->persist($cart);
            $this->entityManager->flush();
        }

        return $this->json($this->formatCartResponse($cart));
    }

    /**
     * Ajouter un produit au panier
     */
    #[Route('/items', name: 'api_cart_add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['product_id']) || !isset($data['quantity'])) {
            return $this->json(['error' => 'Données manquantes'], Response::HTTP_BAD_REQUEST);
        }

        $product = $this->productRepository->find($data['product_id']);
        if (!$product) {
            return $this->json(['error' => 'Produit introuvable'], Response::HTTP_NOT_FOUND);
        }

        // Récupérer ou créer le panier
        $cart = $this->panierRepository->findOneBy(['user' => $user]);
        if (!$cart) {
            $cart = new Panier();
            $cart->setUser($user);
            $cart->setDateCreation(new \DateTime());
            $this->entityManager->persist($cart);
        }

        // Vérifier si le produit est déjà dans le panier
        $existingItem = $cart->getLignes()->findFirst(
            function($key, $element) use ($product) {
                return $element->getProduit()->getId() === $product->getId();
            }
        );

        if ($existingItem) {
            // Augmenter la quantité
            $existingItem->setQuantite($existingItem->getQuantite() + $data['quantity']);
        } else {
            // Ajouter une nouvelle ligne
            $newItem = new LignePanier();
            $newItem->setPanier($cart);
            $newItem->setProduit($product);
            $newItem->setQuantite($data['quantity']);
            $newItem->setPrixUnitaire((string)$product->getPrixUnitaire());
            $this->entityManager->persist($newItem);
        }

        $this->entityManager->flush();

        return $this->json($this->formatCartResponse($cart), Response::HTTP_CREATED);
    }

    /**
     * Mettre à jour la quantité d'un article
     */
    #[Route('/items/{itemId}', name: 'api_cart_update', methods: ['PUT'])]
    public function update(int $itemId, Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['quantity']) || $data['quantity'] < 1) {
            return $this->json(['error' => 'Quantité invalide'], Response::HTTP_BAD_REQUEST);
        }

        $cart = $this->panierRepository->findOneBy(['user' => $user]);
        if (!$cart) {
            return $this->json(['error' => 'Panier introuvable'], Response::HTTP_NOT_FOUND);
        }

        // Trouver l'article dans le panier
        $item = $cart->getLignes()->findFirst(function($key, $element) use ($itemId) {
            return $element->getId() === $itemId;
        });

        if (!$item) {
            return $this->json(['error' => 'Article non trouvé'], Response::HTTP_NOT_FOUND);
        }

        $item->setQuantite($data['quantity']);
        $this->entityManager->flush();

        return $this->json($this->formatCartResponse($cart));
    }

    /**
     * Supprimer un produit du panier
     */
    #[Route('/items/{itemId}', name: 'api_cart_remove', methods: ['DELETE'])]
    public function remove(int $itemId): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $cart = $this->panierRepository->findOneBy(['user' => $user]);
        if (!$cart) {
            return $this->json(['error' => 'Panier introuvable'], Response::HTTP_NOT_FOUND);
        }

        // Trouver et supprimer l'article
        $item = $cart->getLignes()->findFirst(function($key, $element) use ($itemId) {
            return $element->getId() === $itemId;
        });

        if (!$item) {
            return $this->json(['error' => 'Article non trouvé'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($item);
        $this->entityManager->flush();

        return $this->json($this->formatCartResponse($cart));
    }

    /**
     * Vider le panier
     */
    #[Route('/clear', name: 'api_cart_clear', methods: ['POST'])]
    public function clear(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $cart = $this->panierRepository->findOneBy(['user' => $user]);
        if (!$cart) {
            return $this->json(['error' => 'Panier introuvable'], Response::HTTP_NOT_FOUND);
        }

        // Supprimer tous les articles du panier
        foreach ($cart->getLignes() as $item) {
            $this->entityManager->remove($item);
        }

        $this->entityManager->flush();

        return $this->json($this->formatCartResponse($cart));
    }

    /**
     * Formater la réponse du panier
     */
    private function formatCartResponse(Panier $cart): array
    {
        $items = [];
        $total = 0;
        $itemCount = 0;

        foreach ($cart->getLignes() as $item) {
            $product = $item->getProduit();
            $prixUnitaire = (float)$item->getPrixUnitaire();
            $itemTotal = $prixUnitaire * $item->getQuantite();
            
            $items[] = [
                'id' => $item->getId(),
                'produit' => [
                    'id' => $product->getId(),
                    'nom' => $product->getNom(),
                    'prix_unitaire' => $product->getPrixUnitaire(),
                    'image_principale' => $product->getImagePrincipale()
                ],
                'quantite' => $item->getQuantite(),
                'prix_unitaire_applique' => $prixUnitaire,
                'prix_total' => $itemTotal
            ];

            $total += $itemTotal;
            $itemCount += $item->getQuantite();
        }

        return [
            'items' => $items,
            'total' => round($total, 2),
            'nombre_items' => $itemCount
        ];
    }
}