CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- À hasher avec bcrypt côté application
    
    -- Type d'utilisateur
    type_compte VARCHAR(50) NOT NULL CHECK (type_compte IN ('particulier', 'professionnel', 'association')),
    
    -- Informations personnelles
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    
    -- Informations professionnelles (optionnel pour les pros)
    nom_entreprise VARCHAR(255),
    siret VARCHAR(14),
    
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE adresses (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    
    type_adresse VARCHAR(20) NOT NULL CHECK (type_adresse IN ('livraison', 'facturation')),
    
    -- Adresse
    adresse VARCHAR(255) NOT NULL,
    code_postal VARCHAR(10) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    pays VARCHAR(100) DEFAULT 'France',
    
    est_principale BOOLEAN DEFAULT false
);

CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    description TEXT
);


CREATE TABLE produits (
    id SERIAL PRIMARY KEY,
    categorie_id INTEGER REFERENCES categories(id),
    
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    reference VARCHAR(100) UNIQUE,
    
    -- Prix de base
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    
    -- Stock
    stock_disponible INTEGER DEFAULT 0,
    stock_minimum INTEGER DEFAULT 10, -- Alerte stock
    
    -- Images
    image_principale VARCHAR(500),
    
    -- Statut
    est_actif BOOLEAN DEFAULT true,
    
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT prix_positif CHECK (prix_unitaire > 0),
    CONSTRAINT stock_positif CHECK (stock_disponible >= 0)
);


CREATE TABLE prix_degressifs (
    id SERIAL PRIMARY KEY,
    produit_id INTEGER NOT NULL REFERENCES produits(id) ON DELETE CASCADE,
    
    quantite_minimum INTEGER NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    pourcentage_reduction DECIMAL(5, 2), -- En %
    
    CONSTRAINT quantite_min_positive CHECK (quantite_minimum > 0),
    CONSTRAINT prix_degressif_positif CHECK (prix_unitaire > 0)
);

-- Exemple de prix dégressifs pour un produit :
-- quantite_minimum = 1  : prix = 10€  (prix de base)
-- quantite_minimum = 10 : prix = 8.50€ (-15%)
-- quantite_minimum = 50 : prix = 7.50€ (-25%)
-- quantite_minimum = 100: prix = 6.50€ (-35%)


CREATE TABLE paniers (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    
    statut VARCHAR(20) DEFAULT 'actif' CHECK (statut IN ('actif', 'abandonné', 'validé')),
    
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



CREATE TABLE lignes_panier (
    id SERIAL PRIMARY KEY,
    panier_id INTEGER NOT NULL REFERENCES paniers(id) ON DELETE CASCADE,
    produit_id INTEGER NOT NULL REFERENCES produits(id) ON DELETE CASCADE,
    
    quantite INTEGER NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10, 2) NOT NULL, -- Prix au moment de l'ajout
    
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT quantite_positive CHECK (quantite > 0),
    CONSTRAINT un_produit_par_panier UNIQUE (panier_id, produit_id)
);


CREATE TABLE commandes (
    id SERIAL PRIMARY KEY,
    numero_commande VARCHAR(50) UNIQUE NOT NULL,
    user_id INTEGER NOT NULL REFERENCES users(id),
    
    -- Adresses (on duplique les infos au moment de la commande)
    adresse_livraison TEXT NOT NULL,
    adresse_facturation TEXT NOT NULL,
    
    -- Montants
    montant_total DECIMAL(10, 2) NOT NULL,
    frais_livraison DECIMAL(10, 2) DEFAULT 0,
    
    -- Statut de la commande
    statut VARCHAR(50) DEFAULT 'en_attente' CHECK (statut IN (
        'en_attente',
        'confirmée',
        'en_préparation',
        'expédiée',
        'livrée',
        'annulée'
    )),
    
    -- Statut du paiement
    statut_paiement VARCHAR(50) DEFAULT 'en_attente' CHECK (statut_paiement IN (
        'en_attente',
        'payée',
        'échouée'
    )),
    
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    commentaire TEXT
);

CREATE TABLE lignes_commande (
    id SERIAL PRIMARY KEY,
    commande_id INTEGER NOT NULL REFERENCES commandes(id),
    produit_id INTEGER REFERENCES produits(id),
    
    -- On sauvegarde les infos du produit au moment de la commande
    nom_produit VARCHAR(255) NOT NULL,
    reference_produit VARCHAR(100),
    
    quantite INTEGER NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    montant_total DECIMAL(10, 2) NOT NULL, -- quantite * prix_unitaire
    
    CONSTRAINT quantite_cmd_positive CHECK (quantite > 0)
);

CREATE TABLE avis (
    id SERIAL PRIMARY KEY,
    produit_id INTEGER NOT NULL REFERENCES produits(id) ON DELETE CASCADE,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    
    note INTEGER NOT NULL CHECK (note >= 1 AND note <= 5),
    commentaire TEXT,
    
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT un_avis_par_user_produit UNIQUE (produit_id, user_id)
);


CREATE TABLE stock_mouvements (
    id SERIAL PRIMARY KEY,
    produit_id INTEGER NOT NULL REFERENCES produits(id),
    
    type_mouvement VARCHAR(50) NOT NULL CHECK (type_mouvement IN (
        'entree',    -- Réception fournisseur
        'sortie',    -- Vente
        'ajustement' -- Correction
    )),
    
    quantite INTEGER NOT NULL, -- Positif pour entrée, négatif pour sortie
    
    stock_avant INTEGER NOT NULL,
    stock_apres INTEGER NOT NULL,
    
    commentaire TEXT,
    date_mouvement TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_adresses_user ON adresses(user_id);
CREATE INDEX idx_produits_categorie ON produits(categorie_id);
CREATE INDEX idx_produits_actif ON produits(est_actif);
CREATE INDEX idx_prix_degressifs_produit ON prix_degressifs(produit_id);
CREATE INDEX idx_paniers_user ON paniers(user_id);
CREATE INDEX idx_lignes_panier_panier ON lignes_panier(panier_id);
CREATE INDEX idx_commandes_user ON commandes(user_id);
CREATE INDEX idx_commandes_numero ON commandes(numero_commande);
CREATE INDEX idx_lignes_commande_commande ON lignes_commande(commande_id);
CREATE INDEX idx_avis_produit ON avis(produit_id);
CREATE INDEX idx_stock_mouvements_produit ON stock_mouvements(produit_id);


CREATE OR REPLACE FUNCTION calculer_prix_degressif(p_produit_id INTEGER, p_quantite INTEGER)
RETURNS DECIMAL(10,2) AS $$
DECLARE
    v_prix DECIMAL(10,2);
BEGIN
    -- Chercher le prix dégressif applicable
    SELECT prix_unitaire INTO v_prix
    FROM prix_degressifs
    WHERE produit_id = p_produit_id
    AND p_quantite >= quantite_minimum
    ORDER BY quantite_minimum DESC
    LIMIT 1;
    
    -- Si pas de prix dégressif trouvé, retourner le prix de base
    IF v_prix IS NULL THEN
        SELECT prix_unitaire INTO v_prix
        FROM produits
        WHERE id = p_produit_id;
    END IF;
    
    RETURN v_prix;
END;
$$ LANGUAGE plpgsql;


CREATE OR REPLACE FUNCTION mettre_a_jour_stock(
    p_produit_id INTEGER,
    p_type VARCHAR,
    p_quantite INTEGER,
    p_commentaire TEXT DEFAULT NULL
)
RETURNS VOID AS $$
DECLARE
    v_stock_avant INTEGER;
    v_stock_apres INTEGER;
BEGIN
    -- Récupérer le stock actuel
    SELECT stock_disponible INTO v_stock_avant
    FROM produits
    WHERE id = p_produit_id;
    
    -- Calculer le nouveau stock
    v_stock_apres := v_stock_avant + p_quantite;
    
    -- Vérifier que le stock ne devient pas négatif
    IF v_stock_apres < 0 THEN
        RAISE EXCEPTION 'Stock insuffisant';
    END IF;
    
    -- Mettre à jour le stock
    UPDATE produits
    SET stock_disponible = v_stock_apres
    WHERE id = p_produit_id;
    
    -- Enregistrer le mouvement
    INSERT INTO stock_mouvements (produit_id, type_mouvement, quantite, stock_avant, stock_apres, commentaire)
    VALUES (p_produit_id, p_type, p_quantite, v_stock_avant, v_stock_apres, p_commentaire);
END;
$$ LANGUAGE plpgsql;

INSERT INTO categories (nom, description) VALUES
('Alimentaire', 'Produits alimentaires en gros'),
('Boissons', 'Boissons et rafraîchissements'),
('Hygiène', 'Produits d''hygiène et d''entretien'),
('Papeterie', 'Fournitures de bureau');


-- ============================================================
-- CATÉGORIE 1 : ALIMENTAIRE (7 produits)
-- ============================================================

INSERT INTO produits (categorie_id, nom, description, reference, prix_unitaire, stock_disponible, image_principale) VALUES
(1, 'Café en grains Arabica 1kg', 'Café 100% Arabica, torréfaction artisanale', 'CAF-001', 10.00, 500, ''),
(1, 'Riz Basmati 5kg', 'Riz Basmati premium, grains longs', 'RIZ-001', 15.00, 300, ''),
(1, 'Huile d''olive Extra Vierge 5L', 'Huile d''olive première pression à froid', 'HUILE-001', 35.00, 150, ''),
(1, 'Farine de blé T55 25kg', 'Farine de blé pour boulangerie', 'FAR-001', 22.00, 200, ''),
(1, 'Sucre blanc en poudre 25kg', 'Sucre cristallisé blanc raffiné', 'SUC-001', 28.00, 180, ''),
(1, 'Pâtes Penne 5kg', 'Pâtes italiennes sèches', 'PAT-001', 12.00, 250, ''),
(1, 'Conserves Tomates pelées 24x400g', 'Tomates pelées en conserve, lot de 24', 'TOM-001', 18.00, 120, '');


-- ============================================================
-- CATÉGORIE 2 : BOISSONS (7 produits)
-- ============================================================

INSERT INTO produits (categorie_id, nom, description, reference, prix_unitaire, stock_disponible, image_principale) VALUES
(2, 'Eau minérale 1.5L - Pack de 12', 'Eau minérale naturelle, pack de 12 bouteilles', 'EAU-001', 8.00, 400, ''),
(2, 'Coca-Cola 33cl - Carton de 24', 'Coca-Cola original, carton de 24 canettes', 'COC-001', 15.00, 250, ''),
(2, 'Jus d''orange 1L - Pack de 6', 'Jus d''orange 100% pur jus, pack de 6', 'JUS-001', 12.00, 180, ''),
(2, 'Café soluble 500g', 'Café soluble lyophilisé', 'CAF-002', 18.00, 150, ''),
(2, 'Thé vert en sachets 100 unités', 'Thé vert nature, boîte de 100 sachets', 'THE-001', 10.00, 200, ''),
(2, 'Sirop de grenadine 1L', 'Sirop de grenadine pour cocktails', 'SIR-001', 6.50, 220, ''),
(2, 'Vin rouge AOC 75cl - Carton de 6', 'Vin rouge Bordeaux, carton de 6 bouteilles', 'VIN-001', 45.00, 80, '');

-- ============================================================
-- CATÉGORIE 3 : HYGIÈNE (7 produits)
-- ============================================================

INSERT INTO produits (categorie_id, nom, description, reference, prix_unitaire, stock_disponible, image_principale) VALUES
(3, 'Papier toilette 3 plis - 96 rouleaux', 'Papier toilette doux, carton de 96 rouleaux', 'PQ-001', 35.00, 150, ''),
(3, 'Gel douche Neutre 5L', 'Gel douche hypoallergénique, bidon de 5L', 'GEL-001', 22.00, 100, ''),
(3, 'Savon liquide mains 5L', 'Savon liquide antibactérien, bidon de 5L', 'SAV-001', 18.00, 120, ''),
(3, 'Shampoing Professionnel 5L', 'Shampoing tous types de cheveux', 'SHA-001', 28.00, 90, ''),
(3, 'Dentifrice 75ml - Lot de 12', 'Dentifrice protection complète, lot de 12 tubes', 'DEN-001', 15.00, 140, ''),
(3, 'Déodorant spray 200ml - Lot de 6', 'Déodorant 48h, lot de 6 sprays', 'DEO-001', 12.00, 160, ''),
(3, 'Essuie-mains papier - 20 paquets', 'Essuie-mains jetables, carton de 20 paquets', 'ESS-001', 32.00, 110, '');

-- ============================================================
-- CATÉGORIE 4 : PAPETERIE (6 produits)
-- ============================================================

INSERT INTO produits (categorie_id, nom, description, reference, prix_unitaire, stock_disponible, image_principale) VALUES
(4, 'Ramette papier A4 80g - 5 ramettes', 'Papier blanc A4 80g/m², lot de 5 ramettes de 500 feuilles', 'PAP-001', 25.00, 200, ''),
(4, 'Stylos bille bleu - Boîte de 50', 'Stylos bille classiques, boîte de 50', 'STY-001', 12.00, 180, ''),
(4, 'Surligneurs fluorescents - Lot de 36', 'Surligneurs 4 couleurs, lot de 36', 'SUR-001', 18.00, 150, ''),
(4, 'Classeurs à levier A4 - Lot de 20', 'Classeurs à levier dos 8cm, lot de 20', 'CLA-001', 35.00, 100, ''),
(4, 'Post-it 76x76mm - Pack de 24', 'Notes adhésives jaunes, pack de 24 blocs', 'POST-001', 22.00, 130, ''),
(4, 'Enveloppes C4 - Boîte de 250', 'Enveloppes blanches C4 229x324mm, boîte de 250', 'ENV-001', 28.00, 90, '');



-- ============================================================
-- PRIX DÉGRESSIFS : ALIMENTAIRE
-- ============================================================

-- Café en grains Arabica (id=1)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(1, 1, 10.00, 0),
(1, 10, 8.50, 15),
(1, 50, 7.50, 25),
(1, 100, 6.50, 35);

-- Riz Basmati (id=2)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(2, 1, 15.00, 0),
(2, 10, 13.50, 10),
(2, 30, 12.00, 20),
(2, 50, 10.50, 30);

-- Huile d'olive (id=3)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(3, 1, 35.00, 0),
(3, 5, 31.50, 10),
(3, 15, 28.00, 20),
(3, 30, 24.50, 30);

-- Farine de blé (id=4)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(4, 1, 22.00, 0),
(4, 10, 19.80, 10),
(4, 25, 17.60, 20),
(4, 50, 15.40, 30);

-- Sucre blanc (id=5)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(5, 1, 28.00, 0),
(5, 10, 25.20, 10),
(5, 20, 22.40, 20),
(5, 40, 19.60, 30);

-- Pâtes Penne (id=6)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(6, 1, 12.00, 0),
(6, 10, 10.20, 15),
(6, 30, 9.00, 25),
(6, 60, 7.80, 35);

-- Conserves Tomates (id=7)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(7, 1, 18.00, 0),
(7, 5, 16.20, 10),
(7, 15, 14.40, 20),
(7, 30, 12.60, 30);

-- ============================================================
-- PRIX DÉGRESSIFS : BOISSONS
-- ============================================================

-- Eau minérale (id=8)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(8, 1, 8.00, 0),
(8, 10, 7.20, 10),
(8, 30, 6.40, 20),
(8, 50, 5.60, 30);

-- Coca-Cola (id=9)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(9, 1, 15.00, 0),
(9, 10, 13.50, 10),
(9, 20, 12.00, 20),
(9, 40, 10.50, 30);

-- Jus d'orange (id=10)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(10, 1, 12.00, 0),
(10, 10, 10.80, 10),
(10, 25, 9.60, 20),
(10, 50, 8.40, 30);

-- Café soluble (id=11)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(11, 1, 18.00, 0),
(11, 10, 16.20, 10),
(11, 25, 14.40, 20),
(11, 50, 12.60, 30);

-- Thé vert (id=12)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(12, 1, 10.00, 0),
(12, 10, 8.50, 15),
(12, 30, 7.50, 25),
(12, 60, 6.50, 35);

-- Sirop de grenadine (id=13)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(13, 1, 6.50, 0),
(13, 10, 5.85, 10),
(13, 30, 5.20, 20),
(13, 60, 4.55, 30);

-- Vin rouge (id=14)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(14, 1, 45.00, 0),
(14, 5, 40.50, 10),
(14, 10, 36.00, 20),
(14, 20, 31.50, 30);

-- ============================================================
-- PRIX DÉGRESSIFS : HYGIÈNE
-- ============================================================

-- Papier toilette (id=15)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(15, 1, 35.00, 0),
(15, 5, 31.50, 10),
(15, 15, 28.00, 20),
(15, 30, 24.50, 30);

-- Gel douche (id=16)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(16, 1, 22.00, 0),
(16, 10, 19.80, 10),
(16, 20, 17.60, 20),
(16, 40, 15.40, 30);

-- Savon liquide mains (id=17)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(17, 1, 18.00, 0),
(17, 10, 16.20, 10),
(17, 25, 14.40, 20),
(17, 50, 12.60, 30);

-- Shampoing (id=18)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(18, 1, 28.00, 0),
(18, 10, 25.20, 10),
(18, 20, 22.40, 20),
(18, 40, 19.60, 30);

-- Dentifrice (id=19)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(19, 1, 15.00, 0),
(19, 10, 13.50, 10),
(19, 25, 12.00, 20),
(19, 50, 10.50, 30);

-- Déodorant (id=20)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(20, 1, 12.00, 0),
(20, 10, 10.80, 10),
(20, 30, 9.60, 20),
(20, 60, 8.40, 30);

-- Essuie-mains (id=21)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(21, 1, 32.00, 0),
(21, 10, 28.80, 10),
(21, 20, 25.60, 20),
(21, 40, 22.40, 30);

-- ============================================================
-- PRIX DÉGRESSIFS : PAPETERIE
-- ============================================================

-- Ramette papier A4 (id=22)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(22, 1, 25.00, 0),
(22, 5, 22.50, 10),
(22, 15, 20.00, 20),
(22, 30, 17.50, 30);

-- Stylos bille (id=23)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(23, 1, 12.00, 0),
(23, 10, 10.80, 10),
(23, 25, 9.60, 20),
(23, 50, 8.40, 30);

-- Surligneurs (id=24)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(24, 1, 18.00, 0),
(24, 10, 16.20, 10),
(24, 20, 14.40, 20),
(24, 40, 12.60, 30);

-- Classeurs à levier (id=25)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(25, 1, 35.00, 0),
(25, 5, 31.50, 10),
(25, 10, 28.00, 20),
(25, 20, 24.50, 30);

-- Post-it (id=26)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(26, 1, 22.00, 0),
(26, 10, 19.80, 10),
(26, 20, 17.60, 20),
(26, 40, 15.40, 30);

-- Enveloppes (id=27)
INSERT INTO prix_degressifs (produit_id, quantite_minimum, prix_unitaire, pourcentage_reduction) VALUES
(27, 1, 28.00, 0),
(27, 10, 25.20, 10),
(27, 20, 22.40, 20),
(27, 40, 19.60, 30);

COMMENT ON TABLE users IS 'Utilisateurs du site (particuliers, professionnels, associations)';
COMMENT ON TABLE produits IS 'Catalogue des produits disponibles';
COMMENT ON TABLE prix_degressifs IS 'FONCTIONNALITÉ CLÉ - Prix selon les quantités commandées';
COMMENT ON TABLE paniers IS 'Paniers d''achat en cours';
COMMENT ON TABLE commandes IS 'Commandes finalisées';
COMMENT ON TABLE avis IS 'Avis et notes laissés par les clients';
COMMENT ON TABLE stock_mouvements IS 'Historique des mouvements de stock';


SELECT * FROM produits;








