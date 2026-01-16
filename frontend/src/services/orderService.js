import api from './api';

/**
 * Service de gestion des commandes
 * Gère les opérations sur les commandes
 */
const orderService = {
  /**
   * Créer une nouvelle commande à partir du panier
   * @param {Object} orderData - Données de la commande
   * @param {string} orderData.adresse_livraison - Adresse de livraison
   * @param {string} orderData.code_postal_livraison - Code postal
   * @param {string} orderData.ville_livraison - Ville
   * @param {string} orderData.pays_livraison - Pays
   * @param {string} orderData.adresse_facturation - Adresse de facturation
   * @param {string} orderData.notes - Notes optionnelles
   * @returns {Promise<Object>} Commande créée
   */
  createOrder: async (orderData) => {
    try {
      const response = await api.post('/orders', orderData);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer toutes les commandes de l'utilisateur
   * @param {Object} params - Paramètres de filtrage
   * @param {number} params.page - Numéro de page
   * @param {number} params.limit - Nombre de commandes par page
   * @param {string} params.status - Filtrer par statut
   * @returns {Promise<Array>} Liste des commandes
   */
  getOrders: async (params = {}) => {
    try {
      const response = await api.get('/orders', { params });
      
      return response.data.data || response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer une commande par son ID
   * @param {number} orderId - ID de la commande
   * @returns {Promise<Object>} Détails de la commande
   */
  getOrderById: async (orderId) => {
    try {
      const response = await api.get(`/orders/${orderId}`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Annuler une commande
   * @param {number} orderId - ID de la commande
   * @param {string} reason - Raison de l'annulation
   * @returns {Promise<Object>} Commande annulée
   */
  cancelOrder: async (orderId, reason = '') => {
    try {
      const response = await api.post(`/orders/${orderId}/cancel`, {
        reason,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer l'historique d'une commande
   * @param {number} orderId - ID de la commande
   * @returns {Promise<Array>} Historique des statuts
   */
  getOrderHistory: async (orderId) => {
    try {
      const response = await api.get(`/orders/${orderId}/history`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Télécharger la facture d'une commande
   * @param {number} orderId - ID de la commande
   * @returns {Promise<Blob>} Fichier PDF
   */
  downloadInvoice: async (orderId) => {
    try {
      const response = await api.get(`/orders/${orderId}/invoice`, {
        responseType: 'blob',
      });
      
      // Créer un lien de téléchargement
      const url = window.URL.createObjectURL(new Blob([response.data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `facture-${orderId}.pdf`);
      document.body.appendChild(link);
      link.click();
      link.remove();
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les commandes par statut
   * @param {string} status - Statut de la commande
   * @returns {Promise<Array>} Liste des commandes
   */
  getOrdersByStatus: async (status) => {
    try {
      const response = await api.get('/orders', {
        params: { status }
      });
      
      return response.data.data || response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Suivre une commande (tracking)
   * @param {number} orderId - ID de la commande
   * @returns {Promise<Object>} Informations de suivi
   */
  trackOrder: async (orderId) => {
    try {
      const response = await api.get(`/orders/${orderId}/tracking`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Confirmer la réception d'une commande
   * @param {number} orderId - ID de la commande
   * @returns {Promise<Object>} Commande mise à jour
   */
  confirmDelivery: async (orderId) => {
    try {
      const response = await api.post(`/orders/${orderId}/confirm-delivery`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Laisser un avis sur une commande
   * @param {number} orderId - ID de la commande
   * @param {Object} reviewData - Données de l'avis
   * @param {number} reviewData.rating - Note (1-5)
   * @param {string} reviewData.comment - Commentaire
   * @returns {Promise<Object>} Avis créé
   */
  reviewOrder: async (orderId, reviewData) => {
    try {
      const response = await api.post(`/orders/${orderId}/review`, reviewData);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Réorganiser une commande (créer une nouvelle commande identique)
   * @param {number} orderId - ID de la commande à réorganiser
   * @returns {Promise<Object>} Nouvelle commande créée
   */
  reorder: async (orderId) => {
    try {
      const response = await api.post(`/orders/${orderId}/reorder`);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les statistiques de commandes
   * @returns {Promise<Object>} Statistiques
   */
  getOrderStats: async () => {
    try {
      const response = await api.get('/orders/stats');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Demander un retour pour une commande
   * @param {number} orderId - ID de la commande
   * @param {Object} returnData - Données du retour
   * @param {Array} returnData.items - Articles à retourner
   * @param {string} returnData.reason - Raison du retour
   * @returns {Promise<Object>} Demande de retour créée
   */
  requestReturn: async (orderId, returnData) => {
    try {
      const response = await api.post(`/orders/${orderId}/return`, returnData);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Calculer l'estimation de livraison
   * @param {number} addressId - ID de l'adresse de livraison
   * @returns {Promise<Object>} Date estimée de livraison
   */
  estimateDelivery: async (addressId) => {
    try {
      const response = await api.post('/orders/estimate-delivery', {
        address_id: addressId,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Récupérer les commandes récentes
   * @param {number} limit - Nombre de commandes
   * @returns {Promise<Array>} Dernières commandes
   */
  getRecentOrders: async (limit = 5) => {
    try {
      const response = await api.get('/orders/recent', {
        params: { limit }
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },
};

export default orderService;