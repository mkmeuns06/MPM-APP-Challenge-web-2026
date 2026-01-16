# Controllers MPM Grossiste - Documentation

## 📋 Vue d'ensemble

Cette collection contient tous les **Controllers PHP** pour le backend du projet **MPM Grossiste** développé avec **Symfony**.

## 📁 Liste des Controllers

### 1. **AuthController** 🔐
**Fichier:** `AuthController.php`  
**Route de base:** `/api/auth`

**Endpoints:**
- `POST /api/auth/register` - Inscription d'un nouvel utilisateur
- `POST /api/auth/login` - Connexion et génération de token JWT
- `GET /api/auth/me` - Récupérer l'utilisateur connecté
- `PUT /api/auth/profile` - Mise à jour du profil utilisateur

**Fonctionnalités:**
- Hashage sécurisé des mots de passe
- Génération de tokens JWT
- Validation des données
- Gestion des types d'utilisateurs (particulier/professionnel)

---

### 2. **ProductController** 🛍️
**Fichier:** `ProductController.php`  
**Route de base:** `/api/products`

**Endpoints:**
- `GET /api/products` - Liste des produits avec filtres et pagination
- `GET /api/products/{id}` - Détails d'un produit
- `GET /api/products/category/{id}` - Produits d'une catégorie
- `GET /api/products/search` - Recherche de produits
- `GET /api/products/featured` - Produits en vedette
- `GET /api/products/{id}/pricing` - Prix dégressifs d'un produit

**Fonctionnalités:**
- Pagination intelligente
- Filtres avancés (catégorie, recherche, tri)
- Calcul des prix dégressifs
- Gestion des stocks
- Format détaillé ou simplifié selon le besoin

---

### 3. **CartController** 🛒
**Fichier:** `CartController.php`  
**Route de base:** `/api/cart`

**Endpoints:**
- `GET /api/cart` - Afficher le panier de l'utilisateur
- `POST /api/cart/add` - Ajouter un produit au panier
- `PUT /api/cart/update/{itemId}` - Mettre à jour la quantité
- `DELETE /api/cart/remove/{itemId}` - Supprimer un article
- `DELETE /api/cart/clear` - Vider le panier
- `GET /api/cart/totals` - Calculer les totaux
- `GET /api/cart/check-availability` - Vérifier la disponibilité

**Fonctionnalités:**
- Gestion complète du panier
- Vérification automatique des stocks
- Calcul des prix dégressifs en temps réel
- Validation avant commande
- Session persistante par utilisateur

---

### 4. **OrderController** 📦
**Fichier:** `OrderController.php`  
**Route de base:** `/api/orders`

**Endpoints:**
- `POST /api/orders` - Créer une commande depuis le panier
- `GET /api/orders` - Liste des commandes avec filtres
- `GET /api/orders/{id}` - Détails d'une commande
- `POST /api/orders/{id}/cancel` - Annuler une commande
- `GET /api/orders/{id}/tracking` - Suivi de livraison
- `GET /api/orders/stats` - Statistiques des commandes

**Fonctionnalités:**
- Création de commande depuis le panier
- Gestion des adresses de livraison/facturation
- Statuts de commande (en_attente, confirmée, expédiée, livrée, annulée)
- Suivi de livraison
- Historique complet
- Statistiques utilisateur

---

### 5. **CategoryController** 📂
**Fichier:** `CategoryController.php`  
**Route de base:** `/api/categories`

**Endpoints:**
- `GET /api/categories` - Liste de toutes les catégories
- `GET /api/categories/root` - Catégories principales
- `GET /api/categories/tree` - Arborescence complète
- `GET /api/categories/{id}` - Détails d'une catégorie
- `GET /api/categories/{id}/children` - Sous-catégories
- `GET /api/categories/{id}/breadcrumb` - Fil d'Ariane
- `GET /api/categories/search` - Recherche de catégories

**Fonctionnalités:**
- Structure hiérarchique (parent/enfant)
- Navigation breadcrumb
- Comptage des produits par catégorie
- Arborescence complète pour menu
- Recherche de catégories

---

### 6. **AddressController** 📍
**Fichier:** `AddressController.php`  
**Route de base:** `/api/addresses`

**Endpoints:**
- `GET /api/addresses` - Liste des adresses de l'utilisateur
- `POST /api/addresses` - Créer une nouvelle adresse
- `GET /api/addresses/{id}` - Détails d'une adresse
- `PUT /api/addresses/{id}` - Mettre à jour une adresse
- `DELETE /api/addresses/{id}` - Supprimer une adresse
- `POST /api/addresses/{id}/set-default` - Définir par défaut
- `GET /api/addresses/default/{type}` - Obtenir l'adresse par défaut

**Fonctionnalités:**
- Gestion multi-adresses
- Types: livraison et facturation
- Adresses par défaut
- Validation complète
- Sécurité (utilisateur propriétaire)

---

### 7. **ReviewController** ⭐
**Fichier:** `ReviewController.php`  
**Route de base:** `/api/reviews`

**Endpoints:**
- `GET /api/reviews/product/{productId}` - Avis d'un produit
- `POST /api/reviews` - Créer un avis
- `PUT /api/reviews/{id}` - Mettre à jour un avis
- `DELETE /api/reviews/{id}` - Supprimer un avis
- `GET /api/reviews/my-reviews` - Mes avis
- `POST /api/reviews/{id}/helpful` - Marquer comme utile

**Fonctionnalités:**
- Système de notes (1-5 étoiles)
- Commentaires détaillés
- Photos d'avis (jusqu'à 5 images)
- Vérification d'achat
- Validation avant publication
- Statistiques des notes
- Vote "utile"

---

## 🔧 Utilisation

### Prérequis
Assurez-vous d'avoir installé:
- Symfony 6.4+
- PHP 8.1+
- PostgreSQL
- LexikJWTAuthenticationBundle (pour JWT)
- Composer

### Installation

1. **Copier les controllers dans votre projet:**
```bash
cp *.php /votre-projet/src/Controller/
```

2. **Installer les dépendances:**
```bash
composer require lexik/jwt-authentication-bundle
composer require symfony/validator
```

3. **Configurer JWT:**
```bash
php bin/console lexik:jwt:generate-keypair
```

4. **Configurer le fichier `config/packages/lexik_jwt_authentication.yaml`:**
```yaml
lexik_jwt_authentication:
    secret_key: '%env(resolve:JWT_SECRET_KEY)%'
    public_key: '%env(resolve:JWT_PUBLIC_KEY)%'
    pass_phrase: '%env(JWT_PASSPHRASE)%'
    token_ttl: 3600
```

5. **Configurer le fichier `.env`:**
```env
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=votre_passphrase
```

---

## 🔒 Sécurité

### Authentification
Les controllers utilisent **JWT (JSON Web Tokens)** pour l'authentification.

**Routes publiques:**
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/products` (liste et détails)
- `GET /api/categories`

**Routes protégées (nécessitent un token JWT):**
- Toutes les routes de `/api/cart`
- Toutes les routes de `/api/orders`
- Toutes les routes de `/api/addresses`
- Toutes les routes de `/api/reviews`
- `GET /api/auth/me`
- `PUT /api/auth/profile`

### En-têtes requis pour les routes protégées
```http
Authorization: Bearer VOTRE_TOKEN_JWT
Content-Type: application/json
```

---

## 📊 Exemples de requêtes

### 1. **Inscription**
```http
POST /api/auth/register
Content-Type: application/json

{
  "email": "client@example.com",
  "password": "MotDePasseSecurise123!",
  "nom": "Dupont",
  "prenom": "Jean",
  "type": "particulier",
  "telephone": "0612345678"
}
```

### 2. **Connexion**
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "client@example.com",
  "password": "MotDePasseSecurise123!"
}
```

**Réponse:**
```json
{
  "message": "Connexion réussie",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {
    "id": 1,
    "email": "client@example.com",
    "nom": "Dupont",
    "prenom": "Jean",
    "type": "particulier"
  }
}
```

### 3. **Ajouter au panier**
```http
POST /api/cart/add
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
Content-Type: application/json

{
  "product_id": 15,
  "quantity": 10
}
```

### 4. **Créer une commande**
```http
POST /api/orders
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
Content-Type: application/json

{
  "address_livraison_id": 2,
  "address_facturation_id": 2,
  "notes": "Livraison avant 18h si possible"
}
```

### 5. **Laisser un avis**
```http
POST /api/reviews
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
Content-Type: application/json

{
  "product_id": 15,
  "note": 5,
  "titre": "Excellent produit!",
  "commentaire": "Très satisfait de mon achat. Livraison rapide et produit conforme.",
  "images": [
    "/uploads/reviews/photo1.jpg",
    "/uploads/reviews/photo2.jpg"
  ]
}
```

---

## ⚡ Services requis

Les controllers dépendent de plusieurs services qui doivent être créés:

### 1. **PricingService**
```php
// src/Service/PricingService.php
- calculatePrice(Product $product, int $quantity): float
```

### 2. **CartService**
```php
// src/Service/CartService.php
- getOrCreateCart(User $user): Cart
- addItem(User $user, Product $product, int $quantity): Cart
- updateItemQuantity(User $user, int $itemId, int $quantity): Cart
- removeItem(User $user, int $itemId): Cart
- clearCart(User $user): void
- calculateTotals(Cart $cart): array
```

### 3. **OrderService**
```php
// src/Service/OrderService.php
- createOrderFromCart(User $user, Address $livraison, Address $facturation, ?string $notes): Order
- cancelOrder(Order $order, ?string $reason): void
```

---

## 📝 Remarques importantes

### Pour le challenge (3 jours)
- **JOUR 1:** AuthController + ProductController + CategoryController
- **JOUR 2:** CartController + OrderController
- **JOUR 3:** AddressController + ReviewController (optionnel)

### Optimisations futures
- Ajouter un système de cache pour les produits
- Implémenter Elasticsearch pour la recherche avancée
- Ajouter des événements Symfony pour les notifications
- Créer un système de webhooks pour les statuts de commande
- Ajouter un rate limiting pour les API publiques

---

## 🐛 Dépannage

### Erreur JWT
```bash
php bin/console lexik:jwt:generate-keypair
chmod 644 config/jwt/private.pem
chmod 644 config/jwt/public.pem
```

### Erreur de base de données
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

### Problème de CORS
Ajoutez dans `config/packages/nelmio_cors.yaml`:
```yaml
nelmio_cors:
    defaults:
        origin_regex: true
        allow_origin: ['*']
        allow_methods: ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS']
        allow_headers: ['Content-Type', 'Authorization']
        max_age: 3600
```

---

## 📚 Documentation supplémentaire

- [Documentation Symfony](https://symfony.com/doc/current/index.html)
- [LexikJWTAuthenticationBundle](https://github.com/lexik/LexikJWTAuthenticationBundle)
- [API Platform](https://api-platform.com/)

---

## ✅ Checklist d'intégration

- [ ] Copier tous les controllers dans `src/Controller/`
- [ ] Créer les Services manquants (PricingService, CartService, OrderService)
- [ ] Configurer JWT
- [ ] Créer les Entities correspondantes
- [ ] Créer les Repositories
- [ ] Configurer les routes dans `config/routes.yaml` (si nécessaire)
- [ ] Tester tous les endpoints avec Postman/Insomnia
- [ ] Ajouter les validations avec Symfony Validator
- [ ] Configurer CORS pour le frontend React

---

