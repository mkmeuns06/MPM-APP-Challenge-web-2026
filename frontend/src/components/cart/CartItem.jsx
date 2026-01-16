import React from 'react';
import Button from '../common/Button';
import { resolveImageUrl } from '../../utils/resolveImageUrl';

const CartItem = ({ item, onUpdateQuantity, onRemove }) => {
  const { produit, quantite, prix_unitaire_applique } = item;
  const total = (prix_unitaire_applique * quantite).toFixed(2);
  
  const handleQuantityChange = (newQuantity) => {
    if (newQuantity < 1) return;
    onUpdateQuantity(item.id, newQuantity);
  };
  
  return (
    <div className="flex items-center gap-4 p-4 bg-white rounded-[1.25rem] border border-[#E7E7E7]">
      {/* Image du produit */}
      <div className="flex-shrink-0 w-20 h-20 bg-gray-100 rounded-[1.25rem] overflow-hidden">
        <img 
          src={resolveImageUrl(produit.image_principale)} 
          alt={produit.nom}
          className="w-full h-full object-cover"
          onError={(e) => {
            e.currentTarget.onerror = null;
            e.currentTarget.src = '/placeholder-product.svg';
          }}
        />
      </div>
      
      {/* Informations du produit */}
      <div className="flex-1 min-w-0">
        <h3 className="font-semibold text-volcanic_stone truncate">
          {produit.nom}
        </h3>
        <p className="text-sm text-storm_gray mt-1">
          Prix unitaire: {prix_unitaire_applique.toFixed(2)}€
        </p>
        {prix_unitaire_applique < produit.prix_unitaire && (
          <p className="text-xs text-green-600 mt-1">
            Prix dégressif appliqué !
          </p>
        )}
      </div>
      
      {/* Contrôles de quantité */}
      <div className="flex items-center gap-2">
        <button
          onClick={() => handleQuantityChange(quantite - 1)}
          className="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors"
        >
          <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 12H4" />
          </svg>
        </button>
        
        <input
          type="number"
          value={quantite}
          onChange={(e) => handleQuantityChange(parseInt(e.target.value) || 1)}
          className="w-16 text-center border border-storm_gray/30 rounded-[1.25rem] py-1 focus:outline-none focus:ring-2 focus:ring-lava focus:border-lava"
          min="1"
        />
        
        <button
          onClick={() => handleQuantityChange(quantite + 1)}
          className="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors"
        >
          <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 4v16m8-8H4" />
          </svg>
        </button>
      </div>
      
      {/* Prix total */}
      <div className="text-right min-w-[80px]">
        <p className="font-bold text-gray-900">
          {total}€
        </p>
      </div>
      
      {/* Bouton supprimer */}
      <button
        onClick={() => onRemove(item.id)}
        className="text-red-500 hover:text-red-700 transition-colors p-2"
        title="Supprimer"
      >
        <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
      </button>
    </div>
  );
};

export default CartItem;