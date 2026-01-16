<?php

namespace App\Repository;

use App\Entity\Cart;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cart>
 */
class CartRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cart::class);
    }

    /**
     * Trouver le panier d'un utilisateur
     */
    public function findByUser(User $user): ?Cart
    {
        return $this->findOneBy(['utilisateur' => $user]);
    }

    /**
     * Obtenir le panier actif d'un utilisateur
     */
    public function findActiveCart(User $user): ?Cart
    {
        return $this->createQueryBuilder('c')
            ->where('c.utilisateur = :user')
            ->setParameter('user', $user)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Compter le nombre d'articles dans le panier d'un utilisateur
     */
    public function countItems(User $user): int
    {
        $cart = $this->findByUser($user);
        
        if (!$cart) {
            return 0;
        }

        return $this->createQueryBuilder('c')
            ->select('COUNT(ci.id)')
            ->leftJoin('c.items', 'ci')
            ->where('c.id = :cartId')
            ->setParameter('cartId', $cart->getId())
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Obtenir la valeur totale du panier
     */
    public function getTotalValue(Cart $cart): float
    {
        $result = $this->createQueryBuilder('c')
            ->select('SUM(ci.quantite * ci.prixUnitaire)')
            ->leftJoin('c.items', 'ci')
            ->where('c.id = :cartId')
            ->setParameter('cartId', $cart->getId())
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (float) $result : 0.0;
    }

    /**
     * Supprimer les paniers abandonnés (plus de 30 jours d'inactivité)
     */
    public function deleteAbandonedCarts(int $daysInactive = 30): int
    {
        $date = new \DateTime(sprintf('-%d days', $daysInactive));

        return $this->createQueryBuilder('c')
            ->delete()
            ->where('c.dateModification < :date')
            ->setParameter('date', $date)
            ->getQuery()
            ->execute();
    }

    /**
     * Obtenir les paniers abandonnés (pour relance marketing)
     */
    public function findAbandonedCarts(int $daysInactive = 7, int $limit = 100): array
    {
        $dateStart = new \DateTime(sprintf('-%d days', $daysInactive + 1));
        $dateEnd = new \DateTime(sprintf('-%d days', $daysInactive));

        return $this->createQueryBuilder('c')
            ->leftJoin('c.items', 'ci')
            ->where('c.dateModification BETWEEN :dateStart AND :dateEnd')
            ->andWhere('ci.id IS NOT NULL') // Le panier contient des articles
            ->setParameter('dateStart', $dateStart)
            ->setParameter('dateEnd', $dateEnd)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les statistiques des paniers
     */
    public function getCartStats(): array
    {
        $totalCarts = $this->count([]);
        
        $activeCarts = $this->createQueryBuilder('c')
            ->select('COUNT(DISTINCT c.id)')
            ->leftJoin('c.items', 'ci')
            ->where('ci.id IS NOT NULL')
            ->getQuery()
            ->getSingleScalarResult();

        $emptyCarts = $totalCarts - $activeCarts;

        $averageItems = $this->createQueryBuilder('c')
            ->select('AVG(itemCount)')
            ->leftJoin('c.items', 'ci')
            ->addSelect('COUNT(ci.id) as itemCount')
            ->groupBy('c.id')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'total_carts' => (int) $totalCarts,
            'active_carts' => (int) $activeCarts,
            'empty_carts' => (int) $emptyCarts,
            'average_items_per_cart' => round((float) $averageItems, 2)
        ];
    }
}
