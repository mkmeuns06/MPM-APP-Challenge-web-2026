<?php
/**
 * Génération des clés JWT pour Symfony via phpseclib
 * Alternative pure PHP sans dépendre du système OpenSSL
 */

// Installer phpseclib si nécessaire
$vendorDir = __DIR__ . '/vendor';
if (!file_exists($vendorDir . '/autoload.php')) {
    echo "❌ Vendor files not found. Running composer install...\n";
    shell_exec('composer install --no-interaction');
}

require_once $vendorDir . '/autoload.php';

use phpseclib3\Crypt\RSA;

echo "=== Générateur de clés JWT (phpseclib) ===\n\n";

$jwtDir = __DIR__ . '/config/jwt';
if (!is_dir($jwtDir)) {
    mkdir($jwtDir, 0755, true);
    echo "✓ Répertoire créé\n";
}

echo "⏳ Génération de la clé RSA 4096-bit...\n";

// Générer la clé
$rsa = RSA::createKey(4096);

echo "✓ Clé générée\n";

// Obtenir la clé publique
$publicKey = $rsa->getPublicKey();

// Exporter les clés au format PEM
$privateKeyPEM = (string) $rsa;
$publicKeyPEM = (string) $publicKey;

// Sauvegarder
$privateFile = $jwtDir . '/private.pem';
$publicFile = $jwtDir . '/public.pem';

file_put_contents($privateFile, $privateKeyPEM);
file_put_contents($publicFile, $publicKeyPEM);

chmod($privateFile, 0600);
chmod($publicFile, 0644);

echo "✅ CLÉS JWT GÉNÉRÉES !\n";
echo "Clé privée : $privateFile\n";
echo "Clé publique : $publicFile\n";
