<?php

namespace App\Repository;

use App\Entity\Review;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    /**
     * Obtenir les avis d'un produit
     */
    public function findByProduct(Product $product, bool $validatedOnly = true): array
    {
        $qb = $this->createQueryBuilder('r')
            ->where('r.produit = :product')
            ->setParameter('product', $product);

        if ($validatedOnly) {
            $qb->andWhere('r.valide = true');
        }

        return $qb->orderBy('r.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les avis d'un utilisateur
     */
    public function findByUser(User $user): array
    {
        return $this->findBy(
            ['utilisateur' => $user],
            ['dateCreation' => 'DESC']
        );
    }

    /**
     * Obtenir les avis en attente de validation
     */
    public function findPendingReviews(): array
    {
        return $this->findBy(
            ['valide' => false],
            ['dateCreation' => 'DESC']
        );
    }

    /**
     * Obtenir les avis récents
     */
    public function findRecent(int $limit = 10, bool $validatedOnly = true): array
    {
        $qb = $this->createQueryBuilder('r');

        if ($validatedOnly) {
            $qb->where('r.valide = true');
        }

        return $qb->orderBy('r.dateCreation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les avis par note
     */
    public function findByRating(int $rating, bool $validatedOnly = true): array
    {
        $qb = $this->createQueryBuilder('r')
            ->where('r.note = :rating')
            ->setParameter('rating', $rating);

        if ($validatedOnly) {
            $qb->andWhere('r.valide = true');
        }

        return $qb->orderBy('r.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calculer la note moyenne d'un produit
     */
    public function getAverageRating(Product $product): float
    {
        $result = $this->createQueryBuilder('r')
            ->select('AVG(r.note)')
            ->where('r.produit = :product')
            ->andWhere('r.valide = true')
            ->setParameter('product', $product)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? round((float) $result, 2) : 0.0;
    }

    /**
     * Compter les avis d'un produit
     */
    public function countByProduct(Product $product, bool $validatedOnly = true): int
    {
        $qb = $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.produit = :product')
            ->setParameter('product', $product);

        if ($validatedOnly) {
            $qb->andWhere('r.valide = true');
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Obtenir la distribution des notes pour un produit
     */
    public function getRatingDistribution(Product $product): array
    {
        $results = $this->createQueryBuilder('r')
            ->select('r.note, COUNT(r.id) as count')
            ->where('r.produit = :product')
            ->andWhere('r.valide = true')
            ->setParameter('product', $product)
            ->groupBy('r.note')
            ->orderBy('r.note', 'DESC')
            ->getQuery()
            ->getResult();

        $distribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        
        foreach ($results as $result) {
            $distribution[$result['note']] = (int) $result['count'];
        }

        return $distribution;
    }

    /**
     * Vérifier si un utilisateur a déjà laissé un avis pour un produit
     */
    public function hasUserReviewedProduct(User $user, Product $product): bool
    {
        return $this->count([
            'utilisateur' => $user,
            'produit' => $product
        ]) > 0;
    }

    /**
     * Obtenir les avis avec photos
     */
    public function findWithImages(int $limit = 10): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.images IS NOT NULL')
            ->andWhere('r.valide = true')
            ->orderBy('r.dateCreation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les avis les plus utiles
     */
    public function findMostHelpful(int $limit = 10, int $minHelpful = 5): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.valide = true')
            ->andWhere('r.nombreUtiles >= :minHelpful')
            ->setParameter('minHelpful', $minHelpful)
            ->orderBy('r.nombreUtiles', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les avis d'achats vérifiés
     */
    public function findVerifiedPurchases(Product $product): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.produit = :product')
            ->andWhere('r.achatVerifie = true')
            ->andWhere('r.valide = true')
            ->setParameter('product', $product)
            ->orderBy('r.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les statistiques des avis
     */
    public function getReviewStats(): array
    {
        $total = $this->count([]);
        $validated = $this->count(['valide' => true]);
        $pending = $this->count(['valide' => false]);
        $withImages = $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.images IS NOT NULL')
            ->andWhere('r.valide = true')
            ->getQuery()
            ->getSingleScalarResult();

        $averageRating = $this->createQueryBuilder('r')
            ->select('AVG(r.note)')
            ->where('r.valide = true')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'total_reviews' => $total,
            'validated_reviews' => $validated,
            'pending_reviews' => $pending,
            'reviews_with_images' => (int) $withImages,
            'average_rating' => round((float) ($averageRating ?? 0), 2)
        ];
    }

    /**
     * Rechercher des avis par mot-clé
     */
    public function search(string $query, bool $validatedOnly = true): array
    {
        $qb = $this->createQueryBuilder('r')
            ->where('r.titre LIKE :query')
            ->orWhere('r.commentaire LIKE :query')
            ->setParameter('query', '%' . $query . '%');

        if ($validatedOnly) {
            $qb->andWhere('r.valide = true');
        }

        return $qb->orderBy('r.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les meilleurs avis (notes élevées avec commentaires détaillés)
     */
    public function findBestReviews(int $limit = 10): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.valide = true')
            ->andWhere('r.note >= 4')
            ->andWhere('LENGTH(r.commentaire) > 100')
            ->orderBy('r.nombreUtiles', 'DESC')
            ->addOrderBy('r.note', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
