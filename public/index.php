<?php

// Enregistrement d'un autoloader simple pour charger les classes sous le namespace App\
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = dirname(__DIR__) . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Inclure manuellement les fichiers du noyau si nécessaire
require_once dirname(__DIR__) . '/app/core/SessionManager.php';
require_once dirname(__DIR__) . '/app/core/Router.php';

// Initialisation de la session et de la "base de données" en session
\App\Core\SessionManager::init();

// Initialisation du routeur et définition des routes de l'application
$router = new \App\Core\Router();

// Routes publiques / Authentification
$router->add('/', 'AuthController@login');
$router->add('/login', 'AuthController@login');
$router->add('/inscription', 'AuthController@inscription');
$router->add('/logout', 'AuthController@logout');
$router->add('/accueil', 'AuthController@accueil');

// Routes Gérant
$router->add('/gerant/dashboard', 'GerantController@dashboard', ['gerant']);
$router->add('/gerant/paiements/create', 'GerantController@createPaiement', ['gerant']);
$router->add('/gerant/campagnes/create', 'GerantController@createCampagne', ['gerant']);
$router->add('/gerant/apprenants', 'GerantController@manageApprenants', ['gerant']);
$router->add('/gerant/relances', 'GerantController@relances', ['gerant']);

// Routes Apprenant
$router->add('/apprenant/dashboard', 'ApprenantController@dashboard', ['apprenant']);

// Routes Coach
$router->add('/coach/dashboard', 'CoachController@dashboard', ['coach']);

// Dispatcher la requête
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($requestUri, $requestMethod);
