/**
 * Constantes de l'application
 * Valeurs constantes utilisées dans toute l'application
 */

// Statuts de commande
export const ORDER_STATUS = {
  EN_ATTENTE: 'en_attente',
  CONFIRMEE: 'confirmee',
  EN_PREPARATION: 'en_preparation',
  EXPEDIEE: 'expediee',
  LIVREE: 'livree',
  ANNULEE: 'annulee',
};

// Labels des statuts de commande
export const ORDER_STATUS_LABELS = {
  [ORDER_STATUS.EN_ATTENTE]: 'En attente',
  [ORDER_STATUS.CONFIRMEE]: 'Confirmée',
  [ORDER_STATUS.EN_PREPARATION]: 'En préparation',
  [ORDER_STATUS.EXPEDIEE]: 'Expédiée',
  [ORDER_STATUS.LIVREE]: 'Livrée',
  [ORDER_STATUS.ANNULEE]: 'Annulée',
};

// Couleurs des statuts de commande (Tailwind classes)
export const ORDER_STATUS_COLORS = {
  [ORDER_STATUS.EN_ATTENTE]: 'bg-yellow-100 text-yellow-800',
  [ORDER_STATUS.CONFIRMEE]: 'bg-blue-100 text-blue-800',
  [ORDER_STATUS.EN_PREPARATION]: 'bg-purple-100 text-purple-800',
  [ORDER_STATUS.EXPEDIEE]: 'bg-indigo-100 text-indigo-800',
  [ORDER_STATUS.LIVREE]: 'bg-green-100 text-green-800',
  [ORDER_STATUS.ANNULEE]: 'bg-red-100 text-red-800',
};

// Types de compte utilisateur
export const USER_TYPES = {
  PARTICULIER: 'particulier',
  PROFESSIONNEL: 'professionnel',
  ASSOCIATION: 'association',
};

// Labels des types de compte
export const USER_TYPE_LABELS = {
  [USER_TYPES.PARTICULIER]: 'Particulier',
  [USER_TYPES.PROFESSIONNEL]: 'Professionnel',
  [USER_TYPES.ASSOCIATION]: 'Association',
};

// Types d'adresse
export const ADDRESS_TYPES = {
  LIVRAISON: 'livraison',
  FACTURATION: 'facturation',
};

// Statuts de panier
export const CART_STATUS = {
  ACTIF: 'actif',
  ABANDONNE: 'abandonne',
  VALIDE: 'valide',
};

// TVA par défaut
export const DEFAULT_TAX_RATE = 0.20; // 20%

// Seuils de livraison
export const SHIPPING = {
  FREE_THRESHOLD: 100, // Livraison gratuite à partir de 100€
  STANDARD_COST: 9.90,
  EXPRESS_COST: 14.90,
};

// Pagination
export const PAGINATION = {
  DEFAULT_PAGE: 1,
  DEFAULT_LIMIT: 12,
  PRODUCTS_PER_PAGE: 12,
  ORDERS_PER_PAGE: 10,
};

// Limitations
export const LIMITS = {
  MIN_QUANTITY: 1,
  MAX_QUANTITY: 10000,
  MAX_CART_ITEMS: 50,
  MIN_ORDER_AMOUNT: 10,
  MAX_ORDER_AMOUNT: 100000,
};

// Formats de date
export const DATE_FORMATS = {
  SHORT: 'short',
  MEDIUM: 'medium',
  LONG: 'long',
  FULL: 'full',
};

// Durées (en millisecondes)
export const DURATIONS = {
  NOTIFICATION_DISPLAY: 3000,
  DEBOUNCE_SEARCH: 500,
  SESSION_TIMEOUT: 3600000, // 1 heure
};

// Messages d'erreur communs
export const ERROR_MESSAGES = {
  NETWORK_ERROR: 'Erreur de connexion au serveur',
  UNAUTHORIZED: 'Vous devez être connecté pour accéder à cette page',
  FORBIDDEN: 'Vous n\'avez pas les droits pour accéder à cette ressource',
  NOT_FOUND: 'Ressource introuvable',
  SERVER_ERROR: 'Erreur serveur, veuillez réessayer plus tard',
  VALIDATION_ERROR: 'Veuillez vérifier les informations saisies',
  STOCK_INSUFFICIENT: 'Stock insuffisant',
  CART_EMPTY: 'Votre panier est vide',
};

// Messages de succès communs
export const SUCCESS_MESSAGES = {
  LOGIN: 'Connexion réussie',
  LOGOUT: 'Déconnexion réussie',
  REGISTER: 'Inscription réussie',
  PROFILE_UPDATED: 'Profil mis à jour',
  PRODUCT_ADDED: 'Produit ajouté au panier',
  ORDER_CREATED: 'Commande créée avec succès',
  ORDER_CANCELLED: 'Commande annulée',
};

// Routes de l'application
export const ROUTES = {
  HOME: '/',
  PRODUCTS: '/products',
  PRODUCT_DETAIL: '/products/:id',
  CART: '/cart',
  CHECKOUT: '/checkout',
  ORDERS: '/orders',
  ORDER_DETAIL: '/orders/:id',
  ACCOUNT: '/account',
  LOGIN: '/login',
  REGISTER: '/register',
};

// Images par défaut
export const DEFAULT_IMAGES = {
  PRODUCT: '/placeholder-product.svg',
  USER_AVATAR: '/images/default-avatar.jpg',
  PLACEHOLDER: '/placeholder-product.svg',
};

// Regex patterns
export const PATTERNS = {
  EMAIL: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
  PHONE_FR: /^0[1-9]\d{8}$/,
  POSTAL_CODE_FR: /^\d{5}$/,
  SIRET: /^\d{14}$/,
  PASSWORD_STRONG: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/,
};

// Catégories de produits (à synchroniser avec la BDD)
export const PRODUCT_CATEGORIES = {
  ALIMENTAIRE: 1,
  HYGIENE: 2,
  PAPETERIE: 3,
  BOISSONS: 4,
};

// Tailles d'écran (breakpoints Tailwind)
export const BREAKPOINTS = {
  SM: 640,
  MD: 768,
  LG: 1024,
  XL: 1280,
  '2XL': 1536,
};

// Touches clavier
export const KEYS = {
  ENTER: 'Enter',
  ESCAPE: 'Escape',
  ARROW_UP: 'ArrowUp',
  ARROW_DOWN: 'ArrowDown',
  ARROW_LEFT: 'ArrowLeft',
  ARROW_RIGHT: 'ArrowRight',
};

// Modes de tri
export const SORT_OPTIONS = {
  RELEVANCE: 'relevance',
  PRICE_ASC: 'price_asc',
  PRICE_DESC: 'price_desc',
  NAME_ASC: 'name_asc',
  NAME_DESC: 'name_desc',
  NEWEST: 'newest',
};

// Labels des modes de tri
export const SORT_LABELS = {
  [SORT_OPTIONS.RELEVANCE]: 'Pertinence',
  [SORT_OPTIONS.PRICE_ASC]: 'Prix croissant',
  [SORT_OPTIONS.PRICE_DESC]: 'Prix décroissant',
  [SORT_OPTIONS.NAME_ASC]: 'Nom A-Z',
  [SORT_OPTIONS.NAME_DESC]: 'Nom Z-A',
  [SORT_OPTIONS.NEWEST]: 'Nouveautés',
};

// Méthodes de paiement (pour extension future)
export const PAYMENT_METHODS = {
  CREDIT_CARD: 'credit_card',
  BANK_TRANSFER: 'bank_transfer',
  PAYPAL: 'paypal',
};

// Modes de livraison
export const DELIVERY_METHODS = {
  STANDARD: 'standard',
  EXPRESS: 'express',
  PICKUP: 'pickup',
};

export default {
  ORDER_STATUS,
  ORDER_STATUS_LABELS,
  ORDER_STATUS_COLORS,
  USER_TYPES,
  USER_TYPE_LABELS,
  ADDRESS_TYPES,
  CART_STATUS,
  DEFAULT_TAX_RATE,
  SHIPPING,
  PAGINATION,
  LIMITS,
  DATE_FORMATS,
  DURATIONS,
  ERROR_MESSAGES,
  SUCCESS_MESSAGES,
  ROUTES,
  DEFAULT_IMAGES,
  PATTERNS,
  PRODUCT_CATEGORIES,
  BREAKPOINTS,
  KEYS,
  SORT_OPTIONS,
  SORT_LABELS,
  PAYMENT_METHODS,
  DELIVERY_METHODS,
};