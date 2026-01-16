import React from 'react';
import { Link, useLocation } from 'react-router-dom';

const Navbar = ({ className = "" }) => {
  const location = useLocation();
  
  const navItems = [
    { name: 'Alimentaire', path: '/products?category=alimentaire' },
    { name: 'Hygiène', path: '/products?category=hygiene' },
    { name: 'Papeterie', path: '/products?category=papeterie' },
    { name: 'Boissons', path: '/products?category=boissons' },
  ];
  
  const isActive = (path) => {
    return location.pathname === path || location.search.includes(path.split('?')[1]);
  };
  
  return (
    <nav className={`flex items-center space-x-8 ${className}`}>
      {navItems.map((item) => (
        <Link
          key={item.path}
          to={item.path}
          className={`
            text-base font-medium transition-colors relative
            ${isActive(item.path) 
              ? 'text-orange-500' 
              : 'text-gray-600 hover:text-orange-500'
            }
          `}
        >
          {item.name}
          {isActive(item.path) && (
            <span className="absolute -bottom-1 left-0 right-0 h-0.5 bg-orange-500" />
          )}
        </Link>
      ))}
    </nav>
  );
};

export default Navbar;