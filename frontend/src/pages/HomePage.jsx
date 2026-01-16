import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useProducts } from '../hooks/useProducts';
import ProductList from '../components/products/ProductList';
import Search from '../components/common/Search';
import Button from '../components/common/Button';
import { useCart } from '../hooks/useCart';

const HomePage = () => {
  const navigate = useNavigate();
  const { products, loading } = useProducts({ limit: 6 });
  const { addToCart } = useCart();
  
  const [searchTerm, setSearchTerm] = useState('');
  
  const handleSearch = (term) => {
    setSearchTerm(term);
    navigate(`/products?search=${encodeURIComponent(term)}`);
  };
  
  const handleAddToCart = async (product) => {
    try {
      await addToCart(product, 1);
      // Vous pouvez ajouter une notification ici
    } catch (error) {
      console.error('Erreur ajout panier:', error);
    }
  };
  
  // Suggestions de recherche rapide
  const quickSearches = [
    { label: 'Alimentaire', type: 'famous', path: '/products?search=alimentaire' },
    { label: 'Hygiène', type: 'famous', path: '/products?search=hygiene' },
    { label: 'Promotion du moment', type: 'recent', path: '/products?search=Promotion du moment' }
  ];
  
  return (
    <div className="min-h-screen bg-[#F6F6F6]">
      {/* Hero Section - Conforme à la maquette */}
      <section 
        className="relative h-[500px] bg-cover bg-center"
        style={{
          backgroundImage: "url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1200')",
          backgroundBlendMode: 'overlay',
          backgroundColor: 'rgba(0, 0, 0, 0.4)'
        }}
      >
        <div className="absolute inset-0 bg-black bg-opacity-40"></div>
        
        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col items-center justify-center text-center">
          <h1 className="text-[2rem] font-bold text-white mb-6 font-poppins">
            Qu'est ce qui vous inspire aujourd'hui ?
          </h1>
          
          {/* Barre de recherche */}
          <div className="w-full max-w-2xl">
            <Search 
              onSearch={handleSearch}
              placeholder="Rechercher..."
              className="w-full"
            />
          </div>
          
          {/* Quick Search Pills */}
          <div className="flex flex-wrap gap-3 mt-6 justify-center">
            {quickSearches.map((item, index) => (
              <Link key={index} to={item.path}>
                <button className="flex flex-row gap-[0.62rem] px-[0.62rem] py-[0.31rem] bg-[#ECECEC]/80 text-volcanic_stone text-[0.625rem] rounded-full hover:bg-opacity-30 transition-all border border-white border-opacity-30">
                    {item.type === 'famous' ? (
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_8_263)">
                                <path d="M1.75 5.83333C1.75 6.36956 1.85562 6.90054 2.06083 7.39596C2.26603 7.89137 2.56681 8.34151 2.94598 8.72069C3.32515 9.09986 3.7753 9.40063 4.27071 9.60584C4.76612 9.81105 5.2971 9.91667 5.83333 9.91667C6.36956 9.91667 6.90054 9.81105 7.39596 9.60584C7.89137 9.40063 8.34151 9.09986 8.72069 8.72069C9.09986 8.34151 9.40063 7.89137 9.60584 7.39596C9.81105 6.90054 9.91667 6.36956 9.91667 5.83333C9.91667 5.2971 9.81105 4.76612 9.60584 4.27071C9.40063 3.7753 9.09986 3.32515 8.72069 2.94598C8.34151 2.56681 7.89137 2.26603 7.39596 2.06083C6.90054 1.85562 6.36956 1.75 5.83333 1.75C5.2971 1.75 4.76612 1.85562 4.27071 2.06083C3.7753 2.26603 3.32515 2.56681 2.94598 2.94598C2.56681 3.32515 2.26603 3.7753 2.06083 4.27071C1.85562 4.76612 1.75 5.2971 1.75 5.83333Z" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.25 12.25L8.75 8.75" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_8_263">
                                    <rect width="14" height="14" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    ) : (
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_8_287)">
                                <path d="M5.25 2.65418C6.40259 2.19005 7.69234 2.2028 8.83553 2.68961C9.97872 3.17642 10.8817 4.09743 11.3458 5.25001C11.81 6.4026 11.7972 7.69236 11.3104 8.83555C10.8236 9.97874 9.90259 10.8817 8.75 11.3458M8.75 8.75001V11.6667H11.6667" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.28418 4.17667V4.1825" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.36835 6.41666V6.42249" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.70081 8.80832V8.81415" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.1767 10.7158V10.7217" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.41669 11.6317V11.6375" stroke="#3B3B3B" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_8_287">
                                    <rect width="14" height="14" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    )}

                    {item.label}
                </button>
              </Link>
            ))}
          </div>
        </div>
      </section>
      
      {/* Section Produits Populaires */}
      <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="flex items-center justify-between mb-8">
          <h2 className="text-[1.50rem] font-semibold text-volcanic_stone font-poppins">
            Produits populaires
          </h2>
          <Link to="/products" className={"text-lava underline text-[0.75rem] font-normal font-inter"}>
                Voir tous nos produits
          </Link>
        </div>
        
        <ProductList
          products={products} 
          loading={loading}
          onAddToCart={handleAddToCart}
        />
      </section>
      
      {/* Section CTA */}
      <section className="bg-lava py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-[1.75rem] font-poppins font-semibold text-white mb-4">
            Prêt à commander ?
          </h2>
          <p className="text-orange-100 mb-8 text-[0.875rem] font-normal font-inter">
            Créez votre compte professionnel et profitez de nos meilleurs tarifs
          </p>
          <Link to="/register">
            <Button variant="white" size="md">
              S'inscrire gratuitement
            </Button>
          </Link>
        </div>
      </section>
    </div>
  );
};

export default HomePage;