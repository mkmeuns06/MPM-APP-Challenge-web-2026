import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Input from '../common/Input';
import Button from '../common/Button';
import Card from '../common/Card';
import authService from '../../services/authService';

const RegisterForm = () => {
  const [formData, setFormData] = useState({
    email: '',
    password: '',
    confirmPassword: '',
    prenom: '',
    nom: '',
    telephone: '',
    type_compte: 'particulier',
    nom_entreprise: '',
    siret: ''
  });
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  
  const navigate = useNavigate();
  
  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };
  
  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    
    // Validation
    if (formData.password !== formData.confirmPassword) {
      setError('Les mots de passe ne correspondent pas');
      return;
    }
    
    if (formData.password.length < 8) {
      setError('Le mot de passe doit contenir au moins 8 caractères');
      return;
    }
    
    setLoading(true);
    
    try {
      await authService.register({
        email: formData.email,
        password: formData.password,
        prenom: formData.prenom,
        nom: formData.nom,
        telephone: formData.telephone,
        type_compte: formData.type_compte,
        nom_entreprise: formData.nom_entreprise || null,
        siret: formData.siret || null
      });
      
      navigate('/login', { state: { message: 'Inscription réussie ! Vous pouvez maintenant vous connecter.' } });
    } catch (err) {
      setError(err.response?.data?.message || 'Erreur lors de l\'inscription');
    } finally {
      setLoading(false);
    }
  };
  
  const isPro = formData.type_compte === 'professionnel';
  
  return (
    <div className="min-h-screen flex items-center justify-center bg-[#F6F6F6] py-12 px-4 sm:px-6 lg:px-8">
      <Card className="max-w-2xl w-full rounded-[1.25rem] " padding="lg">
        <div className="text-center mb-8">
          <h2 className="text-3xl font-bold text-volcanic_stone">
            Créer un compte
          </h2>
          <p className="mt-2 text-storm_gray">
            Rejoignez MPM Grossiste
          </p>
        </div>
        
        <form onSubmit={handleSubmit} className="space-y-6">
          {error && (
            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-[1.25rem]">
              {error}
            </div>
          )}
          
          {/* Type de compte */}
          <div>
            <label className="block text-sm font-medium text-storm_gray mb-2">
              Type de compte <span className="text-lava">*</span>
            </label>
            <div className="grid grid-cols-3 gap-3">
              {['particulier', 'professionnel', 'association'].map((type) => (
                <button
                  key={type}
                  type="button"
                  onClick={() => setFormData({ ...formData, type_compte: type })}
                  className={`py-3 px-4 rounded-[1.25rem] border-2 transition-all ${
                    formData.type_compte === type
                      ? 'border-lava bg-lava/10 text-lava font-semibold'
                      : 'border-storm_gray/30 hover:border-storm_gray/50'
                  }`}
                >
                  {type.charAt(0).toUpperCase() + type.slice(1)}
                </button>
              ))}
            </div>
          </div>
          
          {/* Informations personnelles */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Input
              label="Prénom"
              name="prenom"
              value={formData.prenom}
              onChange={handleChange}
              required
              placeholder="Jean"
            />
            
            <Input
              label="Nom"
              name="nom"
              value={formData.nom}
              onChange={handleChange}
              required
              placeholder="Dupont"
            />
          </div>
          
          <Input
            label="Email"
            type="email"
            name="email"
            value={formData.email}
            onChange={handleChange}
            required
            placeholder="Jeandupont@email.com"
          />
          
          <Input
            label="Téléphone"
            type="tel"
            name="telephone"
            value={formData.telephone}
            onChange={handleChange}
            required
            placeholder="06 XX XX XX XX"
          />
          
          {/* Informations professionnelles */}
          {isPro && (
            <div className="border-t border-storm_gray/20 pt-6 space-y-4">
              <h3 className="text-lg font-semibold text-volcanic_stone">
                Informations professionnelles
              </h3>
              
              <Input
                label="Nom de l'entreprise"
                name="nom_entreprise"
                value={formData.nom_entreprise}
                onChange={handleChange}
                required={isPro}
                placeholder="78XXXXXX"
              />
              
              <Input
                label="SIRET"
                name="siret"
                value={formData.siret}
                onChange={handleChange}
                required={isPro}
                placeholder="FRXX 000 000 000"
                maxLength="14"
                
              />
            </div>
          )}
          
          {/* Mot de passe */}
          <div className="border-t border-storm_gray/20 pt-6 space-y-4 ">
            <Input
              label="Mot de passe"
              type="password"
              name="password"
              value={formData.password}
              onChange={handleChange}
              required
              placeholder="Tapez votre mot de passe"
            />
            
            <Input
              label="Confirmer le mot de passe"
              type="password"
              name="confirmPassword"
              value={formData.confirmPassword}
              onChange={handleChange}
              required
              placeholder="Retapez le mot de passe"

              
            />
          </div>
          
          <Button
            type="submit"
            variant="primary"
            className="w-full"
            disabled={loading}
          >
            {loading ? 'Inscription...' : 'S\'inscrire'}
          </Button>
          
          <div className="text-center">
            <p className="text-storm_gray">
              Déjà inscrit ?{' '}
              <Link to="/login" className="text-lava hover:opacity-90 font-medium">
                Se connecter
              </Link>
            </p>
          </div>
        </form>
      </Card>
    </div>
  );
};

export default RegisterForm;