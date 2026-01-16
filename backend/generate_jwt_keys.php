<?php
/**
 * Script pour générer les clés JWT via la commande OpenSSL
 * À placer à la racine du dossier backend/ et exécuter avec : php generate_jwt_keys.php
 */

echo "=== Générateur de clés JWT pour Symfony ===\n\n";

// Récupérer la passphrase
$passphrase = 'password123'; // Doit correspondre à JWT_PASSPHRASE dans .env

// Créer le répertoire config/jwt s'il n'existe pas
$jwtDir = __DIR__ . '/config/jwt';
if (!is_dir($jwtDir)) {
    mkdir($jwtDir, 0755, true);
    echo "✓ Répertoire config/jwt créé\n";
}

$privateKeyPath = $jwtDir . '/private.pem';
$publicKeyPath = $jwtDir . '/public.pem';

echo "⏳ Génération de la clé privée RSA 4096-bit...\n";

// Générer la clé privée avec passphrase via openssl en ligne de commande
$cmd = sprintf(
    'openssl genrsa -aes256 -passout pass:%s -out %s 4096',
    escapeshellarg($passphrase),
    escapeshellarg($privateKeyPath)
);

$output = [];
$returnCode = 0;
exec($cmd, $output, $returnCode);

if ($returnCode !== 0) {
    die("❌ ERREUR lors de la génération de la clé privée\n" .
        "Commande : $cmd\n" .
        "Sortie : " . implode("\n", $output) . "\n" .
        "Code retour : $returnCode\n\n" .
        "Solutions possibles :\n" .
        "1. Installer OpenSSL pour Windows depuis https://slproweb.com/products/Win32OpenSSL.html\n" .
        "2. Ajouter OpenSSL au PATH système\n" .
        "3. Redémarrer l'invite de commande après installation\n");
}

echo "✓ Clé privée générée\n";

echo "⏳ Extraction de la clé publique...\n";

// Extraire la clé publique de la clé privée
$cmd2 = sprintf(
    'openssl rsa -in %s -passin pass:%s -pubout -out %s',
    escapeshellarg($privateKeyPath),
    escapeshellarg($passphrase),
    escapeshellarg($publicKeyPath)
);

$output2 = [];
$returnCode2 = 0;
exec($cmd2, $output2, $returnCode2);

if ($returnCode2 !== 0) {
    die("❌ ERREUR lors de l'extraction de la clé publique\n" .
        "Sortie : " . implode("\n", $output2) . "\n");
}

echo "✓ Clé publique extraite\n";

echo "\n";
echo "========================================\n";
echo "✅ CLÉS JWT GÉNÉRÉES AVEC SUCCÈS !\n";
echo "========================================\n\n";
echo "Clé privée : $privateKeyPath\n";
echo "Clé publique : $publicKeyPath\n";
echo "\nVérifiez que .env contient :\n";
echo "JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem\n";
echo "JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem\n";
echo "JWT_PASSPHRASE=password123\n";


echo "Fichiers créés :\n";
echo "  - config/jwt/private.pem (clé privée)\n";
echo "  - config/jwt/public.pem (clé publique)\n\n";

echo "Passphrase utilisée : $passphrase\n";
echo "(Assurez-vous que JWT_PASSPHRASE=$passphrase dans votre .env)\n\n";

echo "Prochaines étapes :\n";
echo "  1. Vérifiez que JWT_PASSPHRASE=$passphrase dans backend/.env\n";
echo "  2. Vous pouvez supprimer ce fichier : generate_jwt_keys.php\n";
echo "  3. Créez votre AuthController pour gérer l'authentification\n\n";

echo "✓ Vous êtes prêt à utiliser JWT ! 🚀\n";
