import { useState, useEffect, useCallback } from 'react';
import productService from '../services/productService';

/**
 * Hook personnalisé pour gérer les produits
 * Gère le chargement, la pagination, le filtrage et la recherche de produits
 * 
 * @param {Object} options - Options de configuration
 * @param {number} options.categoryId - ID de la catégorie à filtrer
 * @param {string} options.searchTerm - Terme de recherche
 * @param {number} options.limit - Nombre de produits par page
 * @param {boolean} options.autoLoad - Charger automatiquement au montage
 * 
 * @returns {Object} État et méthodes pour gérer les produits
 * 
 * @example
 * const { products, loading, error, loadProducts, searchProducts } = useProducts({
 *   categoryId: 1,
 *   limit: 12
 * });
 */
export const useProducts = (options = {}) => {
  const {
    categoryId = null,
    searchTerm = '',
    limit = 12,
    autoLoad = true
  } = options;

  // États
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [hasMore, setHasMore] = useState(true);
  const [page, setPage] = useState(1);
  const [totalProducts, setTotalProducts] = useState(0);

  /**
   * Charger les produits depuis l'API
   */
  const loadProducts = useCallback(async (resetPage = false) => {
    setLoading(true);
    setError(null);

    try {
      const currentPage = resetPage ? 1 : page;
      
      const params = {
        page: currentPage,
        limit,
        ...(categoryId && { category_id: categoryId }),
        ...(searchTerm && { search: searchTerm })
      };

      const response = await productService.getProducts(params);
      
      if (resetPage) {
        setProducts(response.data);
        setPage(1);
      } else {
        setProducts(prev => [...prev, ...response.data]);
      }
      
      setTotalProducts(response.total || response.data.length);
      setHasMore(response.data.length === limit);
      
      return response.data;
    } catch (err) {
      setError(err.message || 'Erreur lors du chargement des produits');
      console.error('Erreur useProducts:', err);
      return [];
    } finally {
      setLoading(false);
    }
  }, [page, limit, categoryId, searchTerm]);

  /**
   * Charger la page suivante de produits
   */
  const loadMore = useCallback(() => {
    if (!loading && hasMore) {
      setPage(prev => prev + 1);
    }
  }, [loading, hasMore]);

  /**
   * Rechercher des produits
   */
  const searchProducts = useCallback(async (term) => {
    setLoading(true);
    setError(null);
    setPage(1);

    try {
      const response = await productService.searchProducts(term);
      setProducts(response.data);
      setTotalProducts(response.total || response.data.length);
      setHasMore(false); // Pas de pagination pour la recherche
      return response.data;
    } catch (err) {
      setError(err.message || 'Erreur lors de la recherche');
      console.error('Erreur searchProducts:', err);
      return [];
    } finally {
      setLoading(false);
    }
  }, []);

  /**
   * Filtrer les produits par catégorie
   */
  const filterByCategory = useCallback(async (catId) => {
    setPage(1);
    const params = {
      page: 1,
      limit,
      ...(catId && { category_id: catId })
    };

    setLoading(true);
    setError(null);

    try {
      const response = await productService.getProducts(params);
      setProducts(response.data);
      setTotalProducts(response.total || response.data.length);
      setHasMore(response.data.length === limit);
      return response.data;
    } catch (err) {
      setError(err.message || 'Erreur lors du filtrage');
      console.error('Erreur filterByCategory:', err);
      return [];
    } finally {
      setLoading(false);
    }
  }, [limit]);

  /**
   * Rafraîchir la liste des produits
   */
  const refresh = useCallback(() => {
    setPage(1);
    loadProducts(true);
  }, [loadProducts]);

  /**
   * Réinitialiser tous les filtres
   */
  const reset = useCallback(() => {
    setProducts([]);
    setPage(1);
    setError(null);
    setHasMore(true);
  }, []);

  // Charger automatiquement les produits au montage ou quand les dépendances changent
  useEffect(() => {
    if (autoLoad) {
      loadProducts(page === 1);
    }
  }, [categoryId, searchTerm, page]);

  return {
    // État
    products,
    loading,
    error,
    hasMore,
    page,
    totalProducts,
    
    // Actions
    loadProducts,
    loadMore,
    searchProducts,
    filterByCategory,
    refresh,
    reset,
  };
};

/**
 * Hook pour charger un produit unique
 * 
 * @param {number} productId - ID du produit à charger
 * 
 * @returns {Object} État et données du produit
 * 
 * @example
 * const { product, loading, error } = useProduct(productId);
 */
export const useProduct = (productId) => {
  const [product, setProduct] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const loadProduct = async () => {
      if (!productId) {
        setLoading(false);
        return;
      }

      setLoading(true);
      setError(null);

      try {
        const data = await productService.getProductById(productId);
        setProduct(data);
      } catch (err) {
        setError(err.message || 'Erreur lors du chargement du produit');
        console.error('Erreur useProduct:', err);
      } finally {
        setLoading(false);
      }
    };

    loadProduct();
  }, [productId]);

  const refresh = useCallback(async () => {
    if (!productId) return;
    
    setLoading(true);
    try {
      const data = await productService.getProductById(productId);
      setProduct(data);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  }, [productId]);

  return {
    product,
    loading,
    error,
    refresh,
  };
};

/**
 * Hook pour charger les catégories
 * 
 * @returns {Object} État et données des catégories
 * 
 * @example
 * const { categories, loading } = useCategories();
 */
export const useCategories = () => {
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const loadCategories = async () => {
      setLoading(true);
      setError(null);

      try {
        const data = await productService.getCategories();
        setCategories(data);
      } catch (err) {
        setError(err.message || 'Erreur lors du chargement des catégories');
        console.error('Erreur useCategories:', err);
      } finally {
        setLoading(false);
      }
    };

    loadCategories();
  }, []);

  const refresh = useCallback(async () => {
    setLoading(true);
    try {
      const data = await productService.getCategories();
      setCategories(data);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  }, []);

  return {
    categories,
    loading,
    error,
    refresh,
  };
};

export default useProducts;