<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    /**
     * Obtenir les catégories racines (sans parent)
     */
    public function findRootCategories(): array
    {
        return $this->findBy(['parent' => null], ['nom' => 'ASC']);
    }

    /**
     * Obtenir les sous-catégories d'une catégorie
     */
    public function findChildren(Category $category): array
    {
        return $this->findBy(['parent' => $category], ['nom' => 'ASC']);
    }

    /**
     * Rechercher des catégories par nom
     */
    public function searchByName(string $query): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.nom LIKE :query')
            ->orWhere('c.description LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('c.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir l'arborescence complète des catégories
     */
    public function findTree(): array
    {
        $rootCategories = $this->findRootCategories();
        
        return array_map(function (Category $category) {
            return $this->buildTree($category);
        }, $rootCategories);
    }

    /**
     * Construire l'arborescence récursive
     */
    private function buildTree(Category $category): array
    {
        $children = $this->findChildren($category);
        
        $tree = [
            'id' => $category->getId(),
            'nom' => $category->getNom(),
            'slug' => $category->getSlug(),
            'description' => $category->getDescription(),
            'image' => $category->getImage(),
            'products_count' => $category->getProduits()->count()
        ];

        if (!empty($children)) {
            $tree['children'] = array_map(function (Category $child) {
                return $this->buildTree($child);
            }, $children);
        }

        return $tree;
    }

    /**
     * Obtenir une catégorie par slug
     */
    public function findBySlug(string $slug): ?Category
    {
        return $this->findOneBy(['slug' => $slug]);
    }

    /**
     * Compter le nombre de produits par catégorie
     */
    public function countProductsByCategory(Category $category): int
    {
        return $this->createQueryBuilder('c')
            ->select('COUNT(p.id)')
            ->leftJoin('c.produits', 'p')
            ->where('c.id = :categoryId')
            ->andWhere('p.actif = true')
            ->setParameter('categoryId', $category->getId())
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Obtenir les catégories avec le plus de produits
     */
    public function findTopCategories(int $limit = 10): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.produits', 'p')
            ->select('c, COUNT(p.id) as HIDDEN products_count')
            ->where('p.actif = true')
            ->groupBy('c.id')
            ->orderBy('products_count', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Vérifier si une catégorie a des sous-catégories
     */
    public function hasChildren(Category $category): bool
    {
        return $this->count(['parent' => $category]) > 0;
    }

    /**
     * Obtenir le chemin complet d'une catégorie (breadcrumb)
     */
    public function getPath(Category $category): array
    {
        $path = [];
        $current = $category;

        while ($current !== null) {
            array_unshift($path, [
                'id' => $current->getId(),
                'nom' => $current->getNom(),
                'slug' => $current->getSlug()
            ]);
            $current = $current->getParent();
        }

        return $path;
    }

    /**
     * Obtenir toutes les sous-catégories récursives
     */
    public function getAllChildren(Category $category): array
    {
        $children = [];
        $directChildren = $this->findChildren($category);

        foreach ($directChildren as $child) {
            $children[] = $child;
            $children = array_merge($children, $this->getAllChildren($child));
        }

        return $children;
    }
}
