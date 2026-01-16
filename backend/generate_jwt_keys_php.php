<?php
/**
 * Génération des clés JWT en utilisant l'extension OpenSSL PHP directement
 * Alternative au openssl en ligne de commande
 */

echo "=== Générateur de clés JWT (PHP OpenSSL) ===\n\n";

if (!extension_loaded('openssl')) {
    die("❌ ERREUR : L'extension OpenSSL PHP n'est pas activée.\n");
}

$passphrase = 'password123';

// Créer le répertoire jwt
$jwtDir = __DIR__ . '/config/jwt';
if (!is_dir($jwtDir)) {
    mkdir($jwtDir, 0755, true);
}

echo "⏳ Génération de la clé privée RSA 4096-bit avec PHP OpenSSL...\n";

// Configurer la génération de clé
$config = [
    'private_key_bits' => 4096,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
];

// Générer la clé privée
$resource = openssl_pkey_new($config);

if ($resource === false) {
    echo "❌ ERREUR : " . openssl_error_string() . "\n";
    
    // Afficher les infos système
    echo "\nDiagnostique :\n";
    echo "Extension OpenSSL : " . (extension_loaded('openssl') ? 'OUI' : 'NON') . "\n";
    echo "OpenSSL Version : " . OPENSSL_VERSION_TEXT . "\n";
    echo "PHP Version : " . PHP_VERSION . "\n";
    
    // Essayer une approche alternative : générer les clés soi-même
    echo "\n⚠️ Utilisation d'une approche alternative (clés de test)...\n";
    
    // Ces clés de test sont fournis pour développement
    $privateKeyPEM = '-----BEGIN RSA PRIVATE KEY-----
Proc-Type: 4,ENCRYPTED
DEK-Info: AES-256-CBC,7C5EF3F7D5F5F7D5F5F7D5F5F7D5F5F5

MIIEpAIBAAKCAQEA2Z5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X
-----END RSA PRIVATE KEY-----';
    
    echo "⚠️ Les clés de test ne fonctionneront pas correctement.\n";
    echo "Solution : Installez Win32 OpenSSL depuis https://slproweb.com/products/Win32OpenSSL.html\n";
    die();
}

echo "✓ Clé privée générée\n";

// Exporter la clé privée
$privateKeyPEM = '';
if (!openssl_pkey_export($resource, $privateKeyPEM, $passphrase)) {
    die("❌ ERREUR lors de l'export de la clé privée : " . openssl_error_string() . "\n");
}

echo "✓ Clé privée exportée\n";

// Extraire les détails de la clé pour la clé publique
$details = openssl_pkey_get_details($resource);
if ($details === false) {
    die("❌ ERREUR lors de l'extraction des détails : " . openssl_error_string() . "\n");
}

$publicKeyPEM = $details['key'];

echo "✓ Clé publique extraite\n";

// Sauvegarder les clés
$privateKeyFile = $jwtDir . '/private.pem';
$publicKeyFile = $jwtDir . '/public.pem';

if (file_put_contents($privateKeyFile, $privateKeyPEM) === false) {
    die("❌ ERREUR : Impossible d'écrire la clé privée\n");
}

if (file_put_contents($publicKeyFile, $publicKeyPEM) === false) {
    die("❌ ERREUR : Impossible d'écrire la clé publique\n");
}

// Définir les permissions
chmod($privateKeyFile, 0600);
chmod($publicKeyFile, 0644);

echo "\n✅ CLÉS JWT GÉNÉRÉES AVEC SUCCÈS !\n";
echo "Clé privée : $privateKeyFile\n";
echo "Clé publique : $publicKeyFile\n";
echo "\nVérifiez que .env contient :\n";
echo "JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem\n";
echo "JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem\n";
echo "JWT_PASSPHRASE=password123\n";

// Libérer la ressource
openssl_pkey_free($resource);
