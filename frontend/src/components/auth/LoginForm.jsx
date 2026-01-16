import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Input from '../common/Input';
import Button from '../common/Button';
import Card from '../common/Card';
import { useAuth } from '../../hooks/useAuth';

const LoginForm = () => {
  const [formData, setFormData] = useState({
    email: '',
    password: ''
  });
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  
  const { login } = useAuth();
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
    setLoading(true);
    
    try {
      await login(formData.email, formData.password);
      navigate('/');
    } catch (err) {
      setError(err.response?.data?.message || 'Erreur de connexion. Vérifiez vos identifiants.');
    } finally {
      setLoading(false);
    }
  };
  
  return (
    <div className="rounded-[1.25rem] min-h-screen flex items-center justify-center bg-[#F6F6F6] py-12 px-4  sm:px-6 lg:px-8">
    <Card className="max-w-md w-full rounded-[1.25rem]" padding="lg">
      <div className="text-center mb-8">
          <h2 className="text-3xl font-bold text-volcanic_stone">
            Connexion
          </h2>
          <p className="mt-2 text-storm_gray">
            Connectez-vous à votre compte MPM Grossiste
          </p>
        </div>
        
        <form onSubmit={handleSubmit} className="space-y-6">
          {error && (
            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-[1.25rem]">
              {error}
            </div>
          )}
          
          <Input
            label="Email"
            type="email"
            name="email"
            placeholder="jeandupont@email.com"
            value={formData.email}
            onChange={handleChange}
            required
            
          />
          
          <Input
            label="Mot de passe"
            type="password"
            name="password"
            placeholder="••••••••"
            value={formData.password}
            onChange={handleChange}
            required
          />
          
          <div className="flex items-center justify-between">
            <div className="flex items-center">
              <input
                id="remember-me"
                name="remember-me"
                type="checkbox"
                className="h-4 w-4 text-lava focus:ring-lava border-storm_gray/30 rounded"
              />
              <label htmlFor="remember-me" className="ml-2 block text-sm text-storm_gray">
                Se souvenir de moi
              </label>
            </div>
            
            <Link to="/forgot-password" className="text-sm text-lava hover:opacity-90">
              Mot de passe oublié ?
            </Link>
          </div>
          
          <Button
            type="submit"
            variant="primary"
            className="w-full"
            disabled={loading}
          >
            {loading ? 'Connexion...' : 'Se connecter'}
          </Button>
          
          <div className="text-center">
            <p className="text-storm_gray">
              Pas encore de compte ?{' '}
              <Link to="/register" className="text-lava hover:opacity-90 font-medium">
                S'inscrire
              </Link>
            </p>
          </div>
        </form>
      </Card>
    </div>
  );
};

export default LoginForm;