import React from 'react';
import ProductCard from './ProductCard';
import Loader from '../common/Loader';

const ProductList = ({ products, loading, onAddToCart, showPromoBadges = false }) => {
  const items = Array.isArray(products) ? products : [];

  if (loading) {
    return (
      <div className="flex justify-center items-center py-20">
        <Loader size="lg" text="Chargement des produits..." />
      </div>
    );
  }
  
  if (items.length === 0) {
    return (
      <div className="text-center py-20">
        <p className="text-storm_gray text-lg">Aucun produit disponible</p>
      </div>
    );
  }
  
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      {items.map((product) => (
        <ProductCard 
          key={product?.id ?? Math.random()}
          product={product}
          onAddToCart={onAddToCart}
          showPromoBadges={showPromoBadges}
        />
      ))}
    </div>
  );
};

export default ProductList;