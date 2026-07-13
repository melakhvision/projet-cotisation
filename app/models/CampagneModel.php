<?php

namespace App\Models;

class CampagneModel extends BaseModel {
    public function allCampagnes() {
        $this->autoCloseDecesCampagnes();
        return $this->getDb('campagnes') ?? [];
    }

    public function findById($id) {
        $this->autoCloseDecesCampagnes();
        $campagnes = $this->getDb('campagnes') ?? [];
        foreach ($campagnes as $c) {
            if ((int)$c['id'] === (int)$id) {
                return $c;
            }
        }
        return null;
    }

    public function getActiveCampagnes() {
        $this->autoCloseDecesCampagnes();
        $campagnes = $this->getDb('campagnes') ?? [];
        $active = [];
        foreach ($campagnes as $c) {
            if ($c['active']) {
                $active[] = $c;
            }
        }
        return $active;
    }

    public function createCampagne($titre, $type, $montant = null, $dateLimite = null) {
        $campagnes = $this->getDb('campagnes') ?? [];
        $id = count($campagnes) > 0 ? max(array_column($campagnes, 'id')) + 1 : 1;

        if ($type === 'anniversaire') {
            // Restriction : programmation uniquement durant la dernière semaine du mois
            if (!$this->isLastWeekOfMonth()) {
                throw new \Exception("Une campagne d'anniversaire ne peut être programmée que durant la dernière semaine du mois.");
            }
        }

        if ($type === 'deces') {
            // Clôture stricte après 7 jours
            $dateLimite = date('Y-m-d 23:59:59', time() + 7 * 86400);
        }

        $newCampagne = [
            'id' => $id,
            'titre' => $titre,
            'type' => $type,
            'montant' => $montant ? (float)$montant : null,
            'date_limite' => $dateLimite,
            'date_creation' => date('Y-m-d H:i:s'),
            'active' => true
        ];

        $campagnes[] = $newCampagne;
        $this->setDb('campagnes', $campagnes);
        return $newCampagne;
    }

    private function isLastWeekOfMonth() {
        $today = time();
        $lastDayOfMonth = strtotime('last day of this month 23:59:59');
        $diff = $lastDayOfMonth - $today;
        return $diff <= 7 * 86400; // Moins de 7 jours restant dans le mois
    }

    public function autoCloseDecesCampagnes() {
        $campagnes = $this->getDb('campagnes') ?? [];
        $changed = false;
        foreach ($campagnes as &$c) {
            if ($c['type'] === 'deces' && $c['active'] && !empty($c['date_limite'])) {
                if (time() >= strtotime($c['date_limite'])) {
                    $c['active'] = false;
                    $changed = true;
                }
            }
        }
        if ($changed) {
            $this->setDb('campagnes', $campagnes);
        }
    }
}
