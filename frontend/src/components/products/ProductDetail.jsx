import React, { useState } from 'react';
import Card from '../common/Card';
import Button from '../common/Button';
import PricingTable from './PricingTable';
import { resolveImageUrl } from '../../utils/resolveImageUrl';

const ProductDetail = ({ product, onAddToCart }) => {
  const [quantity, setQuantity] = useState(1);
  const [selectedImage, setSelectedImage] = useState(product.image_principale);
  
  if (!product) return null;
  
  const { 
    nom, 
    description, 
    prix_unitaire, 
    stock_disponible, 
    reference,
    categorie,
    prix_degressifs 
  } = product;
  
  // Normalisation
  const unitPrice = Number(prix_unitaire);
  const hasValidUnitPrice = Number.isFinite(unitPrice);
  const tiers = Array.isArray(prix_degressifs) ? prix_degressifs : [];
  const normalizedTiers = tiers
    .map((t) => ({
      quantite_minimum: Number(t?.quantite_minimum) || 0,
      prix_unitaire: Number(t?.prix_unitaire),
    }))
    .filter((t) => Number.isFinite(t.prix_unitaire));
  const stock = Number.isFinite(Number(stock_disponible)) ? Number(stock_disponible) : 0;
  
  // Calculer le prix applicable en fonction de la quantité
  const getPriceForQuantity = (qty) => {
    if (!normalizedTiers.length) {
      return hasValidUnitPrice ? unitPrice : NaN;
    }
    
    // Trier les prix par quantité minimum décroissante
    const sortedPrices = [...normalizedTiers].sort((a, b) => b.quantite_minimum - a.quantite_minimum);
    
    // Trouver le prix applicable
    for (const price of sortedPrices) {
      if (qty >= price.quantite_minimum) {
        return price.prix_unitaire;
      }
    }
    
    return hasValidUnitPrice ? unitPrice : NaN;
  };
  
  const currentPrice = getPriceForQuantity(quantity);
  const totalPrice = Number.isFinite(currentPrice) ? (currentPrice * quantity).toFixed(2) : '—';
  const hasDiscount = normalizedTiers.length > 0 && Number.isFinite(currentPrice) && Number.isFinite(unitPrice) && currentPrice < unitPrice;
  
  const handleQuantityChange = (value) => {
    const newQuantity = parseInt(value) || 1;
    if (newQuantity >= 1 && newQuantity <= stock) {
      setQuantity(newQuantity);
    }
  };
  
  const handleAddToCart = () => {
    if (typeof onAddToCart === 'function') {
      onAddToCart(product, quantity);
    }
  };
  
  return (
    <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
      {/* Colonne gauche - Images */}
      <div>
        <Card padding="none">
          {/* Image principale */}
          <div className="relative pb-[100%] bg-gray-100 rounded-lg overflow-hidden">
            <img 
              src={resolveImageUrl(selectedImage)} 
              alt={nom}
              className="absolute inset-0 w-full h-full object-cover"
              onError={(e) => {
                e.currentTarget.onerror = null;
                e.currentTarget.src = '/placeholder-product.svg';
              }}
            />
          </div>
          
        </Card>
        
        {/* Informations complémentaires */}
        <Card className="mt-4">
          <h3 className="font-semibold text-gray-900 mb-3">Informations produit</h3>
          <div className="space-y-2 text-sm">
            <div className="flex justify-between">
              <span className="text-gray-600">Référence:</span>
              <span className="font-medium text-gray-900">{reference || 'N/A'}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Catégorie:</span>
              <span className="font-medium text-gray-900">{categorie?.nom || 'N/A'}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Stock:</span>
              <span className={`font-medium ${stock_disponible > 10 ? 'text-green-600' : 'text-orange-600'}`}>
                {stock_disponible > 0 ? `${stock_disponible} en stock` : 'Rupture de stock'}
              </span>
            </div>

              {/**Badge promotionnel template**/}
            <div className="flex justify-between">
                <span className="text-gray-600">Promotion:</span>

                <div className={"flex flex-row items-center gap-[0.5rem]"}>
                    <span className="font-medium text-white bg-lava px-2 py-1 rounded-full text-xs">
                        -20% pour 10 achetés
                    </span>
                    <span className="font-medium text-white bg-lava px-2 py-1 rounded-full text-xs">
                        -40% pour 15 achetés
                    </span>
                </div>
            </div>



          </div>
        </Card>
      </div>
      
      {/* Colonne droite - Détails */}
      <div>
        <div className="space-y-6">
          {/* En-tête */}
          <div>
            <h1 className="text-3xl font-bold text-volcanic_stone mb-2">
              {nom}
            </h1>
            {categorie && (
              <p className="text-sm text-gray-600">
                {categorie.nom}
              </p>
            )}
          </div>
          
          {/* Description */}
          {description && (
            <Card>
              <h3 className="font-semibold text-gray-900 mb-2">Description</h3>
              <p className="text-gray-700 leading-relaxed">
                {description}
              </p>
            </Card>
          )}
          
          {/* Prix et quantité */}
          <Card>
            <div className="space-y-4">
              {/* Prix */}
              <div>
                <div className="flex items-baseline gap-3 mb-2">
                  <span className="text-3xl font-bold text-lava">
                    {Number.isFinite(currentPrice) ? `${currentPrice.toFixed(2)}€` : 'Prix indisponible'}
                  </span>
                  <span className="text-gray-600">/ unité</span>
                  {Number.isFinite(currentPrice) && hasValidUnitPrice && currentPrice < unitPrice && (
                    <span className="text-sm bg-green-100 text-green-700 px-2 py-1 rounded font-semibold">
                      -{((1 - currentPrice / unitPrice) * 100).toFixed(0)}%
                    </span>
                  )}
                </div>
                {Number.isFinite(currentPrice) && hasValidUnitPrice && currentPrice < unitPrice && (
                  <p className="text-sm text-gray-600 line-through">
                    Prix de base: {unitPrice.toFixed(2)}€
                  </p>
                )}
              </div>
              
              {/* Sélecteur de quantité */}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-2">
                  Quantité
                </label>
                <div className="flex items-center gap-3">
                  <button
                    onClick={() => handleQuantityChange(quantity - 1)}
                    disabled={quantity <= 1}
                    className="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 12H4" />
                    </svg>
                  </button>
                  
                  <input
                    type="number"
                    value={quantity}
                    onChange={(e) => handleQuantityChange(e.target.value)}
                    className="w-20 text-center border border-gray-300 rounded-lg py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    min="1"
                    max={stock_disponible}
                  />
                  
                  <button
                    onClick={() => handleQuantityChange(quantity + 1)}
                    disabled={quantity >= stock_disponible}
                    className="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 4v16m8-8H4" />
                    </svg>
                  </button>
                  
                  <span className="text-gray-600 ml-2">
                    / {stock_disponible} disponibles
                  </span>
                </div>
              </div>
              
              {/* Total */}
              <div className="pt-4 border-t border-gray-200">
                <div className="flex justify-between items-center mb-4">
                  <span className="text-lg font-medium text-gray-700">Total</span>
                  <span className="text-2xl font-bold text-gray-900">{totalPrice}€</span>
                </div>
                
                <Button 
                  variant="primary" 
                  className="w-full"
                  onClick={handleAddToCart}
                  disabled={stock_disponible <= 0}
                >
                  {stock_disponible > 0 ? 'Ajouter au panier' : 'Rupture de stock'}
                </Button>
              </div>
            </div>
          </Card>
          
          {/* Avantages */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div className="flex items-start gap-3 p-4 bg-lava/10 rounded-lg">
              <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6 text-lava flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
              </svg>
              <div>
                <p className="font-semibold text-volcanic_stone text-sm">Livraison rapide</p>
                <p className="text-xs text-gray-600 mt-1">Expédition sous 24-48h</p>
              </div>
            </div>
            
            <div className="flex items-start gap-3 p-4 bg-lava/10 rounded-lg">
              <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6 text-lava flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div>
                <p className="font-semibold text-volcanic_stone text-sm">Qualité garantie</p>
                <p className="text-xs text-storm_gray mt-1">Contrôle qualité strict</p>
              </div>
            </div>
          </div>
        </div>
        
        {/* Table des prix dégressifs */}
        {hasDiscount && (
          <PricingTable 
            prixDegressifs={prix_degressifs} 
            prixUnitaire={prix_unitaire}
          />
        )}
      </div>
    </div>
  );
};

export default ProductDetail;