/**
 * Export centralisé de tous les services
 * Permet d'importer facilement tous les services depuis un seul endroit
 */

import api from './api';
import authService from './authService';
import productService from './productService';
import cartService from './cartService';
import orderService from './orderService';

// Re-export pour imports nommés
export { api, authService, productService, cartService, orderService };

// Re-export par défaut pour compatibilité
export default {
  api,
  authService,
  productService,
  cartService,
  orderService,
};