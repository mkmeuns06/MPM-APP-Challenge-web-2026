<?php

namespace App\Repository;

use App\Entity\CartItem;
use App\Entity\Cart;
use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CartItem>
 */
class CartItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CartItem::class);
    }

    /**
     * Trouver un article dans un panier par produit
     */
    public function findByCartAndProduct(Cart $cart, Product $product): ?CartItem
    {
        return $this->findOneBy([
            'panier' => $cart,
            'produit' => $product
        ]);
    }

    /**
     * Obtenir tous les articles d'un panier
     */
    public function findByCart(Cart $cart): array
    {
        return $this->findBy(['panier' => $cart], ['dateAjout' => 'DESC']);
    }

    /**
     * Compter les articles dans un panier
     */
    public function countByCart(Cart $cart): int
    {
        return $this->count(['panier' => $cart]);
    }

    /**
     * Calculer la quantité totale d'articles dans un panier
     */
    public function getTotalQuantity(Cart $cart): int
    {
        $result = $this->createQueryBuilder('ci')
            ->select('SUM(ci.quantite)')
            ->where('ci.panier = :cart')
            ->setParameter('cart', $cart)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (int) $result : 0;
    }

    /**
     * Calculer le montant total d'un panier
     */
    public function getTotalAmount(Cart $cart): float
    {
        $result = $this->createQueryBuilder('ci')
            ->select('SUM(ci.quantite * ci.prixUnitaire)')
            ->where('ci.panier = :cart')
            ->setParameter('cart', $cart)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (float) $result : 0.0;
    }

    /**
     * Vérifier si un produit est dans un panier
     */
    public function isProductInCart(Cart $cart, Product $product): bool
    {
        return $this->count([
            'panier' => $cart,
            'produit' => $product
        ]) > 0;
    }

    /**
     * Supprimer tous les articles d'un panier
     */
    public function deleteAllByCart(Cart $cart): int
    {
        return $this->createQueryBuilder('ci')
            ->delete()
            ->where('ci.panier = :cart')
            ->setParameter('cart', $cart)
            ->getQuery()
            ->execute();
    }

    /**
     * Obtenir les produits les plus ajoutés aux paniers
     */
    public function getMostAddedProducts(int $limit = 10): array
    {
        return $this->createQueryBuilder('ci')
            ->select('p.id, p.nom, COUNT(ci.id) as add_count, SUM(ci.quantite) as total_quantity')
            ->join('ci.produit', 'p')
            ->groupBy('p.id')
            ->orderBy('add_count', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtenir les articles ajoutés récemment dans tous les paniers
     */
    public function findRecentItems(int $limit = 20): array
    {
        return $this->createQueryBuilder('ci')
            ->orderBy('ci.dateAjout', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
