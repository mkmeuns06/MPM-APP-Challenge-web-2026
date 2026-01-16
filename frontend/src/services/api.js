import axios from 'axios';

// URL de base de l'API Symfony
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api';

// Créer une instance Axios
const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
  timeout: 10000, // 10 secondes
});

// Intercepteur de requête - Ajouter le token JWT
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

api.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    // Gérer les différents codes d'erreur
    if (error.response) {
      const { status, data } = error.response;
      
      switch (status) {
        case 401:
          // Token expiré ou invalide
          localStorage.removeItem('token');
          
          // Rediriger vers login si pas déjà sur la page de login
          if (window.location.pathname !== '/login') {
            window.location.href = '/login';
          }
          break;
          
        case 403:
          // Accès interdit
          console.error('Accès interdit:', data.message);
          break;
          
        case 404:
          // Remplace data.message par data tout court pour voir l'objet complet
          console.error('Ressource non trouvée. Détails:', data); 
          break;
          
        case 422:
          // Erreur de validation
          console.error('Erreur de validation:', data.errors);
          break;
          
        case 500:
          // Affiche l'objet data complet pour voir le message d'erreur de PHP
          console.error('Erreur serveur (Détails):', error.response.data);
          break;
          
        default:
          console.error('Erreur API:', data.message);
      }
    } else if (error.request) {
      console.error('Pas de réponse du serveur');
    } else {
      console.error('Erreur de requête:', error.message);
    }
    
    return Promise.reject(error);
  }
);

export default api;