import React, { useEffect, useState } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useAuth } from '../hooks/useAuth';
import orderService from '../services/orderService';
import Loader from '../components/common/Loader';
import OrderDetail from '../components/orders/OrderDetail';

const OrderDetailPage = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const { isAuthenticated } = useAuth();
  const [order, setOrder] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    if (!isAuthenticated) {
      navigate(`/login?redirect=/orders/${id}`);
      return;
    }
    loadOrder();
  }, [isAuthenticated, id]);

  const loadOrder = async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await orderService.getOrderById(id);
      setOrder(data);
    } catch (err) {
      setError(err.message || "Erreur lors du chargement de la commande");
    } finally {
      setLoading(false);
    }
  };

  if (!isAuthenticated) return null;

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <Loader size="lg" text="Chargement de la commande..." />
      </div>
    );
  }

  if (error) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <h2 className="text-2xl font-bold text-volcanic_stone mb-2">Erreur</h2>
          <p className="text-storm_gray mb-6">{error}</p>
          <button onClick={() => navigate('/orders')} className="text-lava underline">Retour aux commandes</button>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-[#F6F6F6]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="mb-8">
          <h1 className="text-[1.5rem] font-semibold text-volcanic_stone font-poppins mb-2">Détail de la commande</h1>
        </div>
        <OrderDetail order={order} />
      </div>
    </div>
  );
};

export default OrderDetailPage;
