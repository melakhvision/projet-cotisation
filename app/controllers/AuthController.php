<?php

namespace App\Controllers;

use App\Models\ApprenantModel;

class AuthController extends BaseController {
    
    public function login() {
        if (isset($_SESSION['user'])) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $model = new ApprenantModel();
            $user = $model->authenticate($email, $password);

            if ($user) {
                $_SESSION['user'] = $user;
                $this->redirectToDashboard($user['role']);
            } else {
                $this->setFlash('error', 'Email ou mot de passe incorrect.');
            }
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('auth/login', compact('csrfToken'), false); // Rendu de la vue de connexion sans layout
    }

    public function inscription() {
        if (isset($_SESSION['user'])) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $nom = $_POST['nom'] ?? '';
            $email = $_POST['email'] ?? '';
            $telephone = $_POST['telephone'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($nom) || empty($email) || empty($password)) {
                $this->setFlash('error', 'Veuillez remplir tous les champs obligatoires.');
            } else {
                $model = new ApprenantModel();
                $user = $model->register($nom, $email, $telephone, $password, 'apprenant');
                if ($user) {
                    $_SESSION['user'] = $user;
                    $this->setFlash('success', 'Inscription réussie !');
                    header("Location: /apprenant/dashboard");
                    exit;
                } else {
                    $this->setFlash('error', 'Cette adresse email est déjà utilisée.');
                }
            }
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('auth/inscription', compact('csrfToken'), false); // Rendu sans layout
    }

    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header("Location: /login");
        exit;
    }

    public function accueil() {
        if (!isset($_SESSION['user'])) {
            header("Location: /login");
            exit;
        }
        $this->render('accueil', [], false);
    }

    private function redirectToDashboard($role) {
        if ($role === 'gerant') {
            header("Location: /gerant/dashboard");
        } elseif ($role === 'coach') {
            header("Location: /coach/dashboard");
        } else {
            header("Location: /apprenant/dashboard");
        }
        exit;
    }
}
