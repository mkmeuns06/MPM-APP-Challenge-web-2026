<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\Product;
use App\Entity\StockMovement;
use App\Repository\StockMovementRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service de gestion des stocks
 * Gère toute la logique métier liée aux stocks et mouvements de stock
 */
class StockService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private StockMovementRepository $stockMovementRepository
    ) {}

    /**
     * Réserver du stock pour une commande
     * Le stock réservé n'est plus disponible pour d'autres commandes
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité à réserver
     * @param Order $order La commande associée
     * @return void
     * @throws \Exception Si stock insuffisant
     */
    public function reserveStock(Product $product, int $quantity, Order $order): void
    {
        if ($product->getStockTotal() < $quantity) {
            throw new \Exception(sprintf(
                'Stock insuffisant pour le produit %s. Disponible: %d, Demandé: %d',
                $product->getNom(),
                $product->getStockTotal(),
                $quantity
            ));
        }

        // Créer un mouvement de stock de type réservation
        $movement = new StockMovement();
        $movement->setProduit($product);
        $movement->setType('reservation');
        $movement->setQuantite(-$quantity); // Négatif car on diminue le stock disponible
        $movement->setCommande($order);
        $movement->setMotif(sprintf('Réservation pour commande %s', $order->getNumeroCommande()));

        $this->entityManager->persist($movement);

        // Mettre à jour le stock du produit
        $product->setStockTotal($product->getStockTotal() - $quantity);

        $this->entityManager->flush();
    }

    /**
     * Libérer le stock réservé (en cas d'annulation)
     * Remet le stock en disponibilité
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité à libérer
     * @param Order $order La commande associée
     * @return void
     */
    public function releaseReservedStock(Product $product, int $quantity, Order $order): void
    {
        // Créer un mouvement de stock de type libération
        $movement = new StockMovement();
        $movement->setProduit($product);
        $movement->setType('liberation');
        $movement->setQuantite($quantity); // Positif car on augmente le stock
        $movement->setCommande($order);
        $movement->setMotif(sprintf('Libération suite annulation commande %s', $order->getNumeroCommande()));

        $this->entityManager->persist($movement);

        // Mettre à jour le stock du produit
        $product->setStockTotal($product->getStockTotal() + $quantity);

        $this->entityManager->flush();
    }

    /**
     * Déduire définitivement le stock (après expédition)
     * 
     * @param Product $product Le produit
     * @param int $quantity La quantité à déduire
     * @param Order $order La commande associée
     * @return void
     */
    public function deductStock(Product $product, int $quantity, Order $order): void
    {
        // Créer un mouvement de stock de type sortie
        $movement = new StockMovement();
        $movement->setProduit($product);
        $movement->setType('sortie');
        $movement->setQuantite(-$quantity); // Négatif
        $movement->setCommande($order);
        $movement->setMotif(sprintf('Expédition commande %s', $order->getNumeroCommande()));

        $this->entityManager->persist($movement);
        $this->entityManager->flush();
    }

    /**
     * Ajouter du stock (réapprovisionnement)
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité à ajouter
     * @param string $motif Le motif de l'ajout
     * @param string|null $reference Référence fournisseur ou bon de livraison
     * @return void
     */
    public function addStock(Product $product, int $quantity, string $motif, ?string $reference = null): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('La quantité doit être positive');
        }

        // Créer un mouvement de stock de type entrée
        $movement = new StockMovement();
        $movement->setProduit($product);
        $movement->setType('entree');
        $movement->setQuantite($quantity); // Positif
        $movement->setMotif($motif);
        
        if ($reference) {
            $movement->setMotif($movement->getMotif() . ' - Ref: ' . $reference);
        }

        $this->entityManager->persist($movement);

        // Mettre à jour le stock du produit
        $product->setStockTotal($product->getStockTotal() + $quantity);

        $this->entityManager->flush();
    }

    /**
     * Ajuster le stock (correction d'inventaire)
     *
     * @param Product $product Le produit
     * @param int $newQuantity La nouvelle quantité en stock
     * @param string $motif Le motif de l'ajustement
     * @return void
     */
    public function adjustStock(Product $product, int $newQuantity, string $motif): void
    {
        if ($newQuantity < 0) {
            throw new \InvalidArgumentException('La quantité ne peut pas être négative');
        }

        $currentStock = $product->getStockTotal();
        $difference = $newQuantity - $currentStock;

        if ($difference === 0) {
            return; // Pas de changement
        }

        // Créer un mouvement de stock de type ajustement
        $movement = new StockMovement();
        $movement->setProduit($product);
        $movement->setType('ajustement');
        $movement->setQuantite($difference); // Peut être positif ou négatif
        $movement->setMotif($motif);

        $this->entityManager->persist($movement);

        // Mettre à jour le stock du produit
        $product->setStockTotal($newQuantity);

        $this->entityManager->flush();
    }

    /**
     * Vérifier si un produit est en stock
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité demandée
     * @return bool True si disponible
     */
    public function isAvailable(Product $product, int $quantity = 1): bool
    {
        return $product->getStockTotal() >= $quantity;
    }

    /**
     * Obtenir l'historique des mouvements de stock d'un produit
     *
     * @param Product $product Le produit
     * @param int $limit Nombre de mouvements à retourner
     * @return array Les mouvements de stock
     */
    public function getStockHistory(Product $product, int $limit = 50): array
    {
        return $this->stockMovementRepository->findBy(
            ['produit' => $product],
            ['dateCreation' => 'DESC'],
            $limit
        );
    }

    /**
     * Calculer le stock moyen sur une période
     *
     * @param Product $product Le produit
     * @param \DateTime $startDate Date de début
     * @param \DateTime $endDate Date de fin
     * @return float Le stock moyen
     */
    public function getAverageStock(Product $product, \DateTime $startDate, \DateTime $endDate): float
    {
        $movements = $this->stockMovementRepository->createQueryBuilder('sm')
            ->where('sm.produit = :product')
            ->andWhere('sm.dateCreation BETWEEN :start AND :end')
            ->setParameter('product', $product)
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->orderBy('sm.dateCreation', 'ASC')
            ->getQuery()
            ->getResult();

        if (empty($movements)) {
            return $product->getStockTotal();
        }

        // Calculer le stock à chaque mouvement
        $currentStock = $product->getStockTotal();
        $stockSnapshots = [$currentStock];

        // Remonter dans le temps
        foreach (array_reverse($movements) as $movement) {
            $currentStock -= $movement->getQuantite();
            $stockSnapshots[] = $currentStock;
        }

        return round(array_sum($stockSnapshots) / count($stockSnapshots), 2);
    }

    /**
     * Obtenir les produits avec stock faible
     *
     * @param int $threshold Seuil de stock (par défaut 10)
     * @return array Produits avec stock faible
     */
    public function getLowStockProducts(int $threshold = 10): array
    {
        return $this->entityManager->getRepository(Product::class)
            ->createQueryBuilder('p')
            ->where('p.stockTotal <= :threshold')
            ->andWhere('p.stockTotal > 0')
            ->andWhere('p.actif = true')
            ->setParameter('threshold', $threshold)
            ->orderBy('p.stockTotal', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits en rupture de stock
     *
     * @return array Produits en rupture
     */
    public function getOutOfStockProducts(): array
    {
        return $this->entityManager->getRepository(Product::class)
            ->createQueryBuilder('p')
            ->where('p.stockTotal = 0')
            ->andWhere('p.actif = true')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calculer le taux de rotation du stock (turnover)
     * Indique combien de fois le stock est renouvelé sur une période
     *
     * @param Product $product Le produit
     * @param \DateTime $startDate Date de début
     * @param \DateTime $endDate Date de fin
     * @return float Le taux de rotation
     */
    public function getStockTurnoverRate(Product $product, \DateTime $startDate, \DateTime $endDate): float
    {
        // Calculer le total des sorties (ventes)
        $totalSales = $this->stockMovementRepository->createQueryBuilder('sm')
            ->select('SUM(ABS(sm.quantite))')
            ->where('sm.produit = :product')
            ->andWhere('sm.type = :type')
            ->andWhere('sm.dateCreation BETWEEN :start AND :end')
            ->setParameter('product', $product)
            ->setParameter('type', 'sortie')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->getQuery()
            ->getSingleScalarResult();

        if (!$totalSales) {
            return 0.0;
        }

        // Calculer le stock moyen
        $averageStock = $this->getAverageStock($product, $startDate, $endDate);

        if ($averageStock === 0.0) {
            return 0.0;
        }

        // Taux de rotation = Ventes / Stock moyen
        return round($totalSales / $averageStock, 2);
    }

    /**
     * Prévoir le besoin de réapprovisionnement
     * Basé sur la vitesse de vente moyenne
     *
     * @param Product $product Le produit
     * @param int $daysToAnalyze Nombre de jours à analyser
     * @return array Prévisions
     */
    public function getReplenishmentForecast(Product $product, int $daysToAnalyze = 30): array
    {
        $startDate = new \DateTime("-{$daysToAnalyze} days");
        $endDate = new \DateTime();

        // Calculer le total des ventes sur la période
        $totalSales = $this->stockMovementRepository->createQueryBuilder('sm')
            ->select('SUM(ABS(sm.quantite))')
            ->where('sm.produit = :product')
            ->andWhere('sm.type IN (:types)')
            ->andWhere('sm.dateCreation BETWEEN :start AND :end')
            ->setParameter('product', $product)
            ->setParameter('types', ['sortie', 'reservation'])
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->getQuery()
            ->getSingleScalarResult();

        $totalSales = $totalSales ?: 0;

        // Calculer la vitesse de vente moyenne (unités/jour)
        $salesVelocity = $totalSales / $daysToAnalyze;

        // Calculer les jours de stock restants
        $currentStock = $product->getStockTotal();
        $daysOfStockRemaining = $salesVelocity > 0 ? $currentStock / $salesVelocity : PHP_INT_MAX;

        // Recommandation de réapprovisionnement
        $needsReplenishment = $daysOfStockRemaining < 7; // Si moins d'une semaine de stock

        // Quantité recommandée (pour 30 jours)
        $recommendedQuantity = ceil($salesVelocity * 30);

        return [
            'current_stock' => $currentStock,
            'sales_velocity' => round($salesVelocity, 2),
            'days_of_stock_remaining' => round($daysOfStockRemaining, 1),
            'needs_replenishment' => $needsReplenishment,
            'recommended_order_quantity' => $recommendedQuantity,
            'analysis_period_days' => $daysToAnalyze
        ];
    }

    /**
     * Obtenir le rapport de mouvement de stock par type
     *
     * @param \DateTime $startDate Date de début
     * @param \DateTime $endDate Date de fin
     * @return array Rapport par type de mouvement
     */
    public function getStockMovementReport(\DateTime $startDate, \DateTime $endDate): array
    {
        $movements = $this->stockMovementRepository->createQueryBuilder('sm')
            ->select('sm.type, SUM(sm.quantite) as total_quantity, COUNT(sm.id) as movement_count')
            ->where('sm.dateCreation BETWEEN :start AND :end')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->groupBy('sm.type')
            ->getQuery()
            ->getResult();

        $report = [];
        foreach ($movements as $movement) {
            $report[$movement['type']] = [
                'total_quantity' => abs((int) $movement['total_quantity']),
                'movement_count' => (int) $movement['movement_count']
            ];
        }

        return $report;
    }

    /**
     * Vérifier l'intégrité du stock
     * Compare le stock calculé vs le stock enregistré
     *
     * @param Product $product Le produit
     * @return array Résultat de la vérification
     */
    public function verifyStockIntegrity(Product $product): array
    {
        // Récupérer tous les mouvements
        $movements = $this->stockMovementRepository->findBy(
            ['produit' => $product],
            ['dateCreation' => 'ASC']
        );

        // Calculer le stock théorique
        $calculatedStock = 0;
        foreach ($movements as $movement) {
            $calculatedStock += $movement->getQuantite();
        }

        $recordedStock = $product->getStockTotal();
        $difference = $recordedStock - $calculatedStock;

        return [
            'product_id' => $product->getId(),
            'product_name' => $product->getNom(),
            'recorded_stock' => $recordedStock,
            'calculated_stock' => $calculatedStock,
            'difference' => $difference,
            'is_consistent' => $difference === 0,
            'total_movements' => count($movements)
        ];
    }
}
