import React, { createContext, useState, useEffect, useContext } from 'react';
import cartService from '../services/cartService';
import { AuthContext } from './AuthContext';

export const CartContext = createContext();

export const CartProvider = ({ children }) => {
  const { user, isAuthenticated } = useContext(AuthContext);
  const [cart, setCart] = useState(null);
  const [loading, setLoading] = useState(false);
  const [itemCount, setItemCount] = useState(0);
  const [totalAmount, setTotalAmount] = useState(0);

  // Charger le panier au montage et quand l'utilisateur change
  useEffect(() => {
    if (isAuthenticated) {
      loadCart();
    } else {
      // Si non connecté, charger le panier local
      loadLocalCart();
    }
  }, [isAuthenticated, user]);

  // Recalculer les totaux quand le panier change
  useEffect(() => {
    if (cart && cart.items) {
      calculateTotals();
    }
  }, [cart]);

  const loadCart = async () => {
    setLoading(true);
    try {
      const cartData = await cartService.getCart();
      setCart(cartData);
    } catch (error) {
      console.error('Erreur lors du chargement du panier:', error);
      // Si erreur, initialiser un panier vide
      setCart({ items: [] });
    } finally {
      setLoading(false);
    }
  };

  // Charger le panier depuis le localStorage
  const loadLocalCart = () => {
    try {
      const localCart = localStorage.getItem('cart');
      if (localCart) {
        setCart(JSON.parse(localCart));
      } else {
        setCart({ items: [] });
      }
    } catch (error) {
      console.error('Erreur lors du chargement du panier local:', error);
      setCart({ items: [] });
    }
  };

  // Sauvegarder le panier dans le localStorage
  const saveLocalCart = (cartData) => {
    try {
      localStorage.setItem('cart', JSON.stringify(cartData));
    } catch (error) {
      console.error('Erreur lors de la sauvegarde du panier local:', error);
    }
  };

  // Calculer le nombre d'articles et le montant total
  const calculateTotals = () => {
    if (!cart || !cart.items) {
      setItemCount(0);
      setTotalAmount(0);
      return;
    }

    const count = cart.items.reduce((sum, item) => sum + item.quantite, 0);
    const total = cart.items.reduce((sum, item) => {
      return sum + (item.prix_unitaire_applique * item.quantite);
    }, 0);

    setItemCount(count);
    setTotalAmount(total);
  };

  // Ajouter un produit au panier
  const addToCart = async (product, quantity = 1) => {
    try {
      if (isAuthenticated) {
        // Utilisateur connecté : utiliser l'API
        const updatedCart = await cartService.addItem(product.id, quantity);
        setCart(updatedCart);
        return updatedCart;
      } else {
        // Utilisateur non connecté : utiliser le localStorage
        const currentCart = cart || { items: [] };
        
        // Calculer le prix applicable
        const applicablePrice = getApplicablePrice(product, quantity);
        
        // Vérifier si le produit existe déjà
        const existingItemIndex = currentCart.items.findIndex(
          item => item.produit.id === product.id
        );
        
        if (existingItemIndex > -1) {
          // Mettre à jour la quantité
          currentCart.items[existingItemIndex].quantite += quantity;
          currentCart.items[existingItemIndex].prix_unitaire_applique = 
            getApplicablePrice(product, currentCart.items[existingItemIndex].quantite);
        } else {
          // Ajouter un nouveau produit
          currentCart.items.push({
            id: Date.now(), // ID temporaire
            produit: product,
            quantite: quantity,
            prix_unitaire_applique: applicablePrice
          });
        }
        
        setCart({ ...currentCart });
        saveLocalCart(currentCart);
        return currentCart;
      }
    } catch (error) {
      console.error('Erreur lors de l\'ajout au panier:', error);
      throw error;
    }
  };

  // Calculer le prix applicable en fonction de la quantité
  const getApplicablePrice = (product, quantity) => {
    if (!product.prix_degressifs || product.prix_degressifs.length === 0) {
      return product.prix_unitaire;
    }

    // Trier les prix par quantité minimum décroissante
    const sortedPrices = [...product.prix_degressifs].sort(
      (a, b) => b.quantite_minimum - a.quantite_minimum
    );

    // Trouver le prix applicable
    for (const price of sortedPrices) {
      if (quantity >= price.quantite_minimum) {
        return price.prix_unitaire;
      }
    }

    return product.prix_unitaire;
  };

  // Mettre à jour la quantité d'un article
  const updateQuantity = async (itemId, newQuantity) => {
    try {
      if (newQuantity < 1) {
        return removeFromCart(itemId);
      }

      if (isAuthenticated) {
        const updatedCart = await cartService.updateItem(itemId, newQuantity);
        setCart(updatedCart);
        return updatedCart;
      } else {
        const currentCart = { ...cart };
        const itemIndex = currentCart.items.findIndex(item => item.id === itemId);
        
        if (itemIndex > -1) {
          currentCart.items[itemIndex].quantite = newQuantity;
          currentCart.items[itemIndex].prix_unitaire_applique = 
            getApplicablePrice(currentCart.items[itemIndex].produit, newQuantity);
          
          setCart(currentCart);
          saveLocalCart(currentCart);
          return currentCart;
        }
      }
    } catch (error) {
      console.error('Erreur lors de la mise à jour de la quantité:', error);
      throw error;
    }
  };

  // Supprimer un article du panier
  const removeFromCart = async (itemId) => {
    try {
      if (isAuthenticated) {
        const updatedCart = await cartService.removeItem(itemId);
        setCart(updatedCart);
        return updatedCart;
      } else {
        const currentCart = { ...cart };
        currentCart.items = currentCart.items.filter(item => item.id !== itemId);
        
        setCart(currentCart);
        saveLocalCart(currentCart);
        return currentCart;
      }
    } catch (error) {
      console.error('Erreur lors de la suppression de l\'article:', error);
      throw error;
    }
  };

  // Vider le panier
  const clearCart = async () => {
    try {
      if (isAuthenticated) {
        await cartService.clearCart();
      } else {
        localStorage.removeItem('cart');
      }
      
      setCart({ items: [] });
    } catch (error) {
      console.error('Erreur lors du vidage du panier:', error);
      throw error;
    }
  };

  // Synchroniser le panier local avec le panier serveur après connexion
  const syncCart = async () => {
    try {
      const localCart = localStorage.getItem('cart');
      
      if (localCart && isAuthenticated) {
        const parsedCart = JSON.parse(localCart);
        
        // Ajouter tous les articles du panier local au panier serveur
        for (const item of parsedCart.items) {
          await cartService.addItem(item.produit.id, item.quantite);
        }
        
        // Supprimer le panier local
        localStorage.removeItem('cart');
        
        // Recharger le panier depuis le serveur
        await loadCart();
      }
    } catch (error) {
      console.error('Erreur lors de la synchronisation du panier:', error);
    }
  };

  // Obtenir un article du panier par ID produit
  const getCartItem = (productId) => {
    if (!cart || !cart.items) return null;
    return cart.items.find(item => item.produit.id === productId);
  };

  // Vérifier si un produit est dans le panier
  const isInCart = (productId) => {
    return getCartItem(productId) !== null;
  };

  const value = {
    cart,
    loading,
    itemCount,
    totalAmount,
    addToCart,
    updateQuantity,
    removeFromCart,
    clearCart,
    syncCart,
    getCartItem,
    isInCart,
    loadCart,
  };

  return (
    <CartContext.Provider value={value}>
      {children}
    </CartContext.Provider>
  );
};

export default CartContext;