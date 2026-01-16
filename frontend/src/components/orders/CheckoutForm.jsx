import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Input from '../common/Input';
import Button from '../common/Button';
import Card from '../common/Card';
import { useAuth } from '../../hooks/useAuth';
import orderService from '../../services/orderService';

const CheckoutForm = ({ cart, onSubmit }) => {
  const { user } = useAuth();
  const navigate = useNavigate();
  
  const [formData, setFormData] = useState({
    // Adresse de livraison
    adresse_livraison: '',
    code_postal_livraison: '',
    ville_livraison: '',
    pays_livraison: 'France',
    
    // Adresse de facturation
    adresse_facturation: '',
    code_postal_facturation: '',
    ville_facturation: '',
    pays_facturation: 'France',
    
    // Option
    meme_adresse: true,
    
    // Notes
    notes: '',
  });
  
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  
  useEffect(() => {
    if (user && user.adresses) {
      const adresseLivraison = user.adresses.find(a => a.type_adresse === 'livraison' && a.est_principale);
      if (adresseLivraison) {
        setFormData(prev => ({
          ...prev,
          adresse_livraison: adresseLivraison.adresse,
          code_postal_livraison: adresseLivraison.code_postal,
          ville_livraison: adresseLivraison.ville,
          pays_livraison: adresseLivraison.pays,
        }));
      }
    }
  }, [user]);
  
  const handleChange = (e) => {
    const { name, value, type, checked } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: type === 'checkbox' ? checked : value
    }));
  };
  
  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);
    
    try {
      const orderData = {
        ...formData,
        panier_id: cart.id,
      };
      
      if (formData.meme_adresse) {
        orderData.adresse_facturation = formData.adresse_livraison;
        orderData.code_postal_facturation = formData.code_postal_livraison;
        orderData.ville_facturation = formData.ville_livraison;
        orderData.pays_facturation = formData.pays_livraison;
      }
      
      const order = await orderService.createOrder(orderData);
      
      if (onSubmit) {
        onSubmit(order);
      }
      
      navigate(`/orders/${order.id}`, { 
        state: { message: 'Commande créée avec succès !' } 
      });
    } catch (err) {
      setError(err.response?.data?.message || 'Erreur lors de la création de la commande');
    } finally {
      setLoading(false);
    }
  };
  
  return (
    <form id="checkout-form" onSubmit={handleSubmit} className="space-y-6">
      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
          {error}
        </div>
      )}
      
      {/* Adresse de livraison */}
      <Card className="border border-[#E7E7E7]" shadow={false}>
          <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
            Adresse de livraison
          </h3>
        
        <div className="space-y-4">
          <Input
            label="Adresse"
            name="adresse_livraison"
            value={formData.adresse_livraison}
            onChange={handleChange}
            required
          />
          
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Input
              label="Code postal"
              name="code_postal_livraison"
              value={formData.code_postal_livraison}
              onChange={handleChange}
              required
            />
            
            <Input
              label="Ville"
              name="ville_livraison"
              value={formData.ville_livraison}
              onChange={handleChange}
              required
            />
          </div>
          
          <Input
            label="Pays"
            name="pays_livraison"
            value={formData.pays_livraison}
            onChange={handleChange}
            required
          />
        </div>
      </Card>
      
      {/* Option même adresse */}
      <div className="flex items-center">
        <input
          id="meme_adresse"
          name="meme_adresse"
          type="checkbox"
          checked={formData.meme_adresse}
          onChange={handleChange}
          className="h-4 w-4 text-lava focus:ring-lava border-storm_gray/30 rounded"
        />
        <label htmlFor="meme_adresse" className="ml-2 block text-sm text-storm_gray">
          Utiliser la même adresse pour la facturation
        </label>
      </div>
      
      {/* Adresse de facturation */}
      {!formData.meme_adresse && (
        <Card className="border border-[#E7E7E7]" shadow={false}>
          <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
            Adresse de facturation
          </h3>
          
          <div className="space-y-4">
            <Input
              label="Adresse"
              name="adresse_facturation"
              value={formData.adresse_facturation}
              onChange={handleChange}
              required
            />
            
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <Input
                label="Code postal"
                name="code_postal_facturation"
                value={formData.code_postal_facturation}
                onChange={handleChange}
                required
              />
              
              <Input
                label="Ville"
                name="ville_facturation"
                value={formData.ville_facturation}
                onChange={handleChange}
                required
              />
            </div>
            
            <Input
              label="Pays"
              name="pays_facturation"
              value={formData.pays_facturation}
              onChange={handleChange}
              required
            />
          </div>
        </Card>
      )}
      
      {/* Notes */}
      <Card className="border border-[#E7E7E7]" shadow={false}>
        <h3 className="text-[1rem] font-semibold text-volcanic_stone mb-4">
          Notes (optionnel)
        </h3>
        
        <textarea
          name="notes"
          value={formData.notes}
          onChange={handleChange}
          rows="4"
          placeholder="Instructions de livraison, commentaires..."
          className="w-full px-4 py-2.5 rounded-[1.25rem] border border-storm_gray/30 focus:outline-none focus:ring-2 focus:ring-lava focus:border-lava transition-all text-volcanic_stone placeholder-storm_gray/60"
        />
      </Card>
      
      {/* Bouton de validation */}
      <Button
        type="submit"
        variant="primary"
        className="w-full"
        disabled={loading}
      >
        {loading ? 'Validation en cours...' : 'Valider la commande'}
      </Button>
    </form>
  );
};

export default CheckoutForm;