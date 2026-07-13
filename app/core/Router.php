<?php

namespace App\Core;

class Router {
    private $routes = [];

    public function add($route, $handler, $roles = []) {
        $this->routes[$route] = [
            'handler' => $handler,
            'roles' => $roles
        ];
    }

    public function dispatch($uri, $method) {
        // Supprimer les paramètres GET de l'URI
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }
        
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // Recherche d'une correspondance exacte
        if (isset($this->routes[$uri])) {
            $route = $this->routes[$uri];
            $this->checkAccess($route['roles']);
            $this->executeHandler($route['handler']);
            return;
        }

        // Si aucune correspondance
        header("HTTP/1.0 404 Not Found");
        echo "<h1>404 Non Trouvé</h1><p>La page demandée n'existe pas.</p>";
    }

    private function checkAccess($allowedRoles) {
        if (empty($allowedRoles)) {
            return; // Route publique
        }

        if (!isset($_SESSION['user'])) {
            header("Location: /login");
            exit;
        }

        $userRole = $_SESSION['user']['role'] ?? '';
        if (!in_array($userRole, $allowedRoles)) {
            header("HTTP/1.0 403 Forbidden");
            echo "<h1>403 Accès Interdit</h1><p>Vous n'avez pas les autorisations nécessaires pour accéder à cet espace.</p>";
            exit;
        }
    }

    private function executeHandler($handler) {
        list($controllerClass, $method) = explode('@', $handler);
        $fullControllerClass = "App\\Controllers\\" . $controllerClass;
        
        if (class_exists($fullControllerClass)) {
            $controller = new $fullControllerClass();
            if (method_exists($controller, $method)) {
                $controller->$method();
                return;
            }
        }
        
        header("HTTP/1.0 500 Internal Server Error");
        echo "<h1>500 Erreur Interne</h1><p>Impossible d'exécuter la méthode $method de la classe $fullControllerClass.</p>";
        exit;
    }
}
Class_Alias("App\\Core\\Router", "Router");
