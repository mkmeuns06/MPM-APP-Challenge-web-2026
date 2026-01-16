# Repositories MPM Grossiste - Documentation

## 📋 Vue d'ensemble

Cette collection contient tous les **Repositories** pour le projet **MPM Grossiste**.

Les Repositories sont les classes qui permettent d'**interroger la base de données** via Doctrine ORM. Ils encapsulent toutes les requêtes personnalisées nécessaires à l'application.

---

## 📁 Liste des Repositories créés (9 au total)

### 1. **UserRepository** 👤
**Fichier:** `UserRepository.php`  
**Entité:** `User`

**Méthodes principales:**
- `findByEmail(string $email): ?User`
- `findByType(string $type): array`
- `findProfessionals(): array`
- `search(string $query): array`
- `findRecentUsers(int $limit): array`
- `countByType(): array`
- `upgradePassword()` - Pour le rehashing automatique des mots de passe

---

### 2. **AddressRepository** 📍
**Fichier:** `AddressRepository.php`  
**Entité:** `Address`

**Méthodes principales:**
- `findByUser(User $user): array`
- `findDefaultByType(User $user, string $type): ?Address`
- `findShippingAddresses(User $user): array`
- `findBillingAddresses(User $user): array`
- `findByCity(User $user, string $city): array`
- `countByUser(User $user): int`

---

### 3. **ProductRepository** 🛍️
**Fichier:** `ProductRepository.php`  
**Entité:** `Product`

**Méthodes principales:**
- `searchProducts(string $query, array $criteria, ...): array`
- `countSearchResults(string $query, array $criteria): int`
- `findByCategory(Category $category, bool $activeOnly): array`
- `findLowStock(int $threshold): array`
- `findOutOfStock(): array`
- `findBestSellers(int $limit): array`
- `findRecent(int $limit): array`
- `findByPriceRange(float $min, float $max): array`
- `findTopRated(int $limit, float $minRating): array`
- `findByReference(string $reference): ?Product`
- `getProductStats(): array`

---

### 4. **CategoryRepository** 📂
**Fichier:** `CategoryRepository.php`  
**Entité:** `Category`

**Méthodes principales:**
- `findRootCategories(): array`
- `findChildren(Category $category): array`
- `searchByName(string $query): array`
- `findTree(): array`
- `findBySlug(string $slug): ?Category`
- `countProductsByCategory(Category $category): int`
- `findTopCategories(int $limit): array`
- `hasChildren(Category $category): bool`
- `getPath(Category $category): array` - Pour le breadcrumb
- `getAllChildren(Category $category): array` - Récursif

---

### 5. **CartRepository** 🛒
**Fichier:** `CartRepository.php`  
**Entité:** `Cart`

**Méthodes principales:**
- `findByUser(User $user): ?Cart`
- `findActiveCart(User $user): ?Cart`
- `countItems(User $user): int`
- `getTotalValue(Cart $cart): float`
- `deleteAbandonedCarts(int $daysInactive): int`
- `findAbandonedCarts(int $daysInactive, int $limit): array`
- `getCartStats(): array`

---

### 6. **CartItemRepository** 🛒
**Fichier:** `CartItemRepository.php`  
**Entité:** `CartItem`

**Méthodes principales:**
- `findByCartAndProduct(Cart $cart, Product $product): ?CartItem`
- `findByCart(Cart $cart): array`
- `countByCart(Cart $cart): int`
- `getTotalQuantity(Cart $cart): int`
- `getTotalAmount(Cart $cart): float`
- `isProductInCart(Cart $cart, Product $product): bool`
- `deleteAllByCart(Cart $cart): int`
- `getMostAddedProducts(int $limit): array`
- `findRecentItems(int $limit): array`

---

### 7. **OrderRepository** 📦
**Fichier:** `OrderRepository.php`  
**Entité:** `Order`

**Méthodes principales:**
- `findByUser(User $user, array $criteria): array`
- `findRecent(int $limit): array`
- `findByStatus(string $status): array`
- `findPending(): array`
- `findToPrepare(): array`
- `findToShip(): array`
- `findByOrderNumber(string $orderNumber): ?Order`
- `hasUserOrderedProduct(User $user, Product $product): bool`
- `getTotalSales(\DateTime $start, \DateTime $end): float`
- `countByStatus(): array`
- `getAverageOrderValue(): float`
- `getOrderStats(): array`
- `findTopCustomers(int $limit): array`
- `findOverdueDeliveries(): array`
- `getSalesByDay(\DateTime $start, \DateTime $end): array`

---

### 8. **ReviewRepository** ⭐
**Fichier:** `ReviewRepository.php`  
**Entité:** `Review`

**Méthodes principales:**
- `findByProduct(Product $product, bool $validatedOnly): array`
- `findByUser(User $user): array`
- `findPendingReviews(): array`
- `findRecent(int $limit, bool $validatedOnly): array`
- `findByRating(int $rating, bool $validatedOnly): array`
- `getAverageRating(Product $product): float`
- `countByProduct(Product $product, bool $validatedOnly): int`
- `getRatingDistribution(Product $product): array`
- `hasUserReviewedProduct(User $user, Product $product): bool`
- `findWithImages(int $limit): array`
- `findMostHelpful(int $limit, int $minHelpful): array`
- `findVerifiedPurchases(Product $product): array`
- `getReviewStats(): array`
- `findBestReviews(int $limit): array`

---

### 9. **StockMovementRepository** 📊
**Fichier:** `StockMovementRepository.php`  
**Entité:** `StockMovement`

**Méthodes principales:**
- `findByProduct(Product $product, int $limit): array`
- `findByType(string $type, int $limit): array`
- `findByOrder(Order $order): array`
- `findRecent(int $limit): array`
- `findByDateRange(\DateTime $start, \DateTime $end): array`
- `getTotalEntries(Product $product, ...): int`
- `getTotalExits(Product $product, ...): int`
- `getMovementsByType(\DateTime $start, \DateTime $end): array`
- `getMostActiveProducts(int $limit): array`
- `getMovementStats(\DateTime $start, \DateTime $end): array`
- `findAdjustments(int $limit): array`
- `calculateStockAtDate(Product $product, \DateTime $date): int`
- `findReservationsByOrder(Order $order): array`
- `findLargeExits(int $threshold, int $limit): array`
- `findLargeEntries(int $threshold, int $limit): array`

---

## 🔧 Installation

### 1. Copier les repositories
```bash
cp *.php /votre-projet/src/Repository/
```

### 2. Structure attendue
```
backend/
└── src/
    └── Repository/
        ├── UserRepository.php
        ├── AddressRepository.php
        ├── ProductRepository.php
        ├── CategoryRepository.php
        ├── CartRepository.php
        ├── CartItemRepository.php
        ├── OrderRepository.php
        ├── ReviewRepository.php
        └── StockMovementRepository.php
```

### 3. Vérification
```bash
# Vérifier que Doctrine reconnaît les repositories
php bin/console doctrine:mapping:info

# Vous devriez voir toutes vos entités listées
```

---

## 📝 Utilisation dans les Controllers et Services

### Injection dans les Controllers
```php
use App\Repository\ProductRepository;

class ProductController extends AbstractController
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    #[Route('/products', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $products = $this->productRepository->findAll();
        return $this->json(['products' => $products]);
    }
}
```

### Injection dans les Services
```php
use App\Repository\ProductRepository;
use App\Repository\StockMovementRepository;

class StockService
{
    public function __construct(
        private StockMovementRepository $stockMovementRepository
    ) {}

    public function getProductHistory(Product $product): array
    {
        return $this->stockMovementRepository->findByProduct($product, 50);
    }
}
```

---

## 🎯 Exemples d'utilisation

### Exemple 1: Recherche de produits
```php
// Recherche simple
$products = $productRepository->searchProducts('laptop');

// Recherche avec critères
$products = $productRepository->searchProducts(
    'laptop',
    ['actif' => true, 'categorie' => $category],
    'prix',
    'ASC',
    20,  // limit
    0    // offset
);

// Compter les résultats
$total = $productRepository->countSearchResults('laptop', ['actif' => true]);
```

### Exemple 2: Gestion du panier
```php
// Trouver le panier d'un utilisateur
$cart = $cartRepository->findByUser($user);

// Calculer le total
$total = $cartItemRepository->getTotalAmount($cart);

// Vérifier si un produit est dans le panier
$inCart = $cartItemRepository->isProductInCart($cart, $product);
```

### Exemple 3: Statistiques de commandes
```php
// Obtenir les statistiques globales
$stats = $orderRepository->getOrderStats();
/*
Résultat:
[
    'total_orders' => 1245,
    'by_status' => [
        'en_attente' => 12,
        'confirmee' => 45,
        'expediee' => 102,
        'livree' => 1050,
        'annulee' => 36
    ],
    'total_sales' => 125450.50,
    'average_order_value' => 103.12
]
*/

// Ventes par jour
$startDate = new \DateTime('-30 days');
$endDate = new \DateTime();
$dailySales = $orderRepository->getSalesByDay($startDate, $endDate);

// Meilleurs clients
$topCustomers = $orderRepository->findTopCustomers(10);
```

### Exemple 4: Gestion des avis
```php
// Obtenir la note moyenne d'un produit
$averageRating = $reviewRepository->getAverageRating($product);

// Distribution des notes
$distribution = $reviewRepository->getRatingDistribution($product);
/*
Résultat:
[
    1 => 2,   // 2 avis avec 1 étoile
    2 => 5,   // 5 avis avec 2 étoiles
    3 => 15,  // 15 avis avec 3 étoiles
    4 => 45,  // 45 avis avec 4 étoiles
    5 => 80   // 80 avis avec 5 étoiles
]
*/

// Avis en attente de validation
$pendingReviews = $reviewRepository->findPendingReviews();

// Vérifier si un utilisateur a déjà laissé un avis
$hasReviewed = $reviewRepository->hasUserReviewedProduct($user, $product);
```

### Exemple 5: Analyse des stocks
```php
// Mouvements d'un produit
$movements = $stockMovementRepository->findByProduct($product, 50);

// Calculer les entrées et sorties sur une période
$startDate = new \DateTime('-30 days');
$endDate = new \DateTime();

$entries = $stockMovementRepository->getTotalEntries($product, $startDate, $endDate);
$exits = $stockMovementRepository->getTotalExits($product, $startDate, $endDate);

// Statistiques de mouvements
$stats = $stockMovementRepository->getMovementStats($startDate, $endDate);

// Calculer le stock à une date donnée
$date = new \DateTime('-7 days');
$stockAtDate = $stockMovementRepository->calculateStockAtDate($product, $date);
```

---

## 🔍 Méthodes personnalisées avancées

### Utilisation de QueryBuilder
Les repositories utilisent le **QueryBuilder** de Doctrine pour des requêtes complexes :

```php
// Exemple dans ProductRepository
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
```

---

## 🚀 Bonnes pratiques

### 1. Toujours typer les retours
```php
public function findByEmail(string $email): ?User
{
    return $this->findOneBy(['email' => $email]);
}
```

### 2. Utiliser des constantes pour les valeurs magiques
```php
// Mauvais
$orders = $orderRepository->findByStatus('en_attente');

// Bon
class Order {
    const STATUS_PENDING = 'en_attente';
}
$orders = $orderRepository->findByStatus(Order::STATUS_PENDING);
```

### 3. Paginer les résultats
```php
public function findByCategory(Category $category, int $page = 1, int $limit = 20): array
{
    $offset = ($page - 1) * $limit;
    
    return $this->findBy(
        ['categorie' => $category, 'actif' => true],
        ['nom' => 'ASC'],
        $limit,
        $offset
    );
}
```

---

## ✅ Vérification après installation

```bash
# 1. Vérifier que les repositories sont bien enregistrés
php bin/console debug:container | Select-String "Repository"

# 2. Vérifier les mappings Doctrine
php bin/console doctrine:mapping:info

# 3. Tester un repository
php bin/console debug:container App\Repository\ProductRepository
```

---

## 📊 Performance

### Optimisations recommandées:

1. **Eager Loading** pour éviter le problème N+1
```php
$qb->leftJoin('p.categorie', 'c')
    ->addSelect('c');
```

2. **Index de base de données** sur les colonnes fréquemment recherchées
3. **Cache de requêtes** pour les données peu changeantes
4. **Pagination** pour les gros volumes de données

---

## 🎉 Repositories prêts à l'emploi !

Tous les repositories sont **complets** et **optimisés** pour votre projet MPM Grossiste. Ils sont conçus pour :

✅ Simplifier les requêtes de base de données  
✅ Encapsuler la logique de récupération de données  
✅ Être facilement testables  
✅ Être réutilisables  
✅ Suivre les bonnes pratiques Doctrine  

**Bon développement ! 🚀**
