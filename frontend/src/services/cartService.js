import api from './api';

/**
 * Service de gestion du panier
 * Gère les opérations sur le panier de l'utilisateur
 */
const cartService = {
  /**
   * Récupérer le panier de l'utilisateur connecté
   * @returns {Promise<Object>} Données du panier
   */
  getCart: async () => {
    try {
      const response = await api.get('/cart');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Ajouter un produit au panier
   * @param {number} productId - ID du produit
   * @param {number} quantity - Quantité à ajouter
   * @returns {Promise<Object>} Panier mis à jour
   */
  addItem: async (productId, quantity = 1) => {
    try {
      const response = await api.post('/cart/items', {
        product_id: productId,
        quantity,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Mettre à jour la quantité d'un article
   * @param {number} itemId - ID de l'article dans le panier
   * @param {number} quantity - Nouvelle quantité
   * @returns {Promise<Object>} Panier mis à jour
   */
  updateItem: async (itemId, quantity) => {
    try {
      const response = await api.put(`/cart/items/${itemId}`, {
        quantity,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Supprimer un article du panier
   * @param {number} itemId - ID de l'article dans le panier
   * @returns {Promise<Object>} Panier mis à jour
   */
  removeItem: async (itemId) => {
    try {
      const response = await api.delete(`/cart/items/${itemId}`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Vider complètement le panier
   * @returns {Promise<Object>} Panier vide
   */
  clearCart: async () => {
    try {
      const response = await api.delete('/cart');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer le résumé du panier (totaux)
   * @returns {Promise<Object>} Résumé avec sous-total, TVA, total
   */
  getCartSummary: async () => {
    try {
      const response = await api.get('/cart/summary');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Appliquer un code promo au panier
   * @param {string} code - Code promotionnel
   * @returns {Promise<Object>} Panier avec réduction appliquée
   */
  applyPromoCode: async (code) => {
    try {
      const response = await api.post('/cart/promo', {
        code,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Retirer un code promo du panier
   * @returns {Promise<Object>} Panier sans réduction
   */
  removePromoCode: async () => {
    try {
      const response = await api.delete('/cart/promo');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Synchroniser le panier local avec le serveur
   * Utilisé après connexion pour fusionner le panier local
   * @param {Array} items - Articles du panier local
   * @returns {Promise<Object>} Panier synchronisé
   */
  syncCart: async (items) => {
    try {
      const response = await api.post('/cart/sync', {
        items,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Vérifier la disponibilité de tous les articles du panier
   * @returns {Promise<Object>} Statut de disponibilité
   */
  checkCartAvailability: async () => {
    try {
      const response = await api.get('/cart/check-availability');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Calculer les frais de livraison
   * @param {number} addressId - ID de l'adresse de livraison
   * @returns {Promise<Object>} Frais de livraison
   */
  calculateShipping: async (addressId) => {
    try {
      const response = await api.post('/cart/shipping', {
        address_id: addressId,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer le nombre d'articles dans le panier
   * @returns {Promise<number>} Nombre d'articles
   */
  getItemCount: async () => {
    try {
      const response = await api.get('/cart/count');
      
      return response.data.count || 0;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Sauvegarder le panier pour plus tard
   * @returns {Promise<Object>} Panier sauvegardé
   */
  saveForLater: async () => {
    try {
      const response = await api.post('/cart/save');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Restaurer un panier sauvegardé
   * @param {number} savedCartId - ID du panier sauvegardé
   * @returns {Promise<Object>} Panier restauré
   */
  restoreSavedCart: async (savedCartId) => {
    try {
      const response = await api.post(`/cart/restore/${savedCartId}`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },
};

export default cartService;