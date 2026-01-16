-- ============================================================================
-- CORRECTION DES IMAGES - MPM GROSSISTE
-- ============================================================================
-- Ce script corrige les mappings d'images qui ne correspondent pas parfaitement

-- ============================================================================
-- 🍞 ALIMENTAIRE
-- ============================================================================

-- Café en grains Arabica 1kg
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/café.jpg' 
WHERE nom = 'Café en grains Arabica 1kg';

-- Riz Basmati
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/riz-basmati-sac-5kg.jpg' 
WHERE nom = 'Riz Basmati 5kg';

-- Huile d'olive
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/huile-d-olive-vierge-extra-bio-5.jpg' 
WHERE nom LIKE '%Huile%';

-- Farine
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/farine-t55-ble-or-25kg.jpg' 
WHERE nom LIKE '%Farine%';

-- Sucre
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/sucre-cristal-special-patisserie-cristalco-25-kg.jpg' 
WHERE nom LIKE '%Sucre%';

-- Pâtes Penne
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/penne-rigate-n73-barrilla-sachet-5-kg.jpg' 
WHERE nom = 'Pâtes Penne 5kg';

-- Conserves Tomates (attention: il y a un espace dans le nom du fichier "tomate .jpg")
UPDATE produits 
SET image_principale = '/uploads/products/alimentaire/tomate .jpg' 
WHERE nom = 'Conserves Tomates pelées 24x400g';

-- ============================================================================
-- 🥤 BOISSONS
-- ============================================================================

-- Eau minérale
UPDATE produits 
SET image_principale = '/uploads/products/boissons/eau.jpeg' 
WHERE nom LIKE '%Eau%minérale%';

-- Coca-Cola
UPDATE produits 
SET image_principale = '/uploads/products/boissons/coca.jpeg' 
WHERE nom LIKE '%Coca%';

-- Jus d'orange
UPDATE produits 
SET image_principale = '/uploads/products/boissons/jus.jpg' 
WHERE nom LIKE '%Jus%';

-- Café soluble (chercher exactement ce produit)
UPDATE produits 
SET image_principale = '/uploads/products/boissons/nescafe.jpg' 
WHERE nom = 'Café soluble 500g';

-- Thé vert
UPDATE produits 
SET image_principale = '/uploads/products/boissons/the.jpg' 
WHERE nom LIKE '%Thé%';

-- Sirop grenadine
UPDATE produits 
SET image_principale = '/uploads/products/boissons/sirop-grenadine-special-cocktail.png' 
WHERE nom LIKE '%Sirop%';

-- Vin
UPDATE produits 
SET image_principale = '/uploads/products/boissons/vin.jpg' 
WHERE nom LIKE '%Vin%';

-- ============================================================================
-- 🧴 HYGIÈNE
-- ============================================================================

-- Papier toilette
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/papier_toilette.jpg' 
WHERE nom LIKE '%Papier toilette%';

-- Gel douche
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/gel_douche.webp' 
WHERE nom LIKE '%Gel douche%';

-- Savon liquide (chercher une image existante)
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/gel_douche.webp' 
WHERE nom LIKE '%Savon liquide%';

-- Shampoing
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/shampo.webp' 
WHERE nom LIKE '%Shampoing%';

-- Dentifrice
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/dentifrice.jpg' 
WHERE nom LIKE '%Dentifrice%';

-- Déodorant
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/deodorant.jpg' 
WHERE nom LIKE '%Déodorant%';

-- Essuie-mains (attention: il y a un espace dans le nom du fichier "essuie_mains.jpg")
UPDATE produits 
SET image_principale = '/uploads/products/hygiene/essuie_mains.jpg' 
WHERE nom LIKE '%Essuie-mains%';

-- ============================================================================
-- 📝 PAPETERIE
-- ============================================================================

-- Ramette papier A4 (le fichier exact est: papier-blanc-raja-copy-a4-80g-5-ramettes-500-feuilles_525420.webp)
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/papier-blanc-raja-copy-a4-80g-5-ramettes-500-feuilles_525420.webp' 
WHERE nom = 'Ramette papier A4 80g - 5 ramettes';

-- Stylos
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/stylo.jpg' 
WHERE nom LIKE '%Stylos%';

-- Surligneurs
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/surligneurs.jpg' 
WHERE nom LIKE '%Surligneurs%';

-- Classeurs à levier (attention: il y a un espace dans le nom du fichier "classeur .webp")
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/classeur .webp' 
WHERE nom = 'Classeurs à levier A4 - Lot de 20';

-- Post-it
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/post-it.jpg' 
WHERE nom LIKE '%Post-it%';

-- Enveloppes
UPDATE produits 
SET image_principale = '/uploads/products/papeterie/enveloppe.jpg' 
WHERE nom LIKE '%Enveloppes%';

-- Liquide vaisselle (pas trouvé dans la liste: on ignore)
-- UPDATE produits 
-- SET image_principale = '/uploads/products/hygiene/41qB8ezhWGL._AC_UF1000,1000_QL80_.jpg' 
-- WHERE LOWER(nom) LIKE '%liquide%vaisselle%';

-- ============================================================================
-- VÉRIFICATION
-- ============================================================================

-- Afficher tous les produits avec leurs images
SELECT 
    c.nom as categorie,
    p.nom as produit,
    p.image_principale as image
FROM produits p
LEFT JOIN categories c ON p.categorie_id = c.id
ORDER BY c.id, p.nom;

-- Compter les produits avec images locales
SELECT 
    COUNT(*) as total_produits,
    COUNT(CASE WHEN p.image_principale LIKE '/uploads/products/%' THEN 1 END) as avec_image,
    COUNT(CASE WHEN p.image_principale = '' OR p.image_principale IS NULL THEN 1 END) as sans_image
FROM produits p;
