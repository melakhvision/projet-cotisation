<?php

namespace App\Models;

class PaiementModel extends BaseModel {
    public function allPaiements() {
        return $this->getDb('paiements') ?? [];
    }

    public function getPaiementsByApprenant($userId) {
        $paiements = $this->allPaiements();
        $userPaiements = [];
        foreach ($paiements as $p) {
            if ((int)$p['user_id'] === (int)$userId) {
                $userPaiements[] = $p;
            }
        }
        // Trier par date de paiement décroissante
        usort($userPaiements, function($a, $b) {
            return strcmp($b['date_paiement'], $a['date_paiement']);
        });
        return $userPaiements;
    }

    public function recordDirectPaiement($userId, $campagneId, $typeCible, $montant, $semaineNo = null, $datePaiement = null) {
        $paiements = $this->getDb('paiements') ?? [];
        $id = count($paiements) > 0 ? max(array_column($paiements, 'id')) + 1 : 1;

        $newPaiement = [
            'id' => $id,
            'user_id' => (int)$userId,
            'campagne_id' => (int)$campagneId,
            'type_cible' => $typeCible,
            'semaine_no' => $semaineNo ? (int)$semaineNo : null,
            'montant' => (float)$montant,
            'date_paiement' => $datePaiement ? $datePaiement : date('Y-m-d H:i:s')
        ];

        $paiements[] = $newPaiement;
        $this->setDb('paiements', $paiements);
        return $newPaiement;
    }

    // Ventilation automatique chronologique
    public function ventilerPaiementHebdo($userId, $montantGlobal, $datePaiement = null) {
        $apprenantModel = new ApprenantModel();
        $config = $this->getDb('config');
        $montantHebdo = $config['montant_hebdo'] ?? 500;
        $totalSemaines = $config['semaines_total'] ?? 40;

        $montantRestant = (float)$montantGlobal;
        $semainesValidees = [];

        // Recherche séquentielle des semaines non payées de 1 à 40
        for ($w = 1; $w <= $totalSemaines; $w++) {
            if ($montantRestant < $montantHebdo) {
                break;
            }

            $status = $apprenantModel->getWeekStatus($userId, $w);
            if ($status !== 'paid') {
                // Enregistrement du paiement de la semaine w
                $this->recordDirectPaiement($userId, 1, 'semaine', $montantHebdo, $w, $datePaiement);
                $semainesValidees[] = $w;
                $montantRestant -= $montantHebdo;
            }
        }

        return [
            'semaines_validees' => $semainesValidees,
            'reliquat' => $montantRestant
        ];
    }

    public function getTresorerieTotale() {
        $paiements = $this->allPaiements();
        $total = 0;
        foreach ($paiements as $p) {
            $total += $p['montant'];
        }
        return $total;
    }

    public function getTresorerieCeMois() {
        $paiements = $this->allPaiements();
        $total = 0;
        $thisMonth = date('Y-m');
        foreach ($paiements as $p) {
            if (strpos($p['date_paiement'], $thisMonth) === 0) {
                $total += $p['montant'];
            }
        }
        return $total;
    }

    public function getRecentTransactions($limit = 10) {
        $paiements = $this->allPaiements();
        $apprenantModel = new ApprenantModel();
        $campagneModel = new CampagneModel();

        // Trier par date décroissante
        usort($paiements, function($a, $b) {
            return strcmp($b['date_paiement'], $a['date_paiement']);
        });

        $recent = [];
        $count = 0;
        foreach ($paiements as $p) {
            if ($count >= $limit) break;
            $user = $apprenantModel->findById($p['user_id']);
            $campagne = $campagneModel->findById($p['campagne_id']);

            $recent[] = [
                'user_nom' => $user ? $user['nom'] : 'Utilisateur inconnu',
                'campagne_titre' => $campagne ? $campagne['titre'] : 'Cotisation',
                'semaine_no' => $p['semaine_no'],
                'montant' => $p['montant'],
                'type_cible' => $p['type_cible'],
                'date_paiement' => $p['date_paiement']
            ];
            $count++;
        }
        return $recent;
    }

    public function getTauxRecouvrement() {
        $apprenantModel = new ApprenantModel();
        $apprenantsCount = $apprenantModel->countApprenants();
        if ($apprenantsCount === 0) return 100;

        $currentWeek = $apprenantModel->getCurrentWeek();
        $totalSemainesExigibles = $apprenantsCount * $currentWeek;

        $paiements = $this->allPaiements();
        $semainesPayees = 0;
        foreach ($paiements as $p) {
            if ($p['type_cible'] === 'semaine' && (int)$p['semaine_no'] <= $currentWeek) {
                $semainesPayees++;
            }
        }

        if ($totalSemainesExigibles === 0) return 100;
        return round(($semainesPayees / $totalSemainesExigibles) * 100);
    }
}
