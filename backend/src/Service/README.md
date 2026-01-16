# Services MPM Grossiste - Documentation

## 📋 Vue d'ensemble

Cette collection contient tous les **Services PHP** pour le backend du projet **MPM Grossiste** développé avec **Symfony**.

Les services encapsulent la **logique métier** de l'application et sont utilisés par les Controllers pour effectuer des opérations complexes.

---

## 📁 Liste des Services créés

### 1. **PricingService** 💰
**Fichier:** `PricingService.php`

**Responsabilités:**
- Calculer les prix dégressifs selon les quantités
- Obtenir les paliers de prix
- Calculer les économies réalisées
- Suggérer les quantités optimales
- Déterminer les prix minimum/maximum

**Méthodes principales:**
```php
calculatePrice(Product $product, int $quantity): float
calculateTotalPrice(Product $product, int $quantity): float
getPriceTiers(Product $product): array
calculateSavings(Product $product, int $quantity): array
suggestNextTier(Product $product, int $currentQuantity): ?array
hasVolumePricing(Product $product): bool
getMinimumPrice(Product $product): float
getMaximumDiscountPercentage(Product $product): float
```

**Exemple d'utilisation:**
```php
$pricingService = $this->pricingService;

// Calculer le prix pour 50 unités
$price = $pricingService->calculatePrice($product, 50);

// Obtenir tous les paliers
$tiers = $pricingService->getPriceTiers($product);

// Calculer les économies
$savings = $pricingService->calculateSavings($product, 50);
```

---

### 2. **CartService** 🛒
**Fichier:** `CartService.php`

**Responsabilités:**
- Gérer le panier d'achat des utilisateurs
- Ajouter/modifier/supprimer des articles
- Calculer les totaux avec prix dégressifs
- Vérifier la disponibilité des produits
- Générer des suggestions d'économies

**Méthodes principales:**
```php
getOrCreateCart(User $user): Cart
addItem(User $user, Product $product, int $quantity): Cart
updateItemQuantity(User $user, int $itemId, int $quantity): Cart
removeItem(User $user, int $itemId): Cart
clearCart(User $user): void
calculateTotals(Cart $cart): array
checkAvailability(Cart $cart): array
getSavingsSuggestions(Cart $cart): array
refreshPrices(Cart $cart): void
isEmpty(User $user): bool
```

**Exemple d'utilisation:**
```php
$cartService = $this->cartService;

// Ajouter un produit au panier
$cart = $cartService->addItem($user, $product, 10);

// Calculer les totaux
$totals = $cartService->calculateTotals($cart);

// Vérifier la disponibilité
$availability = $cartService->checkAvailability($cart);
```

---

### 3. **OrderService** 📦
**Fichier:** `OrderService.php`

**Responsabilités:**
- Créer des commandes depuis le panier
- Gérer le cycle de vie des commandes
- Générer les numéros de commande
- Gérer les annulations et remboursements
- Calculer les statistiques de commandes
- Générer les données de facture

**Méthodes principales:**
```php
createOrderFromCart(User $user, Address $livraison, Address $facturation, ?string $notes): Order
confirmOrder(Order $order): void
cancelOrder(Order $order, ?string $reason): void
prepareOrder(Order $order): void
shipOrder(Order $order, string $transporteur, string $numeroSuivi, ?\DateTime $dateLivraison): void
deliverOrder(Order $order): void
getUserOrders(User $user, array $filters, int $page, int $limit): array
getUserOrderStats(User $user): array
hasUserOrderedProduct(User $user, int $productId): bool
generateInvoiceData(Order $order): array
```

**Cycle de vie d'une commande:**
1. **en_attente** → `createOrderFromCart()`
2. **confirmee** → `confirmOrder()`
3. **en_preparation** → `prepareOrder()`
4. **expediee** → `shipOrder()`
5. **livree** → `deliverOrder()`

**Exemple d'utilisation:**
```php
$orderService = $this->orderService;

// Créer une commande
$order = $orderService->createOrderFromCart(
    $user, 
    $addressLivraison, 
    $addressFacturation,
    'Livraison avant 18h'
);

// Expédier la commande
$orderService->shipOrder(
    $order, 
    'Colissimo', 
    '6A12345678901',
    new \DateTime('+3 days')
);

// Obtenir les statistiques
$stats = $orderService->getUserOrderStats($user);
```

---

### 4. **StockService** 📊
**Fichier:** `StockService.php`

**Responsabilités:**
- Gérer les mouvements de stock
- Réserver/libérer le stock pour les commandes
- Calculer les prévisions de réapprovisionnement
- Détecter les produits en rupture
- Vérifier l'intégrité des stocks
- Générer des rapports de stock

**Méthodes principales:**
```php
reserveStock(Product $product, int $quantity, Order $order): void
releaseReservedStock(Product $product, int $quantity, Order $order): void
deductStock(Product $product, int $quantity, Order $order): void
addStock(Product $product, int $quantity, string $motif, ?string $reference): void
adjustStock(Product $product, int $newQuantity, string $motif): void
isAvailable(Product $product, int $quantity): bool
getStockHistory(Product $product, int $limit): array
getLowStockProducts(int $threshold): array
getOutOfStockProducts(): array
getStockTurnoverRate(Product $product, \DateTime $start, \DateTime $end): float
getReplenishmentForecast(Product $product, int $daysToAnalyze): array
verifyStockIntegrity(Product $product): array
```

**Types de mouvements de stock:**
- **reservation** - Réservation pour commande
- **liberation** - Libération suite annulation
- **sortie** - Sortie définitive (expédition)
- **entree** - Entrée (réapprovisionnement)
- **ajustement** - Correction d'inventaire

**Exemple d'utilisation:**
```php
$stockService = $this->stockService;

// Réserver du stock pour une commande
$stockService->reserveStock($product, 10, $order);

// Ajouter du stock (réapprovisionnement)
$stockService->addStock($product, 100, 'Réapprovisionnement fournisseur', 'BL-2025-001');

// Obtenir les prévisions
$forecast = $stockService->getReplenishmentForecast($product, 30);

// Vérifier l'intégrité
$integrity = $stockService->verifyStockIntegrity($product);
```

---

### 5. **EmailService** 📧
**Fichier:** `EmailService.php`

**Responsabilités:**
- Envoyer tous les emails transactionnels
- Notifications de commande
- Emails de confirmation
- Alertes de stock
- Newsletters

**Méthodes principales:**
```php
sendRegistrationConfirmation(User $user): void
sendPasswordResetEmail(User $user, string $resetToken): void
sendOrderConfirmation(Order $order): void
sendShippingConfirmation(Order $order): void
sendDeliveryConfirmation(Order $order): void
sendOrderCancellation(Order $order, ?string $reason): void
sendLowStockAlert(array $lowStockProducts, string $adminEmail): void
sendNewsletter(array $users, string $subject, array $content): void
sendReviewRequest(Order $order): void
sendBackInStockNotification(User $user, string $productName, string $productUrl): void
```

**Transporteurs supportés pour le tracking:**
- Colissimo
- Chronopost
- UPS
- DHL
- FedEx

**Exemple d'utilisation:**
```php
$emailService = $this->emailService;

// Envoyer confirmation de commande
$emailService->sendOrderConfirmation($order);

// Envoyer notification d'expédition
$emailService->sendShippingConfirmation($order);

// Alerte stock faible
$lowStockProducts = $stockService->getLowStockProducts(10);
$emailService->sendLowStockAlert($lowStockProducts, 'admin@mpm.com');
```

---

## 🔧 Installation et configuration

### 1. Copier les services
```bash
cp *.php /votre-projet/src/Service/
```

### 2. Configuration dans `config/services.yaml`

```yaml
services:
    _defaults:
        autowire: true
        autoconfigure: true

    # Configuration du service Email
    App\Service\EmailService:
        arguments:
            $fromEmail: '%env(MAIL_FROM_EMAIL)%'
            $fromName: '%env(MAIL_FROM_NAME)%'
```

### 3. Variables d'environnement dans `.env`

```env
# Configuration Email
MAILER_DSN=smtp://localhost:1025
MAIL_FROM_EMAIL=noreply@mpm-grossiste.com
MAIL_FROM_NAME="MPM Grossiste"
```

### 4. Installation des dépendances
```bash
composer require symfony/mailer
composer require symfony/twig-bundle
```

---

## 🎯 Diagramme de flux des services

```
┌──────────────┐
│   Controllers │
└──────┬───────┘
       │
       ├──────► PricingService
       │            │
       │            └──► Calcule les prix dégressifs
       │
       ├──────► CartService
       │            │
       │            ├──► PricingService (pour les prix)
       │            └──► Gère le panier
       │
       ├──────► OrderService
       │            │
       │            ├──► CartService (pour créer commande)
       │            ├──► StockService (pour réserver stock)
       │            └──► EmailService (pour notifications)
       │
       ├──────► StockService
       │            │
       │            └──► Gère les mouvements de stock
       │
       └──────► EmailService
                    │
                    └──► Envoie les notifications
```

---

## 📊 Exemples d'utilisation complète

### Scénario 1: Processus d'achat complet

```php
// 1. L'utilisateur ajoute des produits au panier
$cart = $cartService->addItem($user, $product1, 50);
$cart = $cartService->addItem($user, $product2, 100);

// 2. Calculer les totaux avec prix dégressifs
$totals = $cartService->calculateTotals($cart);
// Résultat: ['sous_total' => 1250.50, 'total_economies' => 124.50, 'frais_livraison' => 15, 'total' => 1265.50]

// 3. Vérifier la disponibilité
$availability = $cartService->checkAvailability($cart);
if (!$availability['all_available']) {
    throw new Exception('Certains produits ne sont plus disponibles');
}

// 4. Créer la commande
$order = $orderService->createOrderFromCart(
    $user,
    $addressLivraison,
    $addressFacturation,
    'Livraison avant 18h'
);

// 5. Le stock est automatiquement réservé
// Le panier est automatiquement vidé

// 6. Envoyer l'email de confirmation
$emailService->sendOrderConfirmation($order);

// 7. Confirmer la commande
$orderService->confirmOrder($order);

// 8. Préparer la commande
$orderService->prepareOrder($order);

// 9. Expédier
$orderService->shipOrder(
    $order,
    'Colissimo',
    '6A12345678901',
    new \DateTime('+3 days')
);
$emailService->sendShippingConfirmation($order);

// 10. Marquer comme livrée
$orderService->deliverOrder($order);
$emailService->sendDeliveryConfirmation($order);

// 11. Demander un avis
$emailService->sendReviewRequest($order);
```

### Scénario 2: Gestion du stock

```php
// 1. Vérifier le stock d'un produit
$isAvailable = $stockService->isAvailable($product, 50);

// 2. Obtenir les produits avec stock faible
$lowStockProducts = $stockService->getLowStockProducts(10);

// 3. Envoyer une alerte si nécessaire
if (!empty($lowStockProducts)) {
    $emailService->sendLowStockAlert($lowStockProducts, 'admin@mpm.com');
}

// 4. Obtenir les prévisions de réapprovisionnement
$forecast = $stockService->getReplenishmentForecast($product, 30);
/*
Résultat:
[
    'current_stock' => 5,
    'sales_velocity' => 2.5,  // unités/jour
    'days_of_stock_remaining' => 2.0,
    'needs_replenishment' => true,
    'recommended_order_quantity' => 75
]
*/

// 5. Réapprovisionner
if ($forecast['needs_replenishment']) {
    $stockService->addStock(
        $product,
        $forecast['recommended_order_quantity'],
        'Réapprovisionnement automatique',
        'BL-2025-001'
    );
}

// 6. Vérifier l'intégrité du stock
$integrity = $stockService->verifyStockIntegrity($product);
if (!$integrity['is_consistent']) {
    // Ajuster si nécessaire
    $stockService->adjustStock(
        $product,
        $integrity['calculated_stock'],
        'Correction inventaire'
    );
}
```

### Scénario 3: Calcul des prix dégressifs

```php
// 1. Vérifier si le produit a des prix dégressifs
$hasVolumePricing = $pricingService->hasVolumePricing($product);

// 2. Obtenir tous les paliers
$tiers = $pricingService->getPriceTiers($product);
/*
Résultat:
[
    [
        'quantity_min' => 1,
        'quantity_max' => 9,
        'unit_price' => 10.00,
        'discount_percentage' => 0,
        'savings_per_unit' => 0,
        'savings_percentage' => 0
    ],
    [
        'quantity_min' => 10,
        'quantity_max' => 49,
        'unit_price' => 9.00,
        'discount_percentage' => 10,
        'savings_per_unit' => 1.00,
        'savings_percentage' => 10.0
    ],
    [
        'quantity_min' => 50,
        'quantity_max' => null,
        'unit_price' => 8.00,
        'discount_percentage' => 20,
        'savings_per_unit' => 2.00,
        'savings_percentage' => 20.0
    ]
]
*/

// 3. Calculer le prix pour une quantité spécifique
$price = $pricingService->calculatePrice($product, 35);  // 9.00€

// 4. Calculer les économies
$savings = $pricingService->calculateSavings($product, 35);
/*
Résultat:
[
    'base_unit_price' => 10.00,
    'actual_unit_price' => 9.00,
    'quantity' => 35,
    'base_total_price' => 350.00,
    'actual_total_price' => 315.00,
    'total_savings' => 35.00,
    'savings_percentage' => 10.0,
    'has_discount' => true
]
*/

// 5. Suggérer le prochain palier
$nextTier = $pricingService->suggestNextTier($product, 35);
/*
Résultat:
[
    'next_quantity' => 50,
    'additional_quantity_needed' => 15,
    'new_unit_price' => 8.00,
    'current_total' => 315.00,
    'next_total' => 400.00,
    'additional_cost' => 85.00,
    'new_savings_percentage' => 11.11
]
*/
```

---

## 🧪 Tests unitaires recommandés

### Test du PricingService
```php
public function testCalculatePriceWithVolumePricing()
{
    // Arrange
    $product = new Product();
    $product->setPrixBase(10.00);
    // Ajouter règles de prix dégressifs...
    
    // Act
    $price = $this->pricingService->calculatePrice($product, 50);
    
    // Assert
    $this->assertEquals(8.00, $price);
}
```

### Test du CartService
```php
public function testAddItemToCart()
{
    // Arrange
    $user = $this->createTestUser();
    $product = $this->createTestProduct();
    
    // Act
    $cart = $this->cartService->addItem($user, $product, 10);
    
    // Assert
    $this->assertCount(1, $cart->getItems());
}
```

---

## 🔐 Sécurité

- Tous les services vérifient les permissions utilisateur
- Les transactions de stock sont atomiques
- Les emails sont envoyés de manière asynchrone (recommandé)
- Les données sensibles ne sont jamais loggées

---

## 📈 Performance

### Optimisations recommandées:

1. **Cache Redis** pour les calculs de prix fréquents
2. **Queue Symfony Messenger** pour les emails asynchrones
3. **Index de base de données** sur les colonnes fréquemment recherchées
4. **Eager loading** des relations Doctrine

---

## 🚀 Prochaines étapes

1. Copier tous les services dans votre projet
2. Configurer les variables d'environnement
3. Créer les templates d'emails dans `templates/email/`
4. Tester chaque service individuellement
5. Intégrer avec vos Controllers existants

---

**Bon développement ! 🎉**
