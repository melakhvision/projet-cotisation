<?php

namespace App\Controllers;

class BaseController {
    // Rend une vue PHP et l'injecte dans le gabarit global
    protected function render($view, $data = [], $layout = 'layout') {
        extract($data);

        ob_start();
        $viewFile = dirname(__DIR__) . "/views/{$view}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "Erreur : La vue '{$view}' est introuvable.";
        }
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = dirname(__DIR__) . "/views/{$layout}.php";
            if (file_exists($layoutFile)) {
                require $layoutFile;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    // Génère un jeton CSRF et le stocke en session
    protected function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Valide le jeton CSRF reçu
    protected function validateCsrf() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (empty($token) || $token !== ($_SESSION['csrf_token'] ?? '')) {
                header("HTTP/1.0 403 Forbidden");
                echo "<h1>Validation de Sécurité Échouée (CSRF)</h1><p>Votre session de soumission a expiré ou est invalide.</p>";
                exit;
            }
        }
    }

    // Filtre d'échappement XSS
    protected function e($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }

    // Définir un message flash temporaire
    protected function setFlash($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }

    // Récupère et vide un message flash
    protected function getFlash($type) {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }
}
