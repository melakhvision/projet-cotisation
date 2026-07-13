<?php

namespace App\Controllers;

use App\Models\PaiementModel;
use App\Models\ApprenantModel;

class CoachController extends BaseController {

    public function dashboard() {
        $paiementModel = new PaiementModel();

        // Gérer l'exportation CSV
        if (isset($_GET['action']) && $_GET['action'] === 'export') {
            $this->exportCsv();
            return;
        }

        $totalRecolte = $paiementModel->getTresorerieTotale();
        $tauxRecouvrement = $paiementModel->getTauxRecouvrement();
        $recentTransactions = $paiementModel->getRecentTransactions(15);

        $this->render('coach/dashboard', compact('totalRecolte', 'tauxRecouvrement', 'recentTransactions'));
    }

    private function exportCsv() {
        $paiementModel = new PaiementModel();
        $apprenantModel = new ApprenantModel();
        $paiements = $paiementModel->allPaiements();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=rapport_cotisations_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        
        // Entête UTF-8 BOM pour la compatibilité Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID Paiement', 'Apprenant', 'Email', 'Type', 'Semaine/Campagne', 'Montant (FCFA)', 'Date de Paiement'], ';');

        foreach ($paiements as $p) {
            $user = $apprenantModel->findById($p['user_id']);
            $nom = $user ? $user['nom'] : 'Inconnu';
            $email = $user ? $user['email'] : 'Inconnu';
            
            $detail = '';
            if ($p['type_cible'] === 'semaine') {
                $detail = 'Semaine ' . $p['semaine_no'];
            } else {
                $detail = 'Campagne (ID ' . $p['campagne_id'] . ')';
            }

            fputcsv($output, [
                $p['id'],
                $nom,
                $email,
                ucfirst($p['type_cible']),
                $detail,
                $p['montant'],
                $p['date_paiement']
            ], ';');
        }

        fclose($output);
        exit;
    }
}
