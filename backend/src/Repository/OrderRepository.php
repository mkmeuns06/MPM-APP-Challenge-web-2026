<?php

namespace App\Repository;

use App\Entity\Commande;
use App\Entity\User;
use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Commande>
 */
class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    /**
     * Obtenir les commandes d'un utilisateur
     */
    public function findByUser(User $user, array $criteria = []): array
    {
        $qb = $this->createQueryBuilder('o')
            ->where('o.utilisateur = :user')
            ->setParameter('user', $user);

        if (isset($criteria['statut'])) {
            $qb->andWhere('o.statut = :statut')
                ->setParameter('statut', $criteria['statut']);
        }

        return $qb->orderBy('o.dateCommande', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les commandes récentes
     */
    public function findRecent(int $limit = 10): array
    {
        return $this->createQueryBuilder('o')
            ->orderBy('o.dateCommande', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les commandes par statut
     */
    public function findByStatus(string $status): array
    {
        return $this->findBy(['statut' => $status], ['dateCommande' => 'DESC']);
    }

    /**
     * Obtenir les commandes en attente
     */
    public function findPending(): array
    {
        return $this->findByStatus('en_attente');
    }

    /**
     * Obtenir les commandes à préparer
     */
    public function findToPrepare(): array
    {
        return $this->findByStatus('confirmee');
    }

    /**
     * Obtenir les commandes à expédier
     */
    public function findToShip(): array
    {
        return $this->findByStatus('en_preparation');
    }

    /**
     * Rechercher des commandes par numéro
     */
    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return $this->findOneBy(['numeroCommande' => $orderNumber]);
    }

    /**
     * Vérifier si un utilisateur a commandé un produit
     */
    public function hasUserOrderedProduct(User $user, Product $product): bool
    {
        $result = $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->join('o.articles', 'oi')
            ->where('o.utilisateur = :user')
            ->andWhere('oi.produit = :product')
            ->andWhere('o.statut != :cancelled')
            ->setParameter('user', $user)
            ->setParameter('product', $product)
            ->setParameter('cancelled', 'annulee')
            ->getQuery()
            ->getSingleScalarResult();

        return $result > 0;
    }

    /**
     * Calculer le montant total des ventes pour une période
     */
    public function getTotalSales(\DateTime $startDate, \DateTime $endDate): float
    {
        $result = $this->createQueryBuilder('o')
            ->select('SUM(o.montantTotal)')
            ->where('o.dateCommande BETWEEN :start AND :end')
            ->andWhere('o.statut != :cancelled')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->setParameter('cancelled', 'annulee')
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (float) $result : 0.0;
    }

    /**
     * Compter les commandes par statut
     */
    public function countByStatus(): array
    {
        $results = $this->createQueryBuilder('o')
            ->select('o.statut, COUNT(o.id) as count')
            ->groupBy('o.statut')
            ->getQuery()
            ->getResult();

        $counts = [];
        foreach ($results as $result) {
            $counts[$result['statut']] = (int) $result['count'];
        }

        return $counts;
    }

    /**
     * Obtenir le montant moyen des commandes
     */
    public function getAverageOrderValue(): float
    {
        $result = $this->createQueryBuilder('o')
            ->select('AVG(o.montantTotal)')
            ->where('o.statut != :cancelled')
            ->setParameter('cancelled', 'annulee')
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? round((float) $result, 2) : 0.0;
    }

    /**
     * Obtenir les statistiques des commandes
     */
    public function getOrderStats(): array
    {
        $total = $this->count([]);
        $statusCounts = $this->countByStatus();
        
        $totalSales = $this->createQueryBuilder('o')
            ->select('SUM(o.montantTotal)')
            ->where('o.statut != :cancelled')
            ->setParameter('cancelled', 'annulee')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'total_orders' => $total,
            'by_status' => $statusCounts,
            'total_sales' => round((float) ($totalSales ?? 0), 2),
            'average_order_value' => $this->getAverageOrderValue()
        ];
    }

    /**
     * Obtenir les commandes avec montant supérieur à un seuil
     */
    public function findByMinimumAmount(float $amount): array
    {
        return $this->createQueryBuilder('o')
            ->where('o.montantTotal >= :amount')
            ->setParameter('amount', $amount)
            ->orderBy('o.montantTotal', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les commandes d'une période
     */
    public function findByDateRange(\DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('o')
            ->where('o.dateCommande BETWEEN :start AND :end')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->orderBy('o.dateCommande', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les meilleurs clients (par nombre de commandes)
     */
    public function findTopCustomers(int $limit = 10): array
    {
        return $this->createQueryBuilder('o')
            ->select('u.id, u.nom, u.prenom, u.email, COUNT(o.id) as order_count, SUM(o.montantTotal) as total_spent')
            ->join('o.utilisateur', 'u')
            ->where('o.statut != :cancelled')
            ->setParameter('cancelled', 'annulee')
            ->groupBy('u.id')
            ->orderBy('order_count', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les commandes en retard de livraison
     */
    public function findOverdueDeliveries(): array
    {
        $today = new \DateTime();

        return $this->createQueryBuilder('o')
            ->where('o.statut = :shipped')
            ->andWhere('o.dateLivraisonEstimee < :today')
            ->andWhere('o.dateLivraison IS NULL')
            ->setParameter('shipped', 'expediee')
            ->setParameter('today', $today)
            ->orderBy('o.dateLivraisonEstimee', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calculer le taux de conversion (commandes / paniers)
     */
    public function getConversionRate(\DateTime $startDate, \DateTime $endDate): float
    {
        $orderCount = $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->where('o.dateCommande BETWEEN :start AND :end')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->getQuery()
            ->getSingleScalarResult();

        // Note: Pour calculer le taux de conversion, il faudrait aussi compter les paniers créés
        // Cette méthode retourne juste le nombre de commandes pour l'instant
        return (float) $orderCount;
    }

    /**
     * Obtenir les ventes par jour pour une période
     */
    public function getSalesByDay(\DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('o')
            ->select('DATE(o.dateCommande) as day, COUNT(o.id) as order_count, SUM(o.montantTotal) as daily_sales')
            ->where('o.dateCommande BETWEEN :start AND :end')
            ->andWhere('o.statut != :cancelled')
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->setParameter('cancelled', 'annulee')
            ->groupBy('day')
            ->orderBy('day', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
