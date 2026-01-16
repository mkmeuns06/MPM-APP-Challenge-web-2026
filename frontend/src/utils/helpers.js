/**
 * Fonctions helper diverses
 * Utilitaires pour diverses opérations courantes
 */

/**
 * Debounce une fonction
 * @param {Function} func - Fonction à debouncer
 * @param {number} delay - Délai en ms
 * @returns {Function} Fonction debouncée
 * 
 * @example
 * const search = debounce((term) => console.log(term), 500);
 * search('hello'); // S'exécute après 500ms
 */
export const debounce = (func, delay = 300) => {
  let timeoutId;
  
  return function (...args) {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => func.apply(this, args), delay);
  };
};

/**
 * Throttle une fonction
 * @param {Function} func - Fonction à throttler
 * @param {number} limit - Limite en ms
 * @returns {Function} Fonction throttlée
 */
export const throttle = (func, limit = 300) => {
  let inThrottle;
  
  return function (...args) {
    if (!inThrottle) {
      func.apply(this, args);
      inThrottle = true;
      setTimeout(() => (inThrottle = false), limit);
    }
  };
};

/**
 * Copie du texte dans le presse-papiers
 * @param {string} text - Texte à copier
 * @returns {Promise<boolean>} True si succès
 */
export const copyToClipboard = async (text) => {
  try {
    await navigator.clipboard.writeText(text);
    return true;
  } catch (error) {
    console.error('Erreur copie presse-papiers:', error);
    return false;
  }
};

/**
 * Scroll vers un élément
 * @param {string} elementId - ID de l'élément
 * @param {Object} options - Options de scroll
 */
export const scrollToElement = (elementId, options = {}) => {
  const element = document.getElementById(elementId);
  
  if (element) {
    element.scrollIntoView({
      behavior: 'smooth',
      block: 'start',
      ...options,
    });
  }
};

/**
 * Scroll vers le haut de la page
 * @param {boolean} smooth - Scroll fluide
 */
export const scrollToTop = (smooth = true) => {
  window.scrollTo({
    top: 0,
    behavior: smooth ? 'smooth' : 'auto',
  });
};

/**
 * Génère un ID unique
 * @returns {string} ID unique
 */
export const generateId = () => {
  return `${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
};

/**
 * Attend un certain délai
 * @param {number} ms - Délai en millisecondes
 * @returns {Promise} Promise qui se résout après le délai
 * 
 * @example
 * await sleep(1000); // Attend 1 seconde
 */
export const sleep = (ms) => {
  return new Promise((resolve) => setTimeout(resolve, ms));
};

/**
 * Récupère un paramètre de l'URL
 * @param {string} param - Nom du paramètre
 * @returns {string|null} Valeur du paramètre
 */
export const getUrlParameter = (param) => {
  const urlParams = new URLSearchParams(window.location.search);
  return urlParams.get(param);
};

/**
 * Met à jour un paramètre de l'URL sans recharger
 * @param {string} key - Clé du paramètre
 * @param {string} value - Valeur du paramètre
 */
export const updateUrlParameter = (key, value) => {
  const url = new URL(window.location);
  url.searchParams.set(key, value);
  window.history.pushState({}, '', url);
};

/**
 * Supprime un paramètre de l'URL
 * @param {string} key - Clé du paramètre
 */
export const removeUrlParameter = (key) => {
  const url = new URL(window.location);
  url.searchParams.delete(key);
  window.history.pushState({}, '', url);
};

/**
 * Vérifie si on est sur mobile
 * @returns {boolean} True si mobile
 */
export const isMobile = () => {
  return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
    navigator.userAgent
  );
};

/**
 * Vérifie si on est sur iOS
 * @returns {boolean} True si iOS
 */
export const isIOS = () => {
  return /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
};

/**
 * Récupère la largeur de l'écran
 * @returns {number} Largeur en pixels
 */
export const getScreenWidth = () => {
  return window.innerWidth || document.documentElement.clientWidth;
};

/**
 * Calcule le prix avec réduction
 * @param {number} price - Prix original
 * @param {number} discount - Réduction en pourcentage
 * @returns {number} Prix après réduction
 */
export const calculateDiscountedPrice = (price, discount) => {
  return price * (1 - discount / 100);
};

/**
 * Calcule le pourcentage de réduction
 * @param {number} originalPrice - Prix original
 * @param {number} discountedPrice - Prix réduit
 * @returns {number} Pourcentage de réduction
 */
export const calculateDiscountPercentage = (originalPrice, discountedPrice) => {
  return ((originalPrice - discountedPrice) / originalPrice) * 100;
};

/**
 * Groupe un tableau par une propriété
 * @param {Array} array - Tableau à grouper
 * @param {string} key - Propriété de groupement
 * @returns {Object} Objet groupé
 * 
 * @example
 * groupBy([{category: 'A', name: 'X'}, {category: 'A', name: 'Y'}], 'category')
 * // { A: [{category: 'A', name: 'X'}, {category: 'A', name: 'Y'}] }
 */
export const groupBy = (array, key) => {
  return array.reduce((result, item) => {
    const group = item[key];
    if (!result[group]) {
      result[group] = [];
    }
    result[group].push(item);
    return result;
  }, {});
};

/**
 * Retire les doublons d'un tableau
 * @param {Array} array - Tableau avec doublons
 * @param {string} key - Propriété pour identifier les doublons
 * @returns {Array} Tableau sans doublons
 */
export const removeDuplicates = (array, key = null) => {
  if (!key) {
    return [...new Set(array)];
  }
  
  const seen = new Set();
  return array.filter((item) => {
    const value = item[key];
    if (seen.has(value)) {
      return false;
    }
    seen.add(value);
    return true;
  });
};

/**
 * Trie un tableau par une propriété
 * @param {Array} array - Tableau à trier
 * @param {string} key - Propriété de tri
 * @param {string} order - 'asc' ou 'desc'
 * @returns {Array} Tableau trié
 */
export const sortBy = (array, key, order = 'asc') => {
  return [...array].sort((a, b) => {
    const aVal = a[key];
    const bVal = b[key];
    
    if (aVal < bVal) return order === 'asc' ? -1 : 1;
    if (aVal > bVal) return order === 'asc' ? 1 : -1;
    return 0;
  });
};

/**
 * Vérifie si un objet est vide
 * @param {Object} obj - Objet à vérifier
 * @returns {boolean} True si vide
 */
export const isEmpty = (obj) => {
  if (obj === null || obj === undefined) return true;
  if (typeof obj === 'string') return obj.trim().length === 0;
  if (Array.isArray(obj)) return obj.length === 0;
  if (typeof obj === 'object') return Object.keys(obj).length === 0;
  return false;
};

/**
 * Clone profond d'un objet
 * @param {Object} obj - Objet à cloner
 * @returns {Object} Clone de l'objet
 */
export const deepClone = (obj) => {
  return JSON.parse(JSON.stringify(obj));
};

/**
 * Fusionne deux objets profondément
 * @param {Object} target - Objet cible
 * @param {Object} source - Objet source
 * @returns {Object} Objet fusionné
 */
export const deepMerge = (target, source) => {
  const output = { ...target };
  
  if (isObject(target) && isObject(source)) {
    Object.keys(source).forEach((key) => {
      if (isObject(source[key])) {
        if (!(key in target)) {
          output[key] = source[key];
        } else {
          output[key] = deepMerge(target[key], source[key]);
        }
      } else {
        output[key] = source[key];
      }
    });
  }
  
  return output;
};

/**
 * Vérifie si une valeur est un objet
 * @param {any} item - Valeur à vérifier
 * @returns {boolean} True si objet
 */
const isObject = (item) => {
  return item && typeof item === 'object' && !Array.isArray(item);
};

/**
 * Formate un nom de fichier
 * @param {string} filename - Nom du fichier
 * @returns {string} Nom formaté
 */
export const formatFilename = (filename) => {
  return filename
    .toLowerCase()
    .replace(/\s+/g, '-')
    .replace(/[^a-z0-9-_.]/g, '');
};

/**
 * Récupère l'extension d'un fichier
 * @param {string} filename - Nom du fichier
 * @returns {string} Extension
 */
export const getFileExtension = (filename) => {
  return filename.slice(((filename.lastIndexOf('.') - 1) >>> 0) + 2);
};

/**
 * Convertit une image en base64
 * @param {File} file - Fichier image
 * @returns {Promise<string>} Image en base64
 */
export const fileToBase64 = (file) => {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = () => resolve(reader.result);
    reader.onerror = (error) => reject(error);
  });
};

/**
 * Télécharge un fichier
 * @param {string} url - URL du fichier
 * @param {string} filename - Nom du fichier
 */
export const downloadFile = (url, filename) => {
  const link = document.createElement('a');
  link.href = url;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

/**
 * Génère une couleur aléatoire
 * @returns {string} Couleur hex
 */
export const randomColor = () => {
  return `#${Math.floor(Math.random() * 16777215).toString(16)}`;
};

/**
 * Convertit un nombre en lettres (français)
 * @param {number} num - Nombre à convertir
 * @returns {string} Nombre en lettres
 */
export const numberToWords = (num) => {
  const units = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
  const teens = ['dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
  const tens = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'];
  
  if (num === 0) return 'zéro';
  if (num < 10) return units[num];
  if (num < 20) return teens[num - 10];
  if (num < 100) {
    const ten = Math.floor(num / 10);
    const unit = num % 10;
    return unit ? `${tens[ten]}-${units[unit]}` : tens[ten];
  }
  
  return num.toString(); // Pour les nombres > 99, retourner le nombre
};

export default {
  debounce,
  throttle,
  copyToClipboard,
  scrollToElement,
  scrollToTop,
  generateId,
  sleep,
  getUrlParameter,
  updateUrlParameter,
  removeUrlParameter,
  isMobile,
  isIOS,
  getScreenWidth,
  calculateDiscountedPrice,
  calculateDiscountPercentage,
  groupBy,
  removeDuplicates,
  sortBy,
  isEmpty,
  deepClone,
  deepMerge,
  formatFilename,
  getFileExtension,
  fileToBase64,
  downloadFile,
  randomColor,
  numberToWords,
};