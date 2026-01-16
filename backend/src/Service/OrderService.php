<?php

namespace App\Service;

use App\Entity\Address;
use App\Entity\Cart;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use App\Entity\StockMovement;
use App\Repository\OrderRepository;
use App\Repository\StockMovementRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service de gestion des commandes
 * Gère toute la logique métier liée aux commandes
 */
class OrderService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private OrderRepository $orderRepository,
        private StockMovementRepository $stockMovementRepository,
        private CartService $cartService,
        private PricingService $pricingService,
        private StockService $stockService
    ) {}

    /**
     * Créer une commande à partir du panier
     *
     * @param User $user L'utilisateur
     * @param Address $addressLivraison L'adresse de livraison
     * @param Address $addressFacturation L'adresse de facturation
     * @param string|null $notes Notes optionnelles
     * @return Order La commande créée
     * @throws \Exception Si le panier est vide ou stock insuffisant
     */
    public function createOrderFromCart(
        User $user,
        Address $addressLivraison,
        Address $addressFacturation,
        ?string $notes = null
    ): Order {
        // Récupérer le panier
        $cart = $this->cartService->getOrCreateCart($user);

        // Vérifier que le panier n'est pas vide
        if ($cart->getItems()->isEmpty()) {
            throw new \Exception('Le panier est vide');
        }

        // Vérifier la disponibilité des produits
        $availability = $this->cartService->checkAvailability($cart);
        if (!$availability['all_available']) {
            throw new \Exception('Certains produits ne sont plus disponibles en quantité suffisante');
        }

        // Calculer les totaux
        $totals = $this->cartService->calculateTotals($cart);

        // Créer la commande
        $order = new Order();
        $order->setUtilisateur($user);
        $order->setAdresseLivraison($addressLivraison);
        $order->setAdresseFacturation($addressFacturation);
        $order->setStatut('en_attente');
        $order->setNotes($notes);
        
        // Générer un numéro de commande unique
        $order->setNumeroCommande($this->generateOrderNumber());

        // Définir les montants
        $order->setSousTotal($totals['sous_total']);
        $order->setFraisLivraison($totals['frais_livraison']);
        $order->setMontantTotal($totals['total']);

        $this->entityManager->persist($order);

        // Créer les articles de la commande et mettre à jour le stock
        foreach ($cart->getItems() as $cartItem) {
            $orderItem = new OrderItem();
            $orderItem->setCommande($order);
            $orderItem->setProduit($cartItem->getProduit());
            $orderItem->setQuantite($cartItem->getQuantite());
            $orderItem->setPrixUnitaire($cartItem->getPrixUnitaire());

            $this->entityManager->persist($orderItem);

            // Réserver le stock
            $this->stockService->reserveStock(
                $cartItem->getProduit(),
                $cartItem->getQuantite(),
                $order
            );
        }

        // Vider le panier
        $this->cartService->clearCart($user);

        $this->entityManager->flush();

        return $order;
    }

    /**
     * Confirmer une commande
     * Change le statut en "confirmee" et envoie une notification
     *
     * @param Order $order La commande
     * @return void
     */
    public function confirmOrder(Order $order): void
    {
        if ($order->getStatut() !== 'en_attente') {
            throw new \Exception('Seules les commandes en attente peuvent être confirmées');
        }

        $order->setStatut('confirmee');
        $this->entityManager->flush();

        // TODO: Envoyer email de confirmation
    }

    /**
     * Annuler une commande
     * Remet le stock en disponibilité
     *
     * @param Order $order La commande
     * @param string|null $reason Raison de l'annulation
     * @return void
     * @throws \Exception Si la commande ne peut pas être annulée
     */
    public function cancelOrder(Order $order, ?string $reason = null): void
    {
        // Vérifier que la commande peut être annulée
        if (!in_array($order->getStatut(), ['en_attente', 'confirmee'])) {
            throw new \Exception('Cette commande ne peut plus être annulée');
        }

        // Libérer le stock réservé
        foreach ($order->getArticles() as $orderItem) {
            $this->stockService->releaseReservedStock(
                $orderItem->getProduit(),
                $orderItem->getQuantite(),
                $order
            );
        }

        // Mettre à jour le statut
        $order->setStatut('annulee');
        
        // Ajouter la raison dans les notes si fournie
        if ($reason) {
            $currentNotes = $order->getNotes() ?? '';
            $order->setNotes($currentNotes . "\nAnnulation: " . $reason);
        }

        $this->entityManager->flush();

        // TODO: Envoyer email d'annulation
    }

    /**
     * Marquer une commande comme en préparation
     *
     * @param Order $order La commande
     * @return void
     */
    public function prepareOrder(Order $order): void
    {
        if ($order->getStatut() !== 'confirmee') {
            throw new \Exception('Seules les commandes confirmées peuvent être préparées');
        }

        $order->setStatut('en_preparation');
        $this->entityManager->flush();
    }

    /**
     * Expédier une commande
     * Déduit définitivement le stock et ajoute les informations de suivi
     *
     * @param Order $order La commande
     * @param string $transporteur Le nom du transporteur
     * @param string $numeroSuivi Le numéro de suivi
     * @param \DateTime|null $dateLivraisonEstimee Date de livraison estimée
     * @return void
     */
    public function shipOrder(
        Order $order,
        string $transporteur,
        string $numeroSuivi,
        ?\DateTime $dateLivraisonEstimee = null
    ): void {
        if ($order->getStatut() !== 'en_preparation') {
            throw new \Exception('Seules les commandes en préparation peuvent être expédiées');
        }

        // Déduire définitivement le stock
        foreach ($order->getArticles() as $orderItem) {
            $this->stockService->deductStock(
                $orderItem->getProduit(),
                $orderItem->getQuantite(),
                $order
            );
        }

        // Mettre à jour les informations d'expédition
        $order->setStatut('expediee');
        $order->setTransporteur($transporteur);
        $order->setNumeroSuivi($numeroSuivi);
        $order->setDateExpedition(new \DateTime());
        
        if ($dateLivraisonEstimee) {
            $order->setDateLivraisonEstimee($dateLivraisonEstimee);
        }

        $this->entityManager->flush();

        // TODO: Envoyer email d'expédition avec tracking
    }

    /**
     * Marquer une commande comme livrée
     *
     * @param Order $order La commande
     * @return void
     */
    public function deliverOrder(Order $order): void
    {
        if ($order->getStatut() !== 'expediee') {
            throw new \Exception('Seules les commandes expédiées peuvent être livrées');
        }

        $order->setStatut('livree');
        $order->setDateLivraison(new \DateTime());

        $this->entityManager->flush();

        // TODO: Envoyer email de confirmation de livraison
    }

    /**
     * Générer un numéro de commande unique
     *
     * @return string Le numéro de commande
     */
    private function generateOrderNumber(): string
    {
        // Format: MPM-YYYYMMDD-XXXXX
        // Exemple: MPM-20250114-00001
        
        $date = date('Ymd');
        
        // Compter les commandes du jour
        $todayStart = new \DateTime('today');
        $todayEnd = new \DateTime('tomorrow');
        
        $todayOrdersCount = $this->orderRepository->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->where('o.dateCommande >= :start')
            ->andWhere('o.dateCommande < :end')
            ->setParameter('start', $todayStart)
            ->setParameter('end', $todayEnd)
            ->getQuery()
            ->getSingleScalarResult();
        
        $sequence = str_pad($todayOrdersCount + 1, 5, '0', STR_PAD_LEFT);
        
        return sprintf('MPM-%s-%s', $date, $sequence);
    }

    /**
     * Obtenir les commandes d'un utilisateur avec filtres
     *
     * @param User $user L'utilisateur
     * @param array $filters Filtres optionnels
     * @param int $page Page courante
     * @param int $limit Nombre d'éléments par page
     * @return array Tableau de commandes et informations de pagination
     */
    public function getUserOrders(User $user, array $filters = [], int $page = 1, int $limit = 10): array
    {
        $offset = ($page - 1) * $limit;
        
        $criteria = ['utilisateur' => $user];
        
        if (isset($filters['status'])) {
            $criteria['statut'] = $filters['status'];
        }

        $orders = $this->orderRepository->findBy(
            $criteria,
            ['dateCommande' => 'DESC'],
            $limit,
            $offset
        );

        $total = $this->orderRepository->count($criteria);

        return [
            'orders' => $orders,
            'total' => $total,
            'page' => $page,
            'pages' => ceil($total / $limit),
            'limit' => $limit
        ];
    }

    /**
     * Obtenir les statistiques de commandes d'un utilisateur
     *
     * @param User $user L'utilisateur
     * @return array Statistiques
     */
    public function getUserOrderStats(User $user): array
    {
        $allOrders = $this->orderRepository->findBy(['utilisateur' => $user]);

        $stats = [
            'total_orders' => count($allOrders),
            'total_spent' => 0,
            'by_status' => [
                'en_attente' => 0,
                'confirmee' => 0,
                'en_preparation' => 0,
                'expediee' => 0,
                'livree' => 0,
                'annulee' => 0
            ],
            'average_order_value' => 0
        ];

        foreach ($allOrders as $order) {
            $status = $order->getStatut();
            $stats['by_status'][$status] = ($stats['by_status'][$status] ?? 0) + 1;
            
            if ($status !== 'annulee') {
                $stats['total_spent'] += $order->getMontantTotal();
            }
        }

        $completedOrders = $stats['total_orders'] - $stats['by_status']['annulee'];
        if ($completedOrders > 0) {
            $stats['average_order_value'] = $stats['total_spent'] / $completedOrders;
        }

        $stats['total_spent'] = round($stats['total_spent'], 2);
        $stats['average_order_value'] = round($stats['average_order_value'], 2);

        return $stats;
    }

    /**
     * Vérifier si un utilisateur a commandé un produit spécifique
     *
     * @param User $user L'utilisateur
     * @param int $productId L'ID du produit
     * @return bool True si le produit a été commandé
     */
    public function hasUserOrderedProduct(User $user, int $productId): bool
    {
        $result = $this->entityManager->createQuery(
            'SELECT COUNT(oi.id) FROM App\Entity\OrderItem oi
             JOIN oi.commande o
             WHERE o.utilisateur = :user
             AND oi.produit = :productId
             AND o.statut != :cancelled'
        )
        ->setParameter('user', $user)
        ->setParameter('productId', $productId)
        ->setParameter('cancelled', 'annulee')
        ->getSingleScalarResult();

        return $result > 0;
    }

    /**
     * Calculer le temps moyen de livraison pour un transporteur
     *
     * @param string $transporteur Le nom du transporteur
     * @return float|null Nombre moyen de jours ou null
     */
    public function getAverageDeliveryTime(string $transporteur): ?float
    {
        $orders = $this->orderRepository->findBy([
            'transporteur' => $transporteur,
            'statut' => 'livree'
        ]);

        if (empty($orders)) {
            return null;
        }

        $totalDays = 0;
        $count = 0;

        foreach ($orders as $order) {
            $shipDate = $order->getDateExpedition();
            $deliveryDate = $order->getDateLivraison();

            if ($shipDate && $deliveryDate) {
                $diff = $shipDate->diff($deliveryDate);
                $totalDays += $diff->days;
                $count++;
            }
        }

        return $count > 0 ? round($totalDays / $count, 1) : null;
    }

    /**
     * Obtenir les commandes récentes (derniers 30 jours)
     *
     * @param User $user L'utilisateur
     * @return array Les commandes récentes
     */
    public function getRecentOrders(User $user): array
    {
        $thirtyDaysAgo = new \DateTime('-30 days');

        return $this->orderRepository->createQueryBuilder('o')
            ->where('o.utilisateur = :user')
            ->andWhere('o.dateCommande >= :date')
            ->setParameter('user', $user)
            ->setParameter('date', $thirtyDaysAgo)
            ->orderBy('o.dateCommande', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Générer une facture pour une commande
     * Retourne les données nécessaires pour créer le PDF
     *
     * @param Order $order La commande
     * @return array Données de la facture
     */
    public function generateInvoiceData(Order $order): array
    {
        return [
            'order_number' => $order->getNumeroCommande(),
            'order_date' => $order->getDateCommande(),
            'customer' => [
                'name' => $order->getUtilisateur()->getNom() . ' ' . $order->getUtilisateur()->getPrenom(),
                'email' => $order->getUtilisateur()->getEmail(),
                'phone' => $order->getUtilisateur()->getTelephone(),
                'company' => $order->getUtilisateur()->getEntreprise(),
                'siret' => $order->getUtilisateur()->getSiret()
            ],
            'billing_address' => [
                'line1' => $order->getAdresseFacturation()->getLigne1(),
                'line2' => $order->getAdresseFacturation()->getLigne2(),
                'postal_code' => $order->getAdresseFacturation()->getCodePostal(),
                'city' => $order->getAdresseFacturation()->getVille(),
                'country' => $order->getAdresseFacturation()->getPays()
            ],
            'shipping_address' => [
                'line1' => $order->getAdresseLivraison()->getLigne1(),
                'line2' => $order->getAdresseLivraison()->getLigne2(),
                'postal_code' => $order->getAdresseLivraison()->getCodePostal(),
                'city' => $order->getAdresseLivraison()->getVille(),
                'country' => $order->getAdresseLivraison()->getPays()
            ],
            'items' => array_map(function (OrderItem $item) {
                return [
                    'name' => $item->getProduit()->getNom(),
                    'reference' => $item->getProduit()->getReference(),
                    'quantity' => $item->getQuantite(),
                    'unit_price' => $item->getPrixUnitaire(),
                    'total' => $item->getSousTotal()
                ];
            }, $order->getArticles()->toArray()),
            'totals' => [
                'subtotal' => $order->getSousTotal(),
                'shipping' => $order->getFraisLivraison(),
                'total' => $order->getMontantTotal()
            ]
        ];
    }
}
