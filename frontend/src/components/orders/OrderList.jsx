import React from 'react';
import { Link } from 'react-router-dom';
import Card from '../common/Card';
import Loader from '../common/Loader';
import { resolveImageUrl } from '../../utils/resolveImageUrl';

const OrderList = ({ orders, loading }) => {
  const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('fr-FR', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  };
  
  const getStatusColor = (statut) => {
    const colors = {
      'en_attente': 'bg-yellow-100 text-yellow-800',
      'confirmee': 'bg-blue-100 text-blue-800',
      'en_preparation': 'bg-purple-100 text-purple-800',
      'expediee': 'bg-indigo-100 text-indigo-800',
      'livree': 'bg-green-100 text-green-800',
      'annulee': 'bg-red-100 text-red-800',
    };
    return colors[statut] || 'bg-gray-100 text-gray-800';
  };
  
  const getStatusLabel = (statut) => {
    const labels = {
      'en_attente': 'En attente',
      'confirmee': 'Confirmée',
      'en_preparation': 'En préparation',
      'expediee': 'Expédiée',
      'livree': 'Livrée',
      'annulee': 'Annulée',
    };
    return labels[statut] || statut;
  };
  
  if (loading) {
    return (
      <div className="flex justify-center items-center py-20">
        <Loader size="lg" text="Chargement des commandes..." />
      </div>
    );
  }
  
  if (!orders || orders.length === 0) {
    return (
      <Card className="text-center py-12">
        <svg xmlns="http://www.w3.org/2000/svg" className="h-24 w-24 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p className="text-storm_gray text-lg mb-2">Aucune commande</p>
        <p className="text-storm_gray/80 text-sm">Vous n'avez pas encore passé de commande</p>
        <Link to="/products" className="inline-block mt-6">
          <button className="bg-lava text-white px-6 py-2 rounded-[1.25rem] hover:opacity-90 transition-colors">
            Découvrir nos produits
          </button>
        </Link>
      </Card>
    );
  }
  
  return (
    <div className="space-y-6">
      {orders.map((order) => (
        <Link key={order.id} to={`/orders/${order.id}`}>
          <Card hover className="transition-all duration-200 border border-[#E7E7E7]" shadow={false}>
            <div className="flex flex-col md:flex-row md:items-center gap-4">
              {/* Informations principales */}
              <div className="flex-1">
                <div className="flex items-center gap-3 mb-2">
                  <h3 className="text-lg font-semibold text-volcanic_stone">
                    Commande #{order.numero_commande}
                  </h3>
                  <span className={`px-3 py-1 rounded-full text-xs font-semibold ${getStatusColor(order.statut)}`}>
                    {getStatusLabel(order.statut)}
                  </span>
                </div>
                
                <div className="flex flex-wrap gap-4 text-sm text-storm_gray">
                  <span>
                    Date: {formatDate(order.date_commande)}
                  </span>
                  <span>
                    {order.items?.length || 0} article{(order.items?.length || 0) > 1 ? 's' : ''}
                  </span>
                </div>
              </div>
              
              {/* Montant */}
              <div className="text-right">
                <p className="text-2xl font-bold text-lava">
                  {order.montant_ttc?.toFixed(2)}€
                </p>
                <p className="text-sm text-storm_gray mt-1">
                  TTC
                </p>
              </div>
              
              {/* Flèche */}
              <div className="hidden md:block">
                <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6 text-storm_gray" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
            
            {/* Aperçu des produits */}
            {order.items && order.items.length > 0 && (
              <div className="mt-4 pt-4 border-t border-[#E7E7E7]">
                <div className="flex gap-2 overflow-x-auto">
                  {order.items.slice(0, 4).map((item, index) => (
                    <div key={index} className="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg overflow-hidden">
                      <img 
                        src={resolveImageUrl(item.produit?.image_principale)} 
                        alt={item.produit?.nom}
                        className="w-full h-full object-cover"
                        onError={(e) => {
                          e.currentTarget.onerror = null;
                          e.currentTarget.src = '/placeholder-product.svg';
                        }}
                      />
                    </div>
                  ))}
                  {order.items.length > 4 && (
                    <div className="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                      <span className="text-storm_gray text-sm font-semibold">
                        +{order.items.length - 4}
                      </span>
                    </div>
                  )}
                </div>
              </div>
            )}
          </Card>
        </Link>
      ))}
    </div>
  );
};

export default OrderList;