/**
 * Utilitaires de formatage
 * Fonctions pour formater les prix, dates, nombres, etc.
 */

/**
 * Formate un prix en euros
 * @param {number} price - Prix à formater
 * @param {boolean} showCurrency - Afficher le symbole €
 * @returns {string} Prix formaté
 * 
 * @example
 * formatPrice(1234.56) // "1 234,56€"
 * formatPrice(1234.56, false) // "1 234,56"
 */
export const formatPrice = (price, showCurrency = true) => {
  if (price === null || price === undefined || isNaN(price)) {
    return showCurrency ? '0,00€' : '0,00';
  }
  
  const formatted = new Intl.NumberFormat('fr-FR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(price);
  
  return showCurrency ? `${formatted}€` : formatted;
};

/**
 * Formate une date
 * @param {string|Date} date - Date à formater
 * @param {string} format - Format ('short', 'medium', 'long', 'full')
 * @returns {string} Date formatée
 * 
 * @example
 * formatDate('2025-01-14') // "14/01/2025"
 * formatDate('2025-01-14', 'long') // "14 janvier 2025"
 */
export const formatDate = (date, format = 'short') => {
  if (!date) return '';
  
  const dateObj = typeof date === 'string' ? new Date(date) : date;
  
  if (isNaN(dateObj.getTime())) return '';
  
  const options = {
    short: { year: 'numeric', month: '2-digit', day: '2-digit' },
    medium: { year: 'numeric', month: 'short', day: 'numeric' },
    long: { year: 'numeric', month: 'long', day: 'numeric' },
    full: { 
      weekday: 'long', 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric' 
    },
  };
  
  return new Intl.DateTimeFormat('fr-FR', options[format] || options.short).format(dateObj);
};

/**
 * Formate une date avec heure
 * @param {string|Date} date - Date à formater
 * @returns {string} Date et heure formatées
 * 
 * @example
 * formatDateTime('2025-01-14T10:30:00') // "14/01/2025 à 10:30"
 */
export const formatDateTime = (date) => {
  if (!date) return '';
  
  const dateObj = typeof date === 'string' ? new Date(date) : date;
  
  if (isNaN(dateObj.getTime())) return '';
  
  return new Intl.DateTimeFormat('fr-FR', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  }).format(dateObj);
};

/**
 * Formate une date relative (il y a X jours)
 * @param {string|Date} date - Date à formater
 * @returns {string} Date relative
 * 
 * @example
 * formatRelativeDate('2025-01-13') // "Il y a 1 jour"
 */
export const formatRelativeDate = (date) => {
  if (!date) return '';
  
  const dateObj = typeof date === 'string' ? new Date(date) : date;
  const now = new Date();
  const diffInMs = now - dateObj;
  const diffInDays = Math.floor(diffInMs / (1000 * 60 * 60 * 24));
  
  if (diffInDays === 0) return "Aujourd'hui";
  if (diffInDays === 1) return 'Hier';
  if (diffInDays < 7) return `Il y a ${diffInDays} jours`;
  if (diffInDays < 30) {
    const weeks = Math.floor(diffInDays / 7);
    return `Il y a ${weeks} semaine${weeks > 1 ? 's' : ''}`;
  }
  if (diffInDays < 365) {
    const months = Math.floor(diffInDays / 30);
    return `Il y a ${months} mois`;
  }
  
  const years = Math.floor(diffInDays / 365);
  return `Il y a ${years} an${years > 1 ? 's' : ''}`;
};

/**
 * Formate un nombre avec séparateur de milliers
 * @param {number} number - Nombre à formater
 * @returns {string} Nombre formaté
 * 
 * @example
 * formatNumber(1234567) // "1 234 567"
 */
export const formatNumber = (number) => {
  if (number === null || number === undefined || isNaN(number)) {
    return '0';
  }
  
  return new Intl.NumberFormat('fr-FR').format(number);
};

/**
 * Formate un pourcentage
 * @param {number} value - Valeur à formater (0-100)
 * @param {number} decimals - Nombre de décimales
 * @returns {string} Pourcentage formaté
 * 
 * @example
 * formatPercentage(15.5) // "15,5%"
 * formatPercentage(15.555, 2) // "15,56%"
 */
export const formatPercentage = (value, decimals = 0) => {
  if (value === null || value === undefined || isNaN(value)) {
    return '0%';
  }
  
  return `${value.toFixed(decimals).replace('.', ',')}%`;
};

/**
 * Formate un numéro de téléphone français
 * @param {string} phone - Numéro de téléphone
 * @returns {string} Téléphone formaté
 * 
 * @example
 * formatPhoneNumber('0612345678') // "06 12 34 56 78"
 */
export const formatPhoneNumber = (phone) => {
  if (!phone) return '';
  
  // Retirer tous les caractères non numériques
  const cleaned = phone.replace(/\D/g, '');
  
  // Formater en groupes de 2
  const match = cleaned.match(/^(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})$/);
  
  if (match) {
    return `${match[1]} ${match[2]} ${match[3]} ${match[4]} ${match[5]}`;
  }
  
  return phone;
};

/**
 * Formate un poids
 * @param {number} weight - Poids en grammes
 * @returns {string} Poids formaté
 * 
 * @example
 * formatWeight(500) // "500g"
 * formatWeight(1500) // "1,5kg"
 */
export const formatWeight = (weight) => {
  if (!weight || weight === 0) return '0g';
  
  if (weight >= 1000) {
    return `${(weight / 1000).toFixed(1).replace('.', ',')}kg`;
  }
  
  return `${weight}g`;
};

/**
 * Tronque un texte avec ellipsis
 * @param {string} text - Texte à tronquer
 * @param {number} maxLength - Longueur maximale
 * @returns {string} Texte tronqué
 * 
 * @example
 * truncateText('Lorem ipsum dolor sit amet', 15) // "Lorem ipsum..."
 */
export const truncateText = (text, maxLength = 50) => {
  if (!text) return '';
  if (text.length <= maxLength) return text;
  
  return `${text.substring(0, maxLength)}...`;
};

/**
 * Formate un statut de commande
 * @param {string} status - Statut brut
 * @returns {string} Statut formaté
 * 
 * @example
 * formatOrderStatus('en_attente') // "En attente"
 */
export const formatOrderStatus = (status) => {
  const statusLabels = {
    'en_attente': 'En attente',
    'confirmee': 'Confirmée',
    'en_preparation': 'En préparation',
    'expediee': 'Expédiée',
    'livree': 'Livrée',
    'annulee': 'Annulée',
  };
  
  return statusLabels[status] || status;
};

/**
 * Formate une adresse complète
 * @param {Object} address - Objet adresse
 * @returns {string} Adresse formatée
 * 
 * @example
 * formatAddress({ adresse: '123 Rue Example', code_postal: '75001', ville: 'Paris' })
 * // "123 Rue Example, 75001 Paris"
 */
export const formatAddress = (address) => {
  if (!address) return '';
  
  const parts = [
    address.adresse,
    `${address.code_postal} ${address.ville}`,
    address.pays !== 'France' ? address.pays : null,
  ].filter(Boolean);
  
  return parts.join(', ');
};

/**
 * Formate une taille de fichier
 * @param {number} bytes - Taille en bytes
 * @returns {string} Taille formatée
 * 
 * @example
 * formatFileSize(1024) // "1 Ko"
 * formatFileSize(1048576) // "1 Mo"
 */
export const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 octet';
  
  const k = 1024;
  const sizes = ['octets', 'Ko', 'Mo', 'Go', 'To'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  
  return `${parseFloat((bytes / Math.pow(k, i)).toFixed(2))} ${sizes[i]}`;
};

/**
 * Capitalise la première lettre
 * @param {string} str - Chaîne à capitaliser
 * @returns {string} Chaîne capitalisée
 * 
 * @example
 * capitalize('hello world') // "Hello world"
 */
export const capitalize = (str) => {
  if (!str) return '';
  return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
};

/**
 * Pluralise un mot selon le nombre
 * @param {number} count - Nombre
 * @param {string} singular - Forme singulier
 * @param {string} plural - Forme pluriel (optionnel)
 * @returns {string} Mot au bon nombre
 * 
 * @example
 * pluralize(1, 'produit') // "1 produit"
 * pluralize(5, 'produit') // "5 produits"
 * pluralize(3, 'cheval', 'chevaux') // "3 chevaux"
 */
export const pluralize = (count, singular, plural = null) => {
  const word = count <= 1 ? singular : (plural || `${singular}s`);
  return `${count} ${word}`;
};

export default {
  formatPrice,
  formatDate,
  formatDateTime,
  formatRelativeDate,
  formatNumber,
  formatPercentage,
  formatPhoneNumber,
  formatWeight,
  truncateText,
  formatOrderStatus,
  formatAddress,
  formatFileSize,
  capitalize,
  pluralize,
};