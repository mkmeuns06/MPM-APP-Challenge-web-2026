# 🛒 MPM Grossiste - Frontend React

Application e-commerce B2B avec système de prix dégressifs.

## 🚀 Technologies

- **React 18** - Framework UI
- **React Router 6** - Navigation
- **Axios** - Requêtes HTTP
- **Tailwind CSS** - Styling
- **Vite** - Build tool

## 📦 Installation

### Prérequis
- Node.js >= 18.0.0
- npm ou yarn

### Étapes d'installation

```bash
# 1. Installer les dépendances
npm install

# 2. Copier le fichier d'environnement
cp .env.example .env

# 3. Configurer l'URL de l'API dans .env
# VITE_API_BASE_URL=http://localhost:8000/api

# 4. Lancer le serveur de développement
npm run dev
```

L'application sera accessible sur `http://localhost:3000`

## 📁 Structure du projet

```
frontend/
├── public/              # Assets statiques
├── src/
│   ├── components/      # Composants réutilisables
│   │   ├── common/      # Composants de base
│   │   ├── layout/      # Layout (Header, Footer)
│   │   ├── products/    # Composants produits
│   │   ├── cart/        # Composants panier
│   │   ├── orders/      # Composants commandes
│   │   └── auth/        # Composants authentification
│   │
│   ├── pages/           # Pages de l'application
│   │   ├── HomePage.jsx
│   │   ├── ProductsPage.jsx
│   │   ├── ProductDetailPage.jsx
│   │   ├── CartPage.jsx
│   │   ├── CheckoutPage.jsx
│   │   ├── OrdersPage.jsx
│   │   ├── AccountPage.jsx
│   │   ├── LoginPage.jsx
│   │   └── RegisterPage.jsx
│   │
│   ├── services/        # Services API
│   │   ├── api.js
│   │   ├── authService.js
│   │   ├── productService.js
│   │   ├── cartService.js
│   │   └── orderService.js
│   │
│   ├── hooks/           # Hooks personnalisés
│   │   ├── useAuth.js
│   │   ├── useCart.js
│   │   └── useProducts.js
│   │
│   ├── context/         # Contextes React
│   │   ├── AuthContext.jsx
│   │   └── CartContext.jsx
│   │
│   ├── utils/           # Utilitaires
│   │   ├── formatters.js
│   │   ├── validators.js
│   │   ├── constants.js
│   │   └── helpers.js
│   │
│   ├── App.jsx          # Composant principal
│   ├── main.jsx         # Point d'entrée
│   └── index.css        # Styles globaux
│
├── .env.example         # Variables d'environnement
├── package.json
├── vite.config.js
└── tailwind.config.js
```

## 🎯 Fonctionnalités principales

### ✅ Authentification
- Inscription (Particulier, Professionnel, Association)
- Connexion / Déconnexion
- Gestion du profil

### ✅ Catalogue produits
- Liste des produits avec pagination
- Filtrage par catégorie
- Recherche de produits
- Détail produit avec prix dégressifs
- Affichage du stock

### ✅ Panier
- Ajout/Modification/Suppression d'articles
- Calcul automatique des prix dégressifs
- Synchronisation connecté/non connecté
- Persistance localStorage

### ✅ Commandes
- Création de commande
- Liste des commandes
- Détail de commande
- Suivi de statut

### ✅ Gestion du compte
- Modification du profil
- Gestion des adresses
- Historique des commandes

## 🔧 Scripts disponibles

```bash
# Développement
npm run dev

# Build production
npm run build

# Preview build
npm run preview

# Lint
npm run lint
```

## 🌐 Variables d'environnement

Créer un fichier `.env` à la racine :

```env
VITE_API_BASE_URL=http://localhost:8000/api
VITE_APP_NAME=MPM Grossiste
```

## 🎨 Composants principaux

### Composants communs
- `Button` - Bouton réutilisable
- `Input` - Champ de saisie
- `Card` - Container
- `Loader` - Indicateur de chargement
- `Search` - Barre de recherche

### Composants spécifiques
- `ProductCard` - Carte produit
- `ProductDetail` - Détail produit
- `PricingTable` - Tableau prix dégressifs
- `CartItem` - Article du panier
- `OrderList` - Liste des commandes

## 🔐 Authentification

L'authentification utilise JWT stocké dans localStorage.
Le token est automatiquement ajouté aux requêtes via un intercepteur Axios.

```javascript
// Exemple d'utilisation
import { useAuth } from './hooks/useAuth';

function MyComponent() {
  const { user, login, logout } = useAuth();
  
  // ...
}
```

## 🛒 Gestion du panier

Le panier fonctionne pour utilisateurs connectés et non connectés :
- **Non connecté** : Stockage dans localStorage
- **Connecté** : Synchronisation avec l'API

```javascript
import { useCart } from './hooks/useCart';

function ProductCard({ product }) {
  const { addToCart } = useCart();
  
  const handleAdd = async () => {
    await addToCart(product, quantity);
  };
}
```

## 📊 État global

L'état global est géré via Context API :
- `AuthContext` - Authentification
- `CartContext` - Panier

## 🎯 Routes

```
/ - Accueil
/products - Liste produits
/products/:id - Détail produit
/cart - Panier
/checkout - Validation commande (protégé)
/orders - Mes commandes (protégé)
/account - Mon compte (protégé)
/login - Connexion
/register - Inscription
```

## 🔄 Workflow de développement

1. **Créer une branche**
   ```bash
   git checkout -b feature/ma-fonctionnalite
   ```

2. **Développer**
   ```bash
   npm run dev
   ```

3. **Tester**
   - Vérifier le responsive
   - Tester les formulaires
   - Vérifier les erreurs console

4. **Commit**
   ```bash
   git add .
   git commit -m "feat: description"
   ```

## 🐛 Debug

### Problèmes courants

**Erreur CORS**
- Vérifier la configuration du backend Symfony
- Autoriser l'origine `http://localhost:3000`

**API non accessible**
- Vérifier que le backend est lancé
- Vérifier `VITE_API_BASE_URL` dans `.env`

**Token expiré**
- Le token est automatiquement supprimé
- L'utilisateur est redirigé vers `/login`

## 📚 Documentation

Consulter les fichiers de documentation :
- `COMPOSANTS_README.md` - Documentation des composants
- `CONTEXTES_DOCUMENTATION.md` - Documentation des contextes
- `HOOKS_DOCUMENTATION.md` - Documentation des hooks
- `SERVICES_DOCUMENTATION.md` - Documentation des services
- `UTILS_DOCUMENTATION.md` - Documentation des utilitaires
- `PAGES_DOCUMENTATION.md` - Documentation des pages

## 🚀 Déploiement

### Build production

```bash
npm run build
```

Le build sera généré dans le dossier `dist/`

### Variables d'environnement production

Créer un fichier `.env.production` :

```env
VITE_API_BASE_URL=https://api.mpm-grossiste.com/api
```

## 📝 Conventions de code

- Composants : PascalCase (`ProductCard.jsx`)
- Fonctions : camelCase (`formatPrice`)
- Constantes : UPPER_SNAKE_CASE (`ORDER_STATUS`)
- Fichiers services : camelCase (`authService.js`)
- CSS : Tailwind CSS uniquement

## ✅ Checklist avant mise en production

- [ ] Tester toutes les pages
- [ ] Vérifier le responsive
- [ ] Tester les formulaires
- [ ] Vérifier les erreurs console
- [ ] Tester l'authentification
- [ ] Tester le panier
- [ ] Tester les commandes
- [ ] Optimiser les images
- [ ] Configurer les variables d'environnement
- [ ] Build production sans erreurs
- [ ] Tester le build en preview

## 📞 Support

Pour toute question, contacter l'équipe de développement.

---

**Développé avec ❤️ pour MPM Grossiste**