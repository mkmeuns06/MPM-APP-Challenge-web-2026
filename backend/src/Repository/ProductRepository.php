<?php

namespace App\Repository;

use App\Entity\Product;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Rechercher des produits par nom ou référence
     */
    public function searchProducts(
        string $query,
        array $criteria = [],
        string $sortBy = 'nom',
        string $order = 'ASC',
        int $limit = 20,
        int $offset = 0
    ): array {
        $qb = $this->createQueryBuilder('p');

        // Recherche par nom, référence ou description (insensible à la casse)
        $qb->where('LOWER(p.nom) LIKE LOWER(:query)')
            ->orWhere('LOWER(p.reference) LIKE LOWER(:query)')
            ->orWhere('LOWER(p.description) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%');

        // Ajouter les critères supplémentaires
        foreach ($criteria as $field => $value) {
            if ($field === 'categorie' && $value instanceof Category) {
                $qb->andWhere('p.categorie = :category')
                    ->setParameter('category', $value);
            } elseif ($field === 'estActif') {
                $qb->andWhere('p.estActif = :estActif')
                    ->setParameter('estActif', $value);
            }
        }

        $qb->orderBy('p.' . $sortBy, $order)
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        return $qb->getQuery()->getResult();
    }

    /**
     * Compter les résultats de recherche
     */
    public function countSearchResults(string $query, array $criteria = []): int
    {
        $qb = $this->createQueryBuilder('p')
            ->select('COUNT(p.id)');

        $qb->where('LOWER(p.nom) LIKE LOWER(:query)')
            ->orWhere('LOWER(p.reference) LIKE LOWER(:query)')
            ->orWhere('LOWER(p.description) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%');

        foreach ($criteria as $field => $value) {
            if ($field === 'categorie' && $value instanceof Category) {
                $qb->andWhere('p.categorie = :category')
                    ->setParameter('category', $value);
            } elseif ($field === 'estActif') {
                $qb->andWhere('p.estActif = :estActif')
                    ->setParameter('estActif', $value);
            }
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Obtenir les produits d'une catégorie
     */
    public function findByCategory(Category $category, bool $activeOnly = true): array
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.categorie = :category')
            ->setParameter('category', $category);

        if ($activeOnly) {
            $qb->andWhere('p.actif = true');
        }

        return $qb->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits avec stock faible
     */
    public function findLowStock(int $threshold = 10): array
    {
        return $this->createQueryBuilder('p')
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
     */
    public function findOutOfStock(): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.stockTotal = 0')
            ->andWhere('p.actif = true')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits les plus vendus
     */
    public function findBestSellers(int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.articlesCommande', 'oi')
            ->select('p, SUM(oi.quantite) as HIDDEN total_sold')
            ->where('p.actif = true')
            ->groupBy('p.id')
            ->orderBy('total_sold', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits récemment ajoutés
     */
    public function findRecent(int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.actif = true')
            ->orderBy('p.dateAjout', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits par plage de prix
     */
    public function findByPriceRange(float $minPrice, float $maxPrice): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.prixBase BETWEEN :min AND :max')
            ->andWhere('p.actif = true')
            ->setParameter('min', $minPrice)
            ->setParameter('max', $maxPrice)
            ->orderBy('p.prixBase', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les produits les mieux notés
     */
    public function findTopRated(int $limit = 10, float $minRating = 4.0): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.actif = true')
            ->andWhere('p.noteMoyenne >= :minRating')
            ->andWhere('p.nombreAvis > 0')
            ->setParameter('minRating', $minRating)
            ->orderBy('p.noteMoyenne', 'DESC')
            ->addOrderBy('p.nombreAvis', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Rechercher par référence exacte
     */
    public function findByReference(string $reference): ?Product
    {
        return $this->findOneBy(['reference' => $reference]);
    }

    /**
     * Obtenir le nombre total de produits actifs
     */
    public function countActiveProducts(): int
    {
        return $this->count(['actif' => true]);
    }

    /**
     * Obtenir les statistiques des produits
     */
    public function getProductStats(): array
    {
        $qb = $this->createQueryBuilder('p');
        
        $total = $this->count([]);
        $active = $this->count(['actif' => true]);
        $inactive = $total - $active;
        
        $outOfStock = $this->createQueryBuilder('p2')
            ->select('COUNT(p2.id)')
            ->where('p2.stockTotal = 0')
            ->andWhere('p2.actif = true')
            ->getQuery()
            ->getSingleScalarResult();

        $lowStock = $this->createQueryBuilder('p3')
            ->select('COUNT(p3.id)')
            ->where('p3.stockTotal <= 10')
            ->andWhere('p3.stockTotal > 0')
            ->andWhere('p3.actif = true')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'out_of_stock' => (int) $outOfStock,
            'low_stock' => (int) $lowStock
        ];
    }
}
