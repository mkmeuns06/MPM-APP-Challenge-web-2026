// Utility to resolve image URLs coming from the API or database
// Handles relative/absolute paths, Windows backslashes, URL-encoding of filenames with spaces/accents,
// Symfony 'public/' prefix, and preserves query/hash parts.

const DEFAULT_PLACEHOLDER = '/placeholder-product.svg';

// Get base URL for files (backend host). Prefer explicit VITE_FILES_BASE_URL, else derive from VITE_API_BASE_URL by removing trailing '/api'
const API_BASE = (import.meta && import.meta.env && import.meta.env.VITE_API_BASE_URL) || '';
const FILES_BASE = (import.meta && import.meta.env && import.meta.env.VITE_FILES_BASE_URL)
  || (API_BASE ? API_BASE.replace(/\/api\/?$/, '') : '');

// In-app assets map (Vite) to resolve paths referencing src/assets/img/**
// We load all images under src/assets/img and map them to their built URLs.
// Note: This runs at build/dev time and is tree-shaken appropriately by Vite.
const assetModules = import.meta && import.meta.glob ? import.meta.glob('../assets/img/**/*', { eager: true, as: 'url' }) : {};
const normalizeStr = (s) => (s || '').normalize ? s.normalize('NFC') : s || '';
const toUnix = (s) => (s || '').replace(/\\/g, '/');
const stripLeadingSrc = (p) => p.replace(/^\.\.\//, '').replace(/^src\//i, '');

const makeAssetsIndex = (mods) => {
  const index = [];
  for (const key in mods) {
    if (!Object.prototype.hasOwnProperty.call(mods, key)) continue;
    const url = mods[key];
    const normKey = normalizeStr(toUnix(stripLeadingSrc(key)));
    const basename = normKey.split('/').pop();
    index.push({ key: normKey, basename: basename, url });
  }
  return index;
};
const ASSETS_INDEX = makeAssetsIndex(assetModules || {});

const ensureLeadingSlash = (s) => (s.startsWith('/') ? s : `/${s}`);

const stripPublicPrefix = (p) => p.replace(/^public\/?/i, '');

const normalizeSlashes = (p) => p.replace(/\\/g, '/').replace(/\/\/+/g, '/');

const tryResolveFromAssets = (rawPath) => {
  const p = normalizeStr(toUnix(rawPath));
  // Keep only segment from assets/img/... if present
  const m = p.match(/(?:^|\/)(src\/)?assets\/img\/.+$/i);
  const rel = m ? p.slice(m.index).replace(/^src\//i, '') : p;
  // Try exact endsWith match first
  const found = ASSETS_INDEX.find((it) => it.key.toLowerCase().endsWith(rel.toLowerCase()));
  if (found) return found.url;
  // Fallback by basename (may be non-unique)
  const base = rel.split('/').pop();
  const byBase = ASSETS_INDEX.find((it) => it.basename.toLowerCase() === base.toLowerCase());
  return byBase ? byBase.url : null;
};

const encodePathOnly = (urlStr) => {
  try {
    const u = new URL(urlStr);
    // Encode each pathname segment only
    const encodedPath = u.pathname
      .split('/')
      .map((seg) => (seg ? encodeURIComponent(seg) : seg))
      .join('/');
    u.pathname = encodedPath;
    return u.toString();
  } catch {
    return urlStr;
  }
};

const encodePath = (path) => {
  try {
    // Split by '/', encode each segment but keep slashes
    return path
      .split('/')
      .map((seg) => (seg ? encodeURIComponent(seg) : seg))
      .join('/');
  } catch {
    return path;
  }
};

export function resolveImageUrl(value, { placeholder = DEFAULT_PLACEHOLDER } = {}) {
  if (!value || typeof value !== 'string') return placeholder;

  let input = value.trim();
  if (!input) return placeholder;

  // Normalize Windows backslashes and duplicate slashes
  input = normalizeSlashes(input);

  // If it's already an absolute URL: ensure pathname is encoded but preserve host/query/hash
  if (/^https?:\/\//i.test(input)) {
    return encodePathOnly(input);
  }

  // If it's a data URL (base64)
  if (/^data:image\//i.test(input)) {
    return input;
  }

  // Try to resolve paths that reference local app assets (src/assets/img/**)
  const maybeAsset = tryResolveFromAssets(input);
  if (maybeAsset) {
    return maybeAsset;
  }

  // Remove possible leading 'public/' coming from Symfony storage
  input = stripPublicPrefix(input);

  // If it's an absolute path starting with '/'
  if (input.startsWith('/')) {
    // Heuristic: for backend-served files like '/uploads/...', prefix with FILES_BASE if provided
    const encoded = encodePath(input);
    if (FILES_BASE) {
      // Avoid double slashes when concatenating
      return `${FILES_BASE.replace(/\/$/, '')}${encoded}`;
    }
    return encoded || placeholder;
  }

  // Otherwise it's likely a relative path like 'uploads/xxx.jpg' or 'images/xxx.png'
  const encodedRel = ensureLeadingSlash(encodePath(input));
  if (FILES_BASE) {
    return `${FILES_BASE.replace(/\/$/, '')}${encodedRel}`;
  }
  return encodedRel;
}

export default resolveImageUrl;
