import React, { useState, useEffect } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { useAuth } from '../hooks/useAuth';
import Card from '../components/common/Card';
import Input from '../components/common/Input';
import Button from '../components/common/Button';
import Loader from '../components/common/Loader';

const AccountPage = () => {
  const navigate = useNavigate();
  const { user, isAuthenticated, updateUser, loading: authLoading } = useAuth();
  
  const [activeTab, setActiveTab] = useState('profile');
  const [formData, setFormData] = useState({
    prenom: '',
    nom: '',
    email: '',
    telephone: '',
    nom_entreprise: '',
    siret: ''
  });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  
  useEffect(() => {
    if (!authLoading && !isAuthenticated) {
      navigate('/login?redirect=/account');
    }
    
    if (user) {
      setFormData({
        prenom: user.prenom || '',
        nom: user.nom || '',
        email: user.email || '',
        telephone: user.telephone || '',
        nom_entreprise: user.nom_entreprise || '',
        siret: user.siret || ''
      });
    }
  }, [isAuthenticated, user, authLoading, navigate]);
  
  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };
  
  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setSuccess('');
    setLoading(true);
    
    try {
      await updateUser(formData);
      setSuccess('Profil mis à jour avec succès !');
      
      setTimeout(() => {
        setSuccess('');
      }, 3000);
    } catch (err) {
      setError(err.response?.data?.message || 'Erreur lors de la mise à jour');
    } finally {
      setLoading(false);
    }
  };
  
  if (authLoading || !isAuthenticated) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <Loader size="lg" text="Chargement..." />
      </div>
    );
  }
  
  const tabs = [
    { id: 'profile', label: 'Mon profil', icon: '👤' },
    { id: 'orders', label: 'Mes commandes', icon: '📦' },
    { id: 'addresses', label: 'Mes adresses', icon: '📍' },
  ];
  
  return (
    <div className="min-h-screen bg-[#F6F6F6]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-[1.5rem] font-semibold text-volcanic_stone font-poppins mb-2">
            Mon compte
          </h1>
          <p className="text-storm_gray">
            Bienvenue {user?.prenom} {user?.nom}
          </p>
        </div>
        
        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          {/* Sidebar */}
          <div className="lg:col-span-1">
            <Card className="border border-[#E7E7E7]" shadow={false}>
              <div className="space-y-2">
                {tabs.map((tab) => (
                  <button
                    key={tab.id}
                    onClick={() => setActiveTab(tab.id)}
                    className={`w-full text-left px-4 py-3 rounded-[1.25rem] transition-colors ${
                      activeTab === tab.id
                        ? 'bg-lava/10 text-lava font-semibold'
                        : 'text-storm_gray hover:bg-[#F6F6F6]'
                    }`}
                  >
                    {tab.label}
                  </button>
                ))}
              </div>
            </Card>
          </div>
          
          {/* Contenu principal */}
          <div className="lg:col-span-3">
            {/* Onglet Profil */}
            {activeTab === 'profile' && (
              <Card padding="lg">
                <h2 className="text-[1.25rem] font-semibold text-volcanic_stone mb-6">
                  Informations personnelles
                </h2>
                
                {success && (
                  <div className="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    {success}
                  </div>
                )}
                
                {error && (
                  <div className="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    {error}
                  </div>
                )}
                
                <form onSubmit={handleSubmit} className="space-y-6">
                  {/* Type de compte */}
                  <div className="bg-gray-50 p-4 rounded-lg">
                    <p className="text-sm text-gray-600">Type de compte</p>
                    <p className="font-semibold text-gray-900 capitalize">
                      {user?.type_compte}
                    </p>
                  </div>
                  
                  {/* Informations personnelles */}
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <Input
                      label="Prénom"
                      name="prenom"
                      value={formData.prenom}
                      onChange={handleChange}
                      required
                    />
                    
                    <Input
                      label="Nom"
                      name="nom"
                      value={formData.nom}
                      onChange={handleChange}
                      required
                    />
                  </div>
                  
                  <Input
                    label="Email"
                    type="email"
                    name="email"
                    value={formData.email}
                    onChange={handleChange}
                    required
                  />
                  
                  <Input
                    label="Téléphone"
                    type="tel"
                    name="telephone"
                    value={formData.telephone}
                    onChange={handleChange}
                  />
                  
                  {/* Informations professionnelles */}
                  {user?.type_compte === 'professionnel' && (
                    <div className="border-t border-gray-200 pt-6 space-y-4">
                      <h3 className="text-lg font-semibold text-gray-900">
                        Informations professionnelles
                      </h3>
                      
                      <Input
                        label="Nom de l'entreprise"
                        name="nom_entreprise"
                        value={formData.nom_entreprise}
                        onChange={handleChange}
                      />
                      
                      <Input
                        label="SIRET"
                        name="siret"
                        value={formData.siret}
                        onChange={handleChange}
                      />
                    </div>
                  )}
                  
                  <Button
                    type="submit"
                    variant="primary"
                    disabled={loading}
                  >
                    {loading ? 'Enregistrement...' : 'Enregistrer les modifications'}
                  </Button>
                </form>
              </Card>
            )}
            
            {/* Onglet Commandes */}
            {activeTab === 'orders' && (
              <Card className="border border-[#E7E7E7]" shadow={false}>
                <div className="flex items-center justify-between mb-6">
                  <h2 className="text-[1.25rem] font-semibold text-volcanic_stone">
                    Mes commandes
                  </h2>
                  <Link to="/orders">
                    <Button variant="outline" size="sm">
                      Voir toutes mes commandes
                    </Button>
                  </Link>
                </div>
                <p className="text-storm_gray">
                  Retrouvez l'historique de toutes vos commandes dans la section dédiée.
                </p>
              </Card>
            )}
            
            {/* Onglet Adresses */}
            {activeTab === 'addresses' && (
              <Card className="border border-[#E7E7E7]" shadow={false}>
                <h2 className="text-[1.25rem] font-semibold text-volcanic_stone mb-6">
                  Mes adresses
                </h2>
                
                {user?.adresses && user.adresses.length > 0 ? (
                  <div className="space-y-4">
                    {user.adresses.map((adresse, index) => (
                      <div key={index} className="border border-[#E7E7E7] rounded-[1.25rem] p-4">
                        <div className="flex items-start justify-between">
                          <div>
                            <p className="font-semibold text-volcanic_stone mb-2">
                              Adresse de {adresse.type_adresse}
                              {adresse.est_principale && (
                                <span className="ml-2 text-xs bg-lava/10 text-lava px-2 py-1 rounded-[1.25rem]">
                                  Principale
                                </span>
                              )}
                            </p>
                            <p className="text-storm_gray">{adresse.adresse}</p>
                            <p className="text-storm_gray">
                              {adresse.code_postal} {adresse.ville}
                            </p>
                            <p className="text-storm_gray">{adresse.pays}</p>
                          </div>
                          <button className="text-lava hover:opacity-90 text-sm">
                            Modifier
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <p className="text-storm_gray">
                    Aucune adresse enregistrée
                  </p>
                )}
                
                <Button variant="outline" className="mt-6">
                  + Ajouter une adresse
                </Button>
              </Card>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default AccountPage;