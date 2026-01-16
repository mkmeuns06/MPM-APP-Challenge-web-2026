import api from './api';

/**
 * Service d'authentification
 * Gère la connexion, l'inscription et les informations utilisateur
 */
const authService = {
  /**
   * Connexion utilisateur
   * @param {string} email - Email de l'utilisateur
   * @param {string} password - Mot de passe
   * @returns {Promise<Object>} Données de l'utilisateur et token
   */
  login: async (email, password) => {
    try {
      const response = await api.post('/auth/login', {
        email,
        password,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Inscription d'un nouvel utilisateur
   * @param {Object} userData - Données de l'utilisateur
   * @returns {Promise<Object>} Données de l'utilisateur créé
   */
  register: async (userData) => {
    try {
      const response = await api.post('/auth/register', userData);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Déconnexion utilisateur
   * @returns {Promise<void>}
   */
  logout: async () => {
    try {
      await api.post('/auth/logout');
    } catch (error) {
      console.error('Erreur lors de la déconnexion:', error);
    } finally {
      // Toujours supprimer le token local
      localStorage.removeItem('token');
    }
  },

  /**
   * Récupérer les informations de l'utilisateur connecté
   * @returns {Promise<Object>} Données de l'utilisateur
   */
  getCurrentUser: async () => {
    try {
      const response = await api.get('/auth/me');
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Mettre à jour le profil de l'utilisateur
   * @param {Object} userData - Nouvelles données de l'utilisateur
   * @returns {Promise<Object>} Données mises à jour
   */
  updateProfile: async (userData) => {
    try {
      const response = await api.put('/auth/profile', userData);
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Demander un reset de mot de passe
   * @param {string} email - Email de l'utilisateur
   * @returns {Promise<Object>} Message de confirmation
   */
  forgotPassword: async (email) => {
    try {
      const response = await api.post('/auth/forgot-password', { email });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Réinitialiser le mot de passe
   * @param {string} token - Token de réinitialisation
   * @param {string} password - Nouveau mot de passe
   * @returns {Promise<Object>} Message de confirmation
   */
  resetPassword: async (token, password) => {
    try {
      const response = await api.post('/auth/reset-password', {
        token,
        password,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Changer le mot de passe
   * @param {string} currentPassword - Mot de passe actuel
   * @param {string} newPassword - Nouveau mot de passe
   * @returns {Promise<Object>} Message de confirmation
   */
  changePassword: async (currentPassword, newPassword) => {
    try {
      const response = await api.post('/auth/change-password', {
        current_password: currentPassword,
        new_password: newPassword,
      });
      
      return response.data;
    } catch (error) {
      throw error;
    }
  },

  /**
   * Vérifier si le token est valide
   * @returns {Promise<boolean>} True si valide
   */
  validateToken: async () => {
    try {
      await api.get('/auth/validate');
      return true;
    } catch (error) {
      return false;
    }
  },
};

export default authService;