<?php

namespace App\Models;

class ApprenantModel extends BaseModel {
    private $startDate = '2026-06-01'; // Date de début du cours (lundi)

    public function authenticate($email, $password) {
        $users = $this->getDb('users') ?? [];
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                if (password_verify($password, $user['password'])) {
                    return $user;
                }
            }
        }
        return false;
    }

    public function register($nom, $email, $telephone, $password, $role = 'apprenant') {
        $users = $this->getDb('users') ?? [];
        
        // Vérifier si l'email existe déjà
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return false;
            }
        }

        $id = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;
        $newUser = [
            'id' => $id,
            'nom' => $nom,
            'email' => $email,
            'telephone' => $telephone,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => $role,
            'date_inscription' => date('Y-m-d H:i:s')
        ];

        $users[] = $newUser;
        $this->setDb('users', $users);
        return $newUser;
    }

    public function allApprenants() {
        $users = $this->getDb('users') ?? [];
        $apprenants = [];
        foreach ($users as $user) {
            if ($user['role'] === 'apprenant') {
                $apprenants[] = $user;
            }
        }
        return $apprenants;
    }

    public function countApprenants() {
        return count($this->allApprenants());
    }

    public function findById($id) {
        $users = $this->getDb('users') ?? [];
        foreach ($users as $user) {
            if ((int)$user['id'] === (int)$id) {
                return $user;
            }
        }
        return null;
    }

    // Calcule le numéro de la semaine active en cours (de 1 à 40)
    public function getCurrentWeek() {
        $start = strtotime($this->startDate);
        $now = time();
        $diff = $now - $start;
        $weeks = ceil($diff / (60 * 60 * 24 * 7));
        if ($weeks < 1) return 1;
        if ($weeks > 40) return 40;
        return $weeks;
    }

    // Récupère la date limite (samedi 00:00) pour une semaine donnée
    public function getWeekDeadline($weekNo) {
        $start = strtotime($this->startDate);
        // Le samedi de la semaine w est start + (w - 1) semaines + 5 jours
        return $start + ($weekNo - 1) * 7 * 86400 + 5 * 86400;
    }

    // Vérifie le statut d'un apprenant pour une semaine donnée : 'paid', 'late', ou 'unpaid'
    public function getWeekStatus($userId, $weekNo) {
        $paiements = $this->getDb('paiements') ?? [];
        
        // Vérifie s'il existe un paiement hebdomadaire validant cette semaine
        foreach ($paiements as $p) {
            if ((int)$p['user_id'] === (int)$userId && 
                $p['type_cible'] === 'semaine' && 
                (int)$p['semaine_no'] === (int)$weekNo) {
                return 'paid';
            }
        }

        // Si non payé, vérifier si la date limite (samedi 00:00) est dépassée
        $deadline = $this->getWeekDeadline($weekNo);
        if (time() >= $deadline) {
            return 'late';
        }

        return 'unpaid';
    }

    // Obtient le nombre total de semaines en retard pour un apprenant
    public function getLateWeeksCount($userId) {
        $currentWeek = $this->getCurrentWeek();
        $lateCount = 0;
        for ($w = 1; $w <= $currentWeek; $w++) {
            if ($this->getWeekStatus($userId, $w) === 'late') {
                $lateCount++;
            }
        }
        return $lateCount;
    }
}
