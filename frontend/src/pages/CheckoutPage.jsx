import React, { useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useCart } from '../hooks/useCart';
import { useAuth } from '../hooks/useAuth';
import CheckoutForm from '../components/orders/CheckoutForm';
import CartSummary from '../components/cart/CartSummary';
import Loader from '../components/common/Loader';
import { resolveImageUrl } from '../utils/resolveImageUrl';

const CheckoutPage = () => {
  const navigate = useNavigate();
  const { cart, loading } = useCart();
  const { isAuthenticated, user } = useAuth();
  
  // Rediriger si non authentifié
  useEffect(() => {
    if (!loading && !isAuthenticated) {
      navigate('/login?redirect=/checkout');
    }
  }, [isAuthenticated, loading, navigate]);
  
  // Rediriger si panier vide
  useEffect(() => {
    if (!loading && (!cart || !cart.items || cart.items.length === 0)) {
      navigate('/cart');
    }
  }, [cart, loading, navigate]);
  
  if (loading || !isAuthenticated) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <Loader size="lg" text="Chargement..." />
      </div>
    );
  }
  
  if (!cart || !cart.items || cart.items.length === 0) {
    return null;
  }
  
  return (
    <div className="min-h-screen bg-[#F6F6F6]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-[1.5rem] font-semibold text-volcanic_stone font-poppins mb-2">
            Finaliser ma commande
          </h1>
          <p className="text-storm_gray">
            Veuillez remplir les informations de livraison
          </p>
        </div>
        
        {/* Étapes de commande */}
        <div className="mb-8">
          <div className="flex items-center justify-center gap-4">
            <div className="flex items-center">
              <div className="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-semibold">
                ✓
              </div>
              <span className="ml-2 text-sm font-medium text-volcanic_stone">Panier</span>
            </div>
            
            <div className="w-16 h-0.5 bg-gray-300"></div>
            
            <div className="flex items-center">
              <div className="w-10 h-10 bg-lava text-white rounded-full flex items-center justify-center font-semibold">
                2
              </div>
              <span className="ml-2 text-sm font-medium text-volcanic_stone">Livraison</span>
            </div>
            
            <div className="w-16 h-0.5 bg-gray-300"></div>
            
            <div className="flex items-center">
              <div className="w-10 h-10 bg-gray-300 text-white rounded-full flex items-center justify-center font-semibold">
                3
              </div>
              <span className="ml-2 text-sm font-medium text-gray-600">Confirmation</span>
            </div>
          </div>
        </div>
        
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          {/* Formulaire de commande */}
          <div className="lg:col-span-2">
            <CheckoutForm cart={cart} />
          </div>
          
          {/* Résumé de la commande */}
          <div className="lg:col-span-1">
            <div className="bg-white rounded-[1.25rem] p-6 sticky top-20 border border-[#E7E7E7]">
              <h2 className="text-[1.25rem] font-semibold text-volcanic_stone mb-4">
                Récapitulatif de la commande
              </h2>
              
              {/* Articles */}
              <div className="space-y-3 mb-6 max-h-64 overflow-y-auto">
                {cart.items.map((item) => (
                  <div key={item.id} className="flex items-center gap-3">
                    <div className="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg overflow-hidden">
                      <img 
                        src={resolveImageUrl(item.produit.image_principale)} 
                        alt={item.produit.nom}
                        className="w-full h-full object-cover"
                        onError={(e) => {
                          e.currentTarget.onerror = null;
                          e.currentTarget.src = '/placeholder-product.svg';
                        }}
                      />
                    </div>
                    <div className="flex-1 min-w-0">
                      <p className="font-medium text-volcanic_stone text-sm truncate">
                        {item.produit.nom}
                      </p>
                      <p className="text-sm text-storm_gray">
                        Qté: {item.quantite}
                      </p>
                    </div>
                    <div className="text-right">
                      <p className="font-semibold text-gray-900 text-sm">
                        {(item.prix_unitaire_applique * item.quantite).toFixed(2)}€
                      </p>
                    </div>
                  </div>
                ))}
              </div>
              
              {/* Totaux */}
              <CartSummary cart={cart} onCheckout={() => {
                const form = document.getElementById('checkout-form');
                if (form) form.requestSubmit();
              }} />
            </div>
          </div>
        </div>
        
        {/* Sécurité */}
        <div className="mt-8 bg-lava/10 border border-lava/20 rounded-[1.25rem] p-4">
          <div className="flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6 text-lava flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <div>
              <p className="text-sm font-medium text-volcanic_stone">
                Paiement sécurisé
              </p>
              <p className="text-sm text-storm_gray mt-1">
                Toutes vos transactions sont cryptées et sécurisées
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default CheckoutPage;