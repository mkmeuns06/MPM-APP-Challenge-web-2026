import { useContext } from 'react';
import { CartContext } from '../context/CartContext';

/**
 * Hook personnalisé pour accéder au contexte du panier
 * 
 * @returns {Object} Contexte du panier avec toutes ses méthodes
 * @throws {Error} Si utilisé en dehors d'un CartProvider
 * 
 * @example
 * const { cart, itemCount, addToCart, removeFromCart } = useCart();
 * 
 * const handleAdd = async () => {
 *   await addToCart(product, 5);
 *   alert(`${itemCount} articles dans le panier`);
 * };
 */
export const useCart = () => {
  const context = useContext(CartContext);
  
  if (context === undefined) {
    throw new Error('useCart doit être utilisé à l\'intérieur d\'un CartProvider');
  }
  
  return context;
};

export default useCart;