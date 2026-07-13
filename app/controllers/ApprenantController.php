<?php

namespace App\Controllers;

use App\Models\ApprenantModel;
use App\Models\PaiementModel;
use App\Core\SessionManager;

class ApprenantController extends BaseController {

    public function dashboard() {
        $user = $_SESSION['user'];
        $apprenantModel = new ApprenantModel();
        $paiementModel = new PaiementModel();

        $currentWeek = $apprenantModel->getCurrentWeek();
        $weekStatus = $apprenantModel->getWeekStatus($user['id'], $currentWeek);

        // Récupérer et marquer comme lues les notifications de l'utilisateur
        $allNotifications = SessionManager::get('notifications') ?? [];
        $notifications = [];
        foreach ($allNotifications as &$notif) {
            if ((int)$notif['user_id'] === (int)$user['id']) {
                $notifications[] = $notif;
                $notif['lu'] = true; // marquer lue lors de l'affichage
            }
        }
        SessionManager::set('notifications', $allNotifications);

        // Historique des transactions de l'apprenant
        $historique = $paiementModel->getPaiementsByApprenant($user['id']);

        $this->render('apprenant/dashboard', compact('user', 'currentWeek', 'weekStatus', 'notifications', 'historique'));
    }
}
