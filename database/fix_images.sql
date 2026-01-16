-- ============================================================================
-- CORRECTION DES IMAGES - MPM GROSSISTE
-- ============================================================================
-- Les images ne s'affichent pas car les chemins en BD ne correspondent pas 
-- aux noms réels des fichiers

-- Produit 1: Café en grains - Le fichier a un accent
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/café.jpg' 
WHERE id = 1;

-- Produit 6: Pâtes Penne - Vérifier le nom exactement
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/penne-rigate-n73-barrilla-sachet-5-kg.jpg' 
WHERE id = 6;

-- Produit 7: Conserves Tomates - Le fichier a un espace avant .jpg
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/tomate .jpg' 
WHERE id = 7;

-- Produit 11: Café soluble - Utiliser nescafe.jpg au lieu de cafe.jpg
UPDATE produits 
SET image_principale = '/uploads/products/boissons/nescafe.jpg' 
WHERE id = 11;

-- Produit 22: Ramette papier A4 - Le nom exact est papier-blanc-raja-copy-a4-80g-5-ramettes-500-feuilles_525420.webp
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/papier-blanc-raja-copy-a4-80g-5-ramettes-500-feuilles_525420.webp' 
WHERE id = 22;

-- Produit 25: Classeurs à levier - Le fichier a un espace avant .webp
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/classeur .webp' 
WHERE id = 25;

-- ============================================================================
-- VÉRIFICATION - Exécutez ceci après les UPDATE
-- ============================================================================

-- Afficher les 6 produits corrigés
SELECT id, nom, image_principale FROM produits 
WHERE id IN (1, 6, 7, 11, 22, 25) 
ORDER BY id;
