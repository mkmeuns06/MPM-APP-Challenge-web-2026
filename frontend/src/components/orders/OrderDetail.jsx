import React from 'react';
import Card from '../common/Card';
import { resolveImageUrl } from '../../utils/resolveImageUrl';

const OrderDetail = ({ order }) => {
  if (!order) return null;
  
  const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('fr-FR', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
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
  
  return (
    <div className="space-y-8">
      {/* En-tête de la commande */}
      <Card className="border border-[#E7E7E7]" shadow={false}>
        <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div>
            <h2 className="text-[1.25rem] font-semibold text-volcanic_stone">
              Commande #{order.numero_commande}
            </h2>
            <p className="text-storm_gray mt-1">
              Passée le {formatDate(order.date_commande)}
            </p>
          </div>
          
          <div className="flex items-center gap-2">
            <span className={`px-4 py-2 rounded-full font-semibold text-sm ${getStatusColor(order.statut)}`}>
              {getStatusLabel(order.statut)}
            </span>
          </div>
        </div>
      </Card>
      
      {/* Articles de la commande */}
      <Card className="border border-[#E7E7E7]" shadow={false}>
        <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
          Articles commandés
        </h3>
        
        <div className="space-y-4">
          {order.items && order.items.map((item, index) => (
            <div key={index} className="flex items-center gap-4 pb-4 border-b border-[#E7E7E7] last:border-b-0 last:pb-0">
              <div className="flex-shrink-0 w-20 h-20 bg-gray-100 rounded-[1.25rem] overflow-hidden">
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
              
              <div className="flex-1 min-w-0">
                <h4 className="font-semibold text-volcanic_stone truncate">
                  {item.produit?.nom || 'Produit'}
                </h4>
                <p className="text-sm text-storm_gray mt-1">
                  Quantité: {item.quantite} × {Number(item.prix_unitaire).toFixed(2)}€
                </p>
              </div>
              
              <div className="text-right">
                <p className="font-bold text-volcanic_stone">
                  {(item.quantite * Number(item.prix_unitaire)).toFixed(2)}€
                </p>
              </div>
            </div>
          ))}
        </div>
        
        {/* Totaux */}
        <div className="mt-6 pt-6 border-t border-[#E7E7E7] space-y-2">
          <div className="flex justify-between text-storm_gray">
            <span>Sous-total</span>
            <span className="font-medium text-volcanic_stone">{order.montant_ht?.toFixed(2)}€</span>
          </div>
          <div className="flex justify-between text-storm_gray">
            <span>TVA (20%)</span>
            <span className="font-medium text-volcanic_stone">{order.montant_tva?.toFixed(2)}€</span>
          </div>
          <div className="flex justify-between text-lg font-bold text-volcanic_stone pt-2 border-t border-[#E7E7E7]">
            <span>Total</span>
            <span>{order.montant_ttc?.toFixed(2)}€</span>
          </div>
        </div>
      </Card>
      
      {/* Adresses */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        {/* Adresse de livraison */}
        <Card className="border border-[#E7E7E7]" shadow={false}>
          <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
            Adresse de livraison
          </h3>
          <div className="text-storm_gray space-y-1">
            <p>{order.adresse_livraison}</p>
            <p>{order.code_postal_livraison} {order.ville_livraison}</p>
            <p>{order.pays_livraison}</p>
          </div>
        </Card>
        
        {/* Adresse de facturation */}
        <Card className="border border-[#E7E7E7]" shadow={false}>
          <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
            Adresse de facturation
          </h3>
          <div className="text-storm_gray space-y-1">
            <p>{order.adresse_facturation}</p>
            <p>{order.code_postal_facturation} {order.ville_facturation}</p>
            <p>{order.pays_facturation}</p>
          </div>
        </Card>
      </div>
      
      {/* Notes */}
      {order.notes && (
        <Card className="border border-[#E7E7E7]" shadow={false}>
          <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
            Notes
          </h3>
          <p className="text-storm_gray whitespace-pre-wrap">
            {order.notes}
          </p>
        </Card>
      )}
    </div>
  );
};

export default OrderDetail;