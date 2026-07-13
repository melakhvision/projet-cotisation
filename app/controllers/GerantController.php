<?php

namespace App\Controllers;

use App\Models\ApprenantModel;
use App\Models\CampagneModel;
use App\Models\PaiementModel;
use App\Core\SessionManager;

class GerantController extends BaseController {

    public function dashboard() {
        $apprenantModel = new ApprenantModel();
        $paiementModel = new PaiementModel();

        $apprenants = $apprenantModel->allApprenants();
        $currentWeek = $apprenantModel->getCurrentWeek();
        
        $collecteMois = $paiementModel->getTresorerieCeMois();
        
        $retardatairesCount = 0;
        foreach ($apprenants as $apprenant) {
            if ($apprenantModel->getLateWeeksCount($apprenant['id']) > 0) {
                $retardatairesCount++;
            }
        }

        $this->render('gerant/dashboard', compact('apprenants', 'currentWeek', 'collecteMois', 'retardatairesCount'));
    }

    public function createPaiement() {
        $apprenantModel = new ApprenantModel();
        $campagneModel = new CampagneModel();
        $paiementModel = new PaiementModel();

        $apprenants = $apprenantModel->allApprenants();
        $activeCampagnes = $campagneModel->getActiveCampagnes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $userId = $_POST['user_id'] ?? '';
            $montant = $_POST['montant'] ?? '';
            $cible = $_POST['cible'] ?? ''; // 'semaine', 'anniversaire', 'deces', 'autre'
            $campagneId = $_POST['campagne_id'] ?? '';

            if (empty($userId) || empty($montant) || empty($cible)) {
                $this->setFlash('error', 'Veuillez remplir tous les champs du formulaire.');
            } else {
                $montant = (float)$montant;
                $user = $apprenantModel->findById($userId);
                
                if (!$user) {
                    $this->setFlash('error', "L'apprenant sélectionné n'existe pas.");
                } else {
                    if ($cible === 'semaine') {
                        // Utiliser la ventilation automatique
                        $res = $paiementModel->ventilerPaiementHebdo($userId, $montant);
                        $semaines = $res['semaines_validees'];
                        $reliquat = $res['reliquat'];

                        if (count($semaines) > 0) {
                            $msg = "Paiement de " . ($montant - $reliquat) . " FCFA confirmé. Ventilation auto : semaines " . implode(', ', $semaines) . " marquées payées.";
                            if ($reliquat > 0) {
                                $msg .= " Reliquat non ventilé de {$reliquat} FCFA.";
                                // Optionnel : enregistrer le reliquat dans un don ou le restituer
                            }
                            $this->setFlash('success', $msg);
                        } else {
                            $this->setFlash('error', "Montant insuffisant pour couvrir au moins une semaine de cotisation (500 FCFA).");
                        }
                    } else {
                        // Cotisation Ponctuelle (Anniversaire, Décès, Autre)
                        $campagne = $campagneModel->findById($campagneId);
                        if (!$campagne || !$campagne['active']) {
                            $this->setFlash('error', "La campagne sélectionnée est introuvable ou inactive.");
                        } else {
                            if ($campagne['type'] === 'anniversaire' && $montant < $campagne['montant']) {
                                $this->setFlash('error', "Le montant de la participation pour l'anniversaire est fixe : " . $campagne['montant'] . " FCFA.");
                            } else {
                                $paiementModel->recordDirectPaiement($userId, $campagneId, $cible, $montant);
                                $this->setFlash('success', "Le paiement de {$montant} FCFA pour la campagne '{$campagne['titre']}' a été enregistré.");
                            }
                        }
                    }
                }
            }
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('gerant/paiement', compact('apprenants', 'activeCampagnes', 'csrfToken'));
    }

    public function createCampagne() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $titre = $_POST['titre'] ?? '';
            $type = $_POST['type'] ?? ''; // 'anniversaire', 'deces', 'autre'
            $montant = $_POST['montant'] ?? '';
            $dateLimite = $_POST['date_limite'] ?? null;

            if (empty($titre) || empty($type)) {
                $this->setFlash('error', 'Veuillez renseigner le titre et le type de campagne.');
            } else {
                $campagneModel = new CampagneModel();
                try {
                    $campagneModel->createCampagne($titre, $type, $montant, $dateLimite);
                    $this->setFlash('success', "La campagne '{$titre}' a été créée et publiée avec succès.");
                    
                    // Générer une notification pour tous les apprenants
                    $apprenantModel = new ApprenantModel();
                    $apprenants = $apprenantModel->allApprenants();
                    $notifications = SessionManager::get('notifications') ?? [];
                    $notifId = count($notifications) > 0 ? max(array_column($notifications, 'id')) + 1 : 1;

                    foreach ($apprenants as $apprenant) {
                        $notifications[] = [
                            'id' => $notifId++,
                            'user_id' => $apprenant['id'],
                            'message' => "Nouvel événement créé : {$titre}. Participation requise.",
                            'date_envoi' => date('Y-m-d H:i:s'),
                            'lu' => false
                        ];
                    }
                    SessionManager::set('notifications', $notifications);

                    header("Location: /gerant/dashboard");
                    exit;
                } catch (\Exception $e) {
                    $this->setFlash('error', $e->getMessage());
                }
            }
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('gerant/campagne', compact('csrfToken'));
    }

    public function manageApprenants() {
        $apprenantModel = new ApprenantModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            // Gestion de l'ajout manuel d'un apprenant
            if (isset($_POST['action']) && $_POST['action'] === 'add') {
                $nom = $_POST['nom'] ?? '';
                $email = $_POST['email'] ?? '';
                $telephone = $_POST['telephone'] ?? '';
                $password = $_POST['password'] ?? 'password123'; // par défaut

                if (empty($nom) || empty($email)) {
                    $this->setFlash('error', 'Nom et Email sont requis.');
                } else {
                    $res = $apprenantModel->register($nom, $email, $telephone, $password, 'apprenant');
                    if ($res) {
                        $this->setFlash('success', "L'apprenant {$nom} a été ajouté avec succès.");
                    } else {
                        $this->setFlash('error', 'Cet email existe déjà.');
                    }
                }
            }

            // Gestion de l'import CSV
            if (isset($_POST['action']) && $_POST['action'] === 'import') {
                if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
                    $filePath = $_FILES['csv_file']['tmp_name'];
                    if (($handle = fopen($filePath, 'r')) !== false) {
                        $importedCount = 0;
                        $row = 0;
                        while (($data = fgetcsv($handle, 1000, ';')) !== false) { // support ";" ou ","
                            // si détection virgule
                            if (count($data) === 1 && strpos($data[0], ',') !== false) {
                                $data = explode(',', $data[0]);
                            }
                            $row++;
                            if ($row === 1 && (strtolower($data[0]) === 'nom' || strpos(strtolower($data[0]), 'email') !== false)) {
                                continue; // Ignorer l'entête
                            }
                            if (count($data) >= 2) {
                                $nom = trim($data[0]);
                                $email = trim($data[1]);
                                $telephone = isset($data[2]) ? trim($data[2]) : '';
                                
                                if (!empty($nom) && !empty($email)) {
                                    $res = $apprenantModel->register($nom, $email, $telephone, 'password123', 'apprenant');
                                    if ($res) {
                                        $importedCount++;
                                    }
                                }
                            }
                        }
                        fclose($handle);
                        $this->setFlash('success', "Importation réussie de {$importedCount} apprenants.");
                    } else {
                        $this->setFlash('error', "Impossible d'ouvrir le fichier CSV.");
                    }
                } else {
                    $this->setFlash('error', "Une erreur est survenue lors du téléversement du fichier.");
                }
            }
        }

        $apprenants = $apprenantModel->allApprenants();
        foreach ($apprenants as &$apprenant) {
            $apprenant['late_weeks'] = $apprenantModel->getLateWeeksCount($apprenant['id']);
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('gerant/apprenants', compact('apprenants', 'csrfToken'));
    }

    public function relances() {
        $apprenantModel = new ApprenantModel();
        $apprenants = $apprenantModel->allApprenants();
        $retardataires = [];

        foreach ($apprenants as $apprenant) {
            $lateCount = $apprenantModel->getLateWeeksCount($apprenant['id']);
            if ($lateCount > 0) {
                $apprenant['late_weeks'] = $lateCount;
                $retardataires[] = $apprenant;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $targetUserId = $_POST['user_id'] ?? 'all';

            $notifications = SessionManager::get('notifications') ?? [];
            $notifId = count($notifications) > 0 ? max(array_column($notifications, 'id')) + 1 : 1;
            $sentCount = 0;

            foreach ($retardataires as $retardataire) {
                if ($targetUserId === 'all' || (int)$targetUserId === (int)$retardataire['id']) {
                    $notifications[] = [
                        'id' => $notifId++,
                        'user_id' => $retardataire['id'],
                        'message' => "Relance de cotisation : Vous avez {$retardataire['late_weeks']} semaines de retard. Veuillez régulariser votre solde.",
                        'date_envoi' => date('Y-m-d H:i:s'),
                        'lu' => false
                    ];
                    $sentCount++;
                }
            }

            SessionManager::set('notifications', $notifications);
            $this->setFlash('success', "Relance envoyée avec succès à {$sentCount} apprenant(s).");
            header("Location: /gerant/relances");
            exit;
        }

        $csrfToken = $this->generateCsrfToken();
        $this->render('gerant/relances', compact('retardataires', 'csrfToken'));
    }
}
