import api from './api';

// Helpers pour normaliser les réponses d'API variées
const pickArray = (payload) => {
  if (Array.isArray(payload)) return payload;
  if (!payload || typeof payload !== 'object') return [];
  if (Array.isArray(payload.products)) return payload.products; // API actuelle
  if (Array.isArray(payload.data)) return payload.data;
  if (Array.isArray(payload.items)) return payload.items;
  if (Array.isArray(payload.results)) return payload.results;
  if (Array.isArray(payload['hydra:member'])) return payload['hydra:member'];
  if (Array.isArray(payload.rows)) return payload.rows;
  return [];
};

const pickTotal = (payload, list) => {
  const size = Array.isArray(list) ? list.length : 0;
  if (!payload || typeof payload !== 'object') return size;
  return (
    payload.total ??
    payload['hydra:totalItems'] ??
    payload.count ??
    (payload.pagination && payload.pagination.total) ??
    size
  );
};

/**
 * Service de gestion des produits
 * Gère les opérations CRUD sur les produits
 */
const productService = {
  /**
   * Récupérer la liste des produits avec pagination et filtres
   * @param {Object} params - Paramètres de recherche
   * @param {number} params.page - Numéro de page
   * @param {number} params.limit - Nombre de produits par page
   * @param {number} params.category_id - ID de la catégorie
   * @param {string} params.search - Terme de recherche
   * @returns {Promise<Object>} Liste des produits et métadonnées
   */
  getProducts: async (params = {}) => {
    try {
      const response = await api.get('/products', { params });
      
      const list = pickArray(response.data);
      const total = pickTotal(response.data, list);
      const pageNum = (response.data && (response.data.page ?? response.data.current_page ?? response.data.pagination?.page)) || params.page || 1;
      const limitNum = (response.data && (response.data.limit ?? response.data.per_page ?? response.data.pagination?.perPage)) || params.limit || 12;
      
      return {
        data: list,
        total: total,
        page: pageNum,
        limit: limitNum,
      };
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer un produit par son ID
   * @param {number} id - ID du produit
   * @returns {Promise<Object>} Données du produit
   */
  getProductById: async (id) => {
    try {
      const response = await api.get(`/products/${id}`);
      const payload = response.data;

      // Extraire l'objet produit quelle que soit l'enveloppe
      const raw = (payload && (payload.product || payload.data)) || payload;

      if (!raw || typeof raw !== 'object') {
        throw new Error('Produit introuvable');
      }

      // Normalisation des champs pour s'aligner avec les composants
      const categorieSrc = raw.categorie || raw.category || null;
      const categorie = categorieSrc && typeof categorieSrc === 'object'
        ? { id: categorieSrc.id ?? categorieSrc._id ?? null, nom: categorieSrc.nom || categorieSrc.name || '' }
        : null;

      const prixDeg = Array.isArray(raw.prix_degressifs) ? raw.prix_degressifs : [];

      const normalized = {
        ...raw,
        // Fallbacks et conversions
        nom: raw.nom || raw.name || 'Produit',
        description: raw.description || raw.description_courte || '',
        description_courte: raw.description_courte || raw.description || '',
        image_principale: raw.image_principale || raw.image || '',
        reference: raw.reference || raw.sku || '',
        prix_unitaire: Number(raw.prix_unitaire),
        stock_disponible: Number.isFinite(Number(raw.stock_disponible)) ? Number(raw.stock_disponible) : 0,
        en_stock: typeof raw.en_stock === 'boolean' ? raw.en_stock : (Number(raw.stock_disponible) > 0),
        prix_degressifs: prixDeg,
        categorie,
      };

      return normalized;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Rechercher des produits
   * @param {string} query - Terme de recherche
   * @returns {Promise<Object>} Résultats de recherche
   */
  searchProducts: async (query) => {
    try {
      const response = await api.get('/products/search', {
        params: { q: query }
      });
      
      // La réponse du backend retourne 'products' ou 'data'
      const list = response.data.products || pickArray(response.data);
      const total = response.data.total || pickTotal(response.data, list);
      
      return {
        data: list,
        total: total,
      };
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer toutes les catégories
   * @returns {Promise<Array>} Liste des catégories
   */
  getCategories: async () => {
    try {
      const response = await api.get('/categories');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer une catégorie par son ID
   * @param {number} id - ID de la catégorie
   * @returns {Promise<Object>} Données de la catégorie
   */
  getCategoryById: async (id) => {
    try {
      const response = await api.get(`/categories/${id}`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les produits d'une catégorie
   * @param {number} categoryId - ID de la catégorie
   * @param {Object} params - Paramètres de pagination
   * @returns {Promise<Object>} Liste des produits
   */
  getProductsByCategory: async (categoryId, params = {}) => {
    try {
      const response = await api.get(`/categories/${categoryId}/products`, {
        params
      });
      
      return {
        data: response.data.data || response.data,
        total: response.data.total || response.data.length,
      };
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les prix dégressifs d'un produit
   * @param {number} productId - ID du produit
   * @returns {Promise<Array>} Liste des prix dégressifs
   */
  getPricingTiers: async (productId) => {
    try {
      const response = await api.get(`/products/${productId}/pricing`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Calculer le prix applicable selon la quantité
   * @param {number} productId - ID du produit
   * @param {number} quantity - Quantité
   * @returns {Promise<Object>} Prix applicable et informations
   */
  calculatePrice: async (productId, quantity) => {
    try {
      const response = await api.post(`/products/${productId}/calculate-price`, {
        quantity
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les produits populaires
   * @param {number} limit - Nombre de produits à récupérer
   * @returns {Promise<Array>} Liste des produits populaires
   */
  getPopularProducts: async (limit = 6) => {
    try {
      const response = await api.get('/products/popular', {
        params: { limit }
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les produits en promotion
   * @param {number} limit - Nombre de produits à récupérer
   * @returns {Promise<Array>} Liste des produits en promo
   */
  getPromotionalProducts: async (limit = 6) => {
    try {
      const response = await api.get('/products/promotions', {
        params: { limit }
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les produits similaires
   * @param {number} productId - ID du produit de référence
   * @param {number} limit - Nombre de produits à récupérer
   * @returns {Promise<Array>} Liste des produits similaires
   */
  getSimilarProducts: async (productId, limit = 4) => {
    try {
      const response = await api.get(`/products/${productId}/similar`, {
        params: { limit }
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Vérifier la disponibilité d'un produit
   * @param {number} productId - ID du produit
   * @param {number} quantity - Quantité demandée
   * @returns {Promise<Object>} Informations de disponibilité
   */
  checkAvailability: async (productId, quantity) => {
    try {
      const response = await api.post(`/products/${productId}/check-availability`, {
        quantity
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },
};

export default productService;