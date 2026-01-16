<?php
// Charger l'autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = new \Symfony\Component\Dotenv\Dotenv();
$dotenv->bootEnv(__DIR__ . '/.env');

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

// Charger le kernel Symfony
$kernel = new \App\Kernel($_ENV['APP_ENV'] ?? 'dev', $_ENV['APP_DEBUG'] ?? 'false');
$kernel->boot();
$container = $kernel->getContainer();

$entityManager = $container->get(EntityManagerInterface::class);
$passwordHasher = $container->get(UserPasswordHasherInterface::class);

$email = 'test@test.com';
$password = 'password123';

// Vérifier si l'utilisateur existe déjà
$userRepository = $entityManager->getRepository(User::class);
$user = $userRepository->findOneBy(['email' => $email]);

if ($user) {
    echo "✓ Utilisateur $email existe déjà.\n";
} else {
    $user = new User();
    $user->setEmail($email);
    $user->setNom('Test');
    $user->setPrenom('User');
    $user->setTypeCompte('client');
    $user->setPassword($passwordHasher->hashPassword($user, $password));

    $entityManager->persist($user);
    $entityManager->flush();
    
    echo "✓ Utilisateur créé : $email / $password\n";
}

$kernel->shutdown();
