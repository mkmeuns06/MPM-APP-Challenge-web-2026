import React from 'react';
import Card from '../common/Card';

const PricingTable = ({ prixDegressifs, prixUnitaire }) => {
  if (!prixDegressifs || prixDegressifs.length === 0) {
    return null;
  }
  
  // Trier les prix par quantité minimum
  const sortedPrices = [...prixDegressifs].sort((a, b) => a.quantite_minimum - b.quantite_minimum);
  
  return (
    <Card className="mt-6">
      <h3 className="text-lg font-semibold text-gray-900 mb-4">
        Prix dégressifs
      </h3>
      
      <div className="overflow-x-auto">
        <table className="w-full">
          <thead>
            <tr className="border-b border-gray-200">
              <th className="text-left py-3 px-4 text-sm font-semibold text-gray-700">
                Quantité
              </th>
              <th className="text-left py-3 px-4 text-sm font-semibold text-gray-700">
                Prix unitaire
              </th>
              <th className="text-left py-3 px-4 text-sm font-semibold text-gray-700">
                Réduction
              </th>
              <th className="text-left py-3 px-4 text-sm font-semibold text-gray-700">
                Économie
              </th>
            </tr>
          </thead>
          <tbody>
            {sortedPrices.map((prix, index) => {
              const economie = ((prixUnitaire - prix.prix_unitaire) * prix.quantite_minimum).toFixed(2);
              
              return (
                <tr 
                  key={index} 
                  className={`border-b border-gray-100 hover:bg-orange-50 transition-colors ${
                    index === sortedPrices.length - 1 ? 'bg-orange-50' : ''
                  }`}
                >
                  <td className="py-3 px-4 text-sm">
                    {prix.quantite_minimum === 1 ? 
                      '1 unité' : 
                      `À partir de ${prix.quantite_minimum} unités`
                    }
                  </td>
                  <td className="py-3 px-4">
                    <span className="font-semibold text-gray-900">
                      {prix.prix_unitaire.toFixed(2)}€
                    </span>
                  </td>
                  <td className="py-3 px-4">
                    {prix.pourcentage_reduction > 0 ? (
                      <span className="inline-block bg-orange-100 text-orange-700 text-xs font-semibold px-2 py-1 rounded">
                        -{prix.pourcentage_reduction}%
                      </span>
                    ) : (
                      <span className="text-gray-400 text-xs">Prix de base</span>
                    )}
                  </td>
                  <td className="py-3 px-4">
                    {economie > 0 ? (
                      <span className="text-green-600 font-medium text-sm">
                        +{economie}€
                      </span>
                    ) : (
                      <span className="text-gray-400 text-xs">-</span>
                    )}
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>
      
      <div className="mt-4 p-3 bg-orange-50 rounded-lg">
        <p className="text-sm text-orange-800">
          <span className="font-semibold">💡 Astuce :</span> Plus vous commandez en quantité, plus vous économisez !
        </p>
      </div>
    </Card>
  );
};

export default PricingTable;