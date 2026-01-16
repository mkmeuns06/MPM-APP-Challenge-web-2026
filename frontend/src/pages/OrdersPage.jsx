import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../hooks/useAuth';
import orderService from '../services/orderService';
import OrderList from '../components/orders/OrderList';
import Loader from '../components/common/Loader';

const OrdersPage = () => {
  const navigate = useNavigate();
  const { isAuthenticated, user } = useAuth();
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  
  useEffect(() => {
    if (!isAuthenticated) {
      navigate('/login?redirect=/orders');
      return;
    }
    
    loadOrders();
  }, [isAuthenticated, navigate]);
  
  const loadOrders = async () => {
    setLoading(true);
    setError(null);
    
    try {
      const data = await orderService.getOrders();
      setOrders(data);
    } catch (err) {
      setError(err.message || 'Erreur lors du chargement des commandes');
      console.error('Erreur chargement commandes:', err);
    } finally {
      setLoading(false);
    }
  };
  
  if (!isAuthenticated) {
    return null; // Sera redirigé
  }
  
  return (
    <div className="min-h-screen bg-[#F6F6F6]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-[1.5rem] font-semibold text-volcanic_stone font-poppins mb-2">
            Mes commandes
          </h1>
          <p className="text-storm_gray">
            Retrouvez l'historique de toutes vos commandes
          </p>
        </div>
        

        {error && (
          <div className="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <div className="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div>
                <p className="font-medium">Erreur</p>
                <p className="text-sm">{error}</p>
              </div>
            </div>
          </div>
        )}
        
        {/* Liste des commandes */}
        <OrderList orders={orders} loading={loading} />
        
        {/* Bouton rafraîchir */}
        {!loading && orders.length > 0 && (
          <div className="mt-8 text-center">
            <button
              onClick={loadOrders}
              className="text-lava hover:opacity-90 font-medium inline-flex items-center gap-2"
            >
              <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              Actualiser
            </button>
          </div>
        )}
      </div>
    </div>
  );
};

export default OrdersPage;