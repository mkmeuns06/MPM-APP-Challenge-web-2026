import React, { useState, useEffect } from 'react';
import {Link, useSearchParams} from 'react-router-dom';
import { useProducts } from '../hooks/useProducts';
import { useCart } from '../hooks/useCart';
import ProductList from '../components/products/ProductList';
import CategoryFilter from '../components/products/CategoryFilter';
import Search from '../components/common/Search';
import Button from '../components/common/Button';

const ProductsPage = () => {
  const [searchParams, setSearchParams] = useSearchParams();
  const [selectedCategory, setSelectedCategory] = useState(null);
  const [searchTerm, setSearchTerm] = useState('');
  
  const { 
    products, 
    loading, 
    error,
    hasMore,
    totalProducts,
    loadMore,
    searchProducts,
    filterByCategory 
  } = useProducts({ 
    categoryId: selectedCategory,
    limit: 12 
  });
  
  const { addToCart } = useCart();
  
  useEffect(() => {
    const categoryIdParam = searchParams.get('category_id');
    const search = searchParams.get('search');

    if (categoryIdParam) {
      const idNum = Number(categoryIdParam);
      setSelectedCategory(Number.isFinite(idNum) ? idNum : null);
      filterByCategory(Number.isFinite(idNum) ? idNum : null);
    } else {
      setSelectedCategory(null);
    }

    if (search) {
      setSearchTerm(search);
      searchProducts(search);
    } else if (!categoryIdParam) {
      // si ni recherche ni catégorie, réinitialise
      setSearchTerm('');
    }
  }, [searchParams]);
  
  const handleCategoryChange = (categoryId) => {
    setSelectedCategory(categoryId);
    setSearchTerm('');
    
    // Mettre à jour l'URL avec la clé back `category_id`
    if (categoryId) {
      setSearchParams({ category_id: categoryId.toString() });
    } else {
      setSearchParams({});
    }
    
    filterByCategory(categoryId);
  };
  
  const handleSearch = (term) => {
    setSearchTerm(term);
    setSelectedCategory(null);
    
    if (term) {
      setSearchParams({ search: term });
      searchProducts(term);
    } else {
      setSearchParams({});
    }
  };
  
  const handleAddToCart = async (product) => {
    try {
      await addToCart(product, 1);
    } catch (error) {
      console.error('Erreur ajout panier:', error);
    }
  };
  
  return (
    <div className="min-h-screen bg-gray-50 pb-6">
        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div className="flex flex-row items-center justify-between">
                <h2 className="text-[1.5rem] font-semibold text-volcanic_stone font-poppins">
                    Tous nos produits
                </h2>

                {/* Barre de recherche */}
                <Search
                    onSearch={handleSearch}
                    placeholder="Rechercher un produit..."
                    size="sm"
                />
            </div>
        </section>

        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {/* Informations */}
            <div className="flex items-center justify-between mb-6">
              <p className="text-gray-600">
                {loading ? (
                  'Chargement...'
                ) : (
                  <>
                    {totalProducts} produit{totalProducts > 1 ? 's' : ''} trouvé{totalProducts > 1 ? 's' : ''}
                    {searchTerm && ` pour "${searchTerm}"`}
                  </>
                )}
              </p>

            </div>

            {/* Message d'erreur */}
            {error && (
              <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                {error}
              </div>
            )}

            {/* Liste des produits */}
            <ProductList
              products={products}
              loading={loading}
              onAddToCart={handleAddToCart}
              showPromoBadges={String(searchTerm).toLowerCase().includes('promo')}
            />

            {/* Bouton Load More */}
            {hasMore && !loading && products.length > 0 && (
              <div className="text-center mt-12">
                  <a onClick={loadMore} className={"text-lava underline text-[0.75rem] font-normal font-inter cursor-pointer"}>
                      Voir tous nos produits
                  </a>
              </div>
            )}

            {/* Message aucun résultat */}
            {!loading && products.length === 0 && (
              <div className="text-center py-16">
                <svg xmlns="http://www.w3.org/2000/svg" className="h-24 w-24 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <h3 className="text-xl font-semibold text-gray-900 mb-2">
                  Aucun produit trouvé
                </h3>
                <p className="text-gray-600 mb-6">
                  Veuillez effectuer une nouvelle recherche.
                </p>
              </div>
            )}
        </section>
      </div>
  );
};

export default ProductsPage;