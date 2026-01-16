import React from 'react';
import { Link } from 'react-router-dom';
import Card from '../common/Card';
import Button from '../common/Button';

const CartSummary = ({ cart, onCheckout }) => {
  if (!cart || !cart.items || cart.items.length === 0) {
    return null;
  }
  
  const calculateSubtotal = () => {
    return cart.items.reduce((sum, item) => {
      return sum + (item.prix_unitaire_applique * item.quantite);
    }, 0);
  };
  
  const subtotal = calculateSubtotal();
  const tva = subtotal * 0.20; // TVA 20%
  const total = subtotal + tva;
  
  return (
    <Card className="sticky top-20 border border-[#E7E7E7]" shadow={false}>
      <h2 className="text-[1.25rem] font-semibold text-volcanic_stone mb-4">
        Récapitulatif
      </h2>
      
      <div className="space-y-3 mb-6">
        <div className="flex justify-between text-storm_gray">
          <span>Sous-total</span>
          <span className="font-medium text-volcanic_stone">{subtotal.toFixed(2)}€</span>
        </div>
        
        <div className="flex justify-between text-storm_gray">
          <span>TVA (20%)</span>
          <span className="font-medium text-volcanic_stone">{tva.toFixed(2)}€</span>
        </div>
        
        <div className="border-t border-[#E7E7E7] pt-3">
          <div className="flex justify-between text-lg font-bold text-volcanic_stone">
            <span>Total</span>
            <span>{total.toFixed(2)}€</span>
          </div>
        </div>
      </div>
      
      <div className="flex flex-col gap-3">
        <Button 
          variant="primary" 
          className="w-full"
          onClick={onCheckout}
        >
          Passer la commande
        </Button>
        
        <Link to="/products">
          <Button variant="outline" className="w-full">
            Continuer mes achats
          </Button>
        </Link>
      </div>
      
      <div className="mt-6 p-4 bg-lava/10 rounded-[1.25rem]">
        <p className="text-sm text-volcanic_stone">
          <span className="font-semibold text-lava">Livraison gratuite</span> dès 100€ d'achat
        </p>
      </div>
    </Card>
  );
};

export default CartSummary;