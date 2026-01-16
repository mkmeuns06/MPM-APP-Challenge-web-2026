/**
 * Utilitaires de validation
 * Fonctions pour valider les entrées utilisateur
 */

/**
 * Valide une adresse email
 * @param {string} email - Email à valider
 * @returns {boolean} True si valide
 * 
 * @example
 * isValidEmail('test@example.com') // true
 * isValidEmail('invalid-email') // false
 */
export const isValidEmail = (email) => {
  if (!email) return false;
  
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
};

/**
 * Valide un mot de passe
 * @param {string} password - Mot de passe à valider
 * @param {Object} options - Options de validation
 * @returns {Object} { isValid, errors }
 * 
 * @example
 * validatePassword('Test123!') 
 * // { isValid: true, errors: [] }
 */
export const validatePassword = (password, options = {}) => {
  const {
    minLength = 8,
    requireUppercase = true,
    requireLowercase = true,
    requireNumber = true,
    requireSpecial = false,
  } = options;
  
  const errors = [];
  
  if (!password) {
    return { isValid: false, errors: ['Le mot de passe est requis'] };
  }
  
  if (password.length < minLength) {
    errors.push(`Le mot de passe doit contenir au moins ${minLength} caractères`);
  }
  
  if (requireUppercase && !/[A-Z]/.test(password)) {
    errors.push('Le mot de passe doit contenir au moins une majuscule');
  }
  
  if (requireLowercase && !/[a-z]/.test(password)) {
    errors.push('Le mot de passe doit contenir au moins une minuscule');
  }
  
  if (requireNumber && !/\d/.test(password)) {
    errors.push('Le mot de passe doit contenir au moins un chiffre');
  }
  
  if (requireSpecial && !/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
    errors.push('Le mot de passe doit contenir au moins un caractère spécial');
  }
  
  return {
    isValid: errors.length === 0,
    errors,
  };
};

/**
 * Valide un numéro de téléphone français
 * @param {string} phone - Numéro de téléphone
 * @returns {boolean} True si valide
 * 
 * @example
 * isValidPhoneNumber('0612345678') // true
 * isValidPhoneNumber('06 12 34 56 78') // true
 */
export const isValidPhoneNumber = (phone) => {
  if (!phone) return false;
  
  // Retirer tous les caractères non numériques
  const cleaned = phone.replace(/\D/g, '');
  
  // Vérifier le format français (10 chiffres commençant par 0)
  return /^0[1-9]\d{8}$/.test(cleaned);
};

/**
 * Valide un code postal français
 * @param {string} postalCode - Code postal
 * @returns {boolean} True si valide
 * 
 * @example
 * isValidPostalCode('75001') // true
 * isValidPostalCode('ABC12') // false
 */
export const isValidPostalCode = (postalCode) => {
  if (!postalCode) return false;
  
  // Code postal français : 5 chiffres
  return /^\d{5}$/.test(postalCode);
};

/**
 * Valide un numéro SIRET
 * @param {string} siret - Numéro SIRET
 * @returns {boolean} True si valide
 * 
 * @example
 * isValidSIRET('12345678901234') // Vérifie format et clé Luhn
 */
export const isValidSIRET = (siret) => {
  if (!siret) return false;
  
  // Retirer les espaces
  const cleaned = siret.replace(/\s/g, '');
  
  // SIRET doit avoir 14 chiffres
  if (!/^\d{14}$/.test(cleaned)) return false;
  
  // Vérification avec l'algorithme de Luhn
  let sum = 0;
  for (let i = 0; i < 14; i++) {
    let digit = parseInt(cleaned[i]);
    
    if (i % 2 === 0) {
      digit *= 2;
      if (digit > 9) {
        digit -= 9;
      }
    }
    
    sum += digit;
  }
  
  return sum % 10 === 0;
};

/**
 * Valide une URL
 * @param {string} url - URL à valider
 * @returns {boolean} True si valide
 * 
 * @example
 * isValidURL('https://example.com') // true
 */
export const isValidURL = (url) => {
  if (!url) return false;
  
  try {
    new URL(url);
    return true;
  } catch {
    return false;
  }
};

/**
 * Valide une quantité
 * @param {number} quantity - Quantité à valider
 * @param {number} min - Minimum
 * @param {number} max - Maximum
 * @returns {Object} { isValid, error }
 */
export const validateQuantity = (quantity, min = 1, max = 10000) => {
  if (quantity === null || quantity === undefined) {
    return { isValid: false, error: 'La quantité est requise' };
  }
  
  const num = parseInt(quantity);
  
  if (isNaN(num)) {
    return { isValid: false, error: 'La quantité doit être un nombre' };
  }
  
  if (num < min) {
    return { isValid: false, error: `La quantité minimale est ${min}` };
  }
  
  if (num > max) {
    return { isValid: false, error: `La quantité maximale est ${max}` };
  }
  
  return { isValid: true, error: null };
};

/**
 * Valide une date
 * @param {string} date - Date à valider (YYYY-MM-DD)
 * @returns {boolean} True si valide
 */
export const isValidDate = (date) => {
  if (!date) return false;
  
  const dateObj = new Date(date);
  return !isNaN(dateObj.getTime());
};

/**
 * Valide si une date est dans le futur
 * @param {string|Date} date - Date à valider
 * @returns {boolean} True si future
 */
export const isFutureDate = (date) => {
  if (!date) return false;
  
  const dateObj = typeof date === 'string' ? new Date(date) : date;
  const now = new Date();
  
  return dateObj > now;
};

/**
 * Valide un champ requis
 * @param {any} value - Valeur à valider
 * @returns {boolean} True si non vide
 */
export const isRequired = (value) => {
  if (value === null || value === undefined) return false;
  if (typeof value === 'string') return value.trim().length > 0;
  if (Array.isArray(value)) return value.length > 0;
  return true;
};

/**
 * Valide une longueur de chaîne
 * @param {string} value - Valeur à valider
 * @param {number} min - Longueur minimale
 * @param {number} max - Longueur maximale
 * @returns {Object} { isValid, error }
 */
export const validateLength = (value, min, max) => {
  if (!value) {
    return { isValid: false, error: 'Ce champ est requis' };
  }
  
  const length = value.length;
  
  if (length < min) {
    return { 
      isValid: false, 
      error: `Minimum ${min} caractères requis` 
    };
  }
  
  if (max && length > max) {
    return { 
      isValid: false, 
      error: `Maximum ${max} caractères autorisés` 
    };
  }
  
  return { isValid: true, error: null };
};

/**
 * Valide un prix
 * @param {number} price - Prix à valider
 * @returns {Object} { isValid, error }
 */
export const validatePrice = (price) => {
  if (price === null || price === undefined) {
    return { isValid: false, error: 'Le prix est requis' };
  }
  
  const num = parseFloat(price);
  
  if (isNaN(num)) {
    return { isValid: false, error: 'Le prix doit être un nombre' };
  }
  
  if (num < 0) {
    return { isValid: false, error: 'Le prix doit être positif' };
  }
  
  if (num > 1000000) {
    return { isValid: false, error: 'Le prix est trop élevé' };
  }
  
  return { isValid: true, error: null };
};

/**
 * Valide un formulaire complet
 * @param {Object} data - Données du formulaire
 * @param {Object} rules - Règles de validation
 * @returns {Object} { isValid, errors }
 * 
 * @example
 * const rules = {
 *   email: { required: true, email: true },
 *   password: { required: true, minLength: 8 }
 * };
 * validateForm(formData, rules)
 */
export const validateForm = (data, rules) => {
  const errors = {};
  let isValid = true;
  
  Object.keys(rules).forEach((field) => {
    const value = data[field];
    const fieldRules = rules[field];
    
    // Required
    if (fieldRules.required && !isRequired(value)) {
      errors[field] = 'Ce champ est requis';
      isValid = false;
      return;
    }
    
    // Email
    if (fieldRules.email && value && !isValidEmail(value)) {
      errors[field] = 'Email invalide';
      isValid = false;
      return;
    }
    
    // Phone
    if (fieldRules.phone && value && !isValidPhoneNumber(value)) {
      errors[field] = 'Numéro de téléphone invalide';
      isValid = false;
      return;
    }
    
    // Min length
    if (fieldRules.minLength && value) {
      const result = validateLength(value, fieldRules.minLength);
      if (!result.isValid) {
        errors[field] = result.error;
        isValid = false;
        return;
      }
    }
    
    // Max length
    if (fieldRules.maxLength && value) {
      const result = validateLength(value, 0, fieldRules.maxLength);
      if (!result.isValid) {
        errors[field] = result.error;
        isValid = false;
        return;
      }
    }
    
    // Custom validator
    if (fieldRules.custom && typeof fieldRules.custom === 'function') {
      const result = fieldRules.custom(value);
      if (!result.isValid) {
        errors[field] = result.error;
        isValid = false;
        return;
      }
    }
  });
  
  return { isValid, errors };
};

/**
 * Vérifie si deux mots de passe correspondent
 * @param {string} password - Mot de passe
 * @param {string} confirmPassword - Confirmation
 * @returns {boolean} True si identiques
 */
export const passwordsMatch = (password, confirmPassword) => {
  return password === confirmPassword;
};

/**
 * Sanitize une chaîne (retirer les caractères dangereux)
 * @param {string} str - Chaîne à nettoyer
 * @returns {string} Chaîne nettoyée
 */
export const sanitizeString = (str) => {
  if (!str) return '';
  
  return str
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#x27;')
    .replace(/\//g, '&#x2F;');
};

export default {
  isValidEmail,
  validatePassword,
  isValidPhoneNumber,
  isValidPostalCode,
  isValidSIRET,
  isValidURL,
  validateQuantity,
  isValidDate,
  isFutureDate,
  isRequired,
  validateLength,
  validatePrice,
  validateForm,
  passwordsMatch,
  sanitizeString,
};