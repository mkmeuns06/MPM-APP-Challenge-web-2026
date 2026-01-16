<?php

namespace App\Repository;

use App\Entity\StockMovement;
use App\Entity\Product;
use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StockMovement>
 */
class StockMovementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StockMovement::class);
    }

    /**
     * Obtenir l'historique des mouvements d'un produit
     */
    public function findByProduct(Product $product, int $limit = 50): array
    {
        return $this->createQueryBuilder('sm')
            ->where('sm.produit = :product')
            ->setParameter('product', $product)
            ->orderBy('sm.dateCreation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les mouvements par type
     */
    public function findByType(string $type, int $limit = 50): array
    {
        return $this->findBy(
            ['type' => $type],
            ['dateCreation' => 'DESC'],
            $limit
        );
    }

    /**
     * Obtenir les mouvements d'une commande
     */
    public function findByOrder(Order $order): array
    {
        return $this->findBy(
            ['commande' => $order],
            ['dateCreation' => 'DESC']
        );
    }

    /**
     * Obtenir les mouvements récents
     */
    public function findRecent(int $limit = 20): array
    {
        return $this->createQueryBuilder('sm')
            ->orderBy('sm.dateCreation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les mouvements d'une période
     */
    public function findByDateRange(\DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('sm')
            ->where('sm.dateCreation BETWEEN :start AND :end')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->orderBy('sm.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calculer le total des entrées pour un produit
     */
    public function getTotalEntries(Product $product, ?\DateTime $startDate = null, ?\DateTime $endDate = null): int
    {
        $qb = $this->createQueryBuilder('sm')
            ->select('SUM(sm.quantite)')
            ->where('sm.produit = :product')
            ->andWhere('sm.type = :type')
            ->andWhere('sm.quantite > 0')
            ->setParameter('product', $product)
            ->setParameter('type', 'entree');

        if ($startDate && $endDate) {
            $qb->andWhere('sm.dateCreation BETWEEN :start AND :end')
                ->setParameter('start', $startDate)
                ->setParameter('end', $endDate);
        }

        $result = $qb->getQuery()->getSingleScalarResult();
        return $result ? (int) $result : 0;
    }

    /**
     * Calculer le total des sorties pour un produit
     */
    public function getTotalExits(Product $product, ?\DateTime $startDate = null, ?\DateTime $endDate = null): int
    {
        $qb = $this->createQueryBuilder('sm')
            ->select('SUM(ABS(sm.quantite))')
            ->where('sm.produit = :product')
            ->andWhere('sm.type IN (:types)')
            ->setParameter('product', $product)
            ->setParameter('types', ['sortie', 'reservation']);

        if ($startDate && $endDate) {
            $qb->andWhere('sm.dateCreation BETWEEN :start AND :end')
                ->setParameter('start', $startDate)
                ->setParameter('end', $endDate);
        }

        $result = $qb->getQuery()->getSingleScalarResult();
        return $result ? (int) $result : 0;
    }

    /**
     * Obtenir les mouvements par type sur une période
     */
    public function getMovementsByType(\DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('sm')
            ->select('sm.type, SUM(ABS(sm.quantite)) as total_quantity, COUNT(sm.id) as movement_count')
            ->where('sm.dateCreation BETWEEN :start AND :end')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->groupBy('sm.type')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits avec le plus de mouvements
     */
    public function getMostActiveProducts(int $limit = 10): array
    {
        return $this->createQueryBuilder('sm')
            ->select('p.id, p.nom, COUNT(sm.id) as movement_count')
            ->join('sm.produit', 'p')
            ->groupBy('p.id')
            ->orderBy('movement_count', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les statistiques de mouvements
     */
    public function getMovementStats(\DateTime $startDate, \DateTime $endDate): array
    {
        $movements = $this->findByDateRange($startDate, $endDate);
        
        $stats = [
            'total_movements' => count($movements),
            'by_type' => [
                'entree' => 0,
                'sortie' => 0,
                'reservation' => 0,
                'liberation' => 0,
                'ajustement' => 0
            ],
            'total_quantity_in' => 0,
            'total_quantity_out' => 0
        ];

        foreach ($movements as $movement) {
            $type = $movement->getType();
            $quantity = $movement->getQuantite();
            
            $stats['by_type'][$type]++;
            
            if ($quantity > 0) {
                $stats['total_quantity_in'] += $quantity;
            } else {
                $stats['total_quantity_out'] += abs($quantity);
            }
        }

        return $stats;
    }

    /**
     * Obtenir les ajustements de stock (corrections d'inventaire)
     */
    public function findAdjustments(int $limit = 50): array
    {
        return $this->findBy(
            ['type' => 'ajustement'],
            ['dateCreation' => 'DESC'],
            $limit
        );
    }

    /**
     * Calculer le stock théorique d'un produit à une date donnée
     */
    public function calculateStockAtDate(Product $product, \DateTime $date): int
    {
        $movements = $this->createQueryBuilder('sm')
            ->where('sm.produit = :product')
            ->andWhere('sm.dateCreation <= :date')
            ->setParameter('product', $product)
            ->setParameter('date', $date)
            ->orderBy('sm.dateCreation', 'ASC')
            ->getQuery()
            ->getResult();

        $stock = 0;
        foreach ($movements as $movement) {
            $stock += $movement->getQuantite();
        }

        return $stock;
    }

    /**
     * Obtenir les mouvements de réservation pour une commande
     */
    public function findReservationsByOrder(Order $order): array
    {
        return $this->createQueryBuilder('sm')
            ->where('sm.commande = :order')
            ->andWhere('sm.type = :type')
            ->setParameter('order', $order)
            ->setParameter('type', 'reservation')
            ->getQuery()
            ->getResult();
    }

    /**
     * Rechercher des mouvements par motif
     */
    public function searchByMotif(string $query): array
    {
        return $this->createQueryBuilder('sm')
            ->where('sm.motif LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('sm.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les mouvements négatifs importants (sorties massives)
     */
    public function findLargeExits(int $threshold = 100, int $limit = 20): array
    {
        return $this->createQueryBuilder('sm')
            ->where('sm.quantite < :threshold')
            ->setParameter('threshold', -$threshold)
            ->orderBy('sm.quantite', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les mouvements positifs importants (entrées massives)
     */
    public function findLargeEntries(int $threshold = 100, int $limit = 20): array
    {
        return $this->createQueryBuilder('sm')
            ->where('sm.quantite > :threshold')
            ->setParameter('threshold', $threshold)
            ->orderBy('sm.quantite', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
