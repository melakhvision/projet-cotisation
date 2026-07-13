<?php

namespace App\Core;

class SessionManager {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            // Sécurisation de la session
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
        }

        if (!isset($_SESSION['db'])) {
            self::seedDatabase();
        }
    }

    public static function get($key, $default = null) {
        return $_SESSION['db'][$key] ?? $default;
    }

    public static function set($key, $value) {
        $_SESSION['db'][$key] = $value;
    }

    public static function push($key, $value) {
        if (!isset($_SESSION['db'][$key])) {
            $_SESSION['db'][$key] = [];
        }
        $_SESSION['db'][$key][] = $value;
    }

    public static function delete($key) {
        unset($_SESSION['db'][$key]);
    }

    private static function seedDatabase() {
        $_SESSION['db'] = [
            'config' => [
                'montant_hebdo' => 500, // montant par défaut par semaine
                'semaines_total' => 40  // nombre total de semaines
            ],
            'users' => [
                [
                    'id' => 1,
                    'nom' => 'Genius Khalipha',
                    'email' => 'gerant@cotis.sn',
                    'telephone' => '+221 77 111 11 11',
                    'password' => password_hash('password123', PASSWORD_BCRYPT),
                    'role' => 'gerant',
                    'date_inscription' => '2026-06-01 10:00:00'
                ],
                [
                    'id' => 2,
                    'nom' => 'Coach Superviseur',
                    'email' => 'coach@cotis.sn',
                    'telephone' => '+221 77 222 22 22',
                    'password' => password_hash('password123', PASSWORD_BCRYPT),
                    'role' => 'coach',
                    'date_inscription' => '2026-06-01 10:00:00'
                ],
                [
                    'id' => 3,
                    'nom' => 'Ayta Gueye',
                    'email' => 'ayta@cotis.sn',
                    'telephone' => '+221 77 333 33 33',
                    'password' => password_hash('password123', PASSWORD_BCRYPT),
                    'role' => 'apprenant',
                    'date_inscription' => '2026-06-01 10:00:00'
                ],
                [
                    'id' => 4,
                    'nom' => 'Mouhamed Ba',
                    'email' => 'mouhamed@cotis.sn',
                    'telephone' => '+221 77 444 44 44',
                    'password' => password_hash('password123', PASSWORD_BCRYPT),
                    'role' => 'apprenant',
                    'date_inscription' => '2026-06-01 10:00:00'
                ],
                [
                    'id' => 5,
                    'nom' => 'Mame Fatou',
                    'email' => 'mame@cotis.sn',
                    'telephone' => '+221 77 555 55 55',
                    'password' => password_hash('password123', PASSWORD_BCRYPT),
                    'role' => 'apprenant',
                    'date_inscription' => '2026-06-01 10:00:00'
                ],
                [
                    'id' => 6,
                    'nom' => 'Mariama Ndour',
                    'email' => 'mariama@cotis.sn',
                    'telephone' => '+221 77 666 66 66',
                    'password' => password_hash('password123', PASSWORD_BCRYPT),
                    'role' => 'apprenant',
                    'date_inscription' => '2026-06-01 10:00:00'
                ]
            ],
            'campagnes' => [
                [
                    'id' => 1,
                    'titre' => 'Cotisations Hebdomadaires',
                    'type' => 'hebdomadaire',
                    'montant' => 500,
                    'date_limite' => null,
                    'date_creation' => '2026-06-01 00:00:00',
                    'active' => true
                ],
                [
                    'id' => 2,
                    'titre' => 'Anniversaire Juin',
                    'type' => 'anniversaire',
                    'montant' => 1000,
                    'date_limite' => '2026-06-30 23:59:59',
                    'date_creation' => '2026-06-20 00:00:00',
                    'active' => true
                ],
                [
                    'id' => 3,
                    'titre' => 'Cas social Décès parent',
                    'type' => 'deces',
                    'montant' => null, // montant libre
                    'date_limite' => '2026-07-20 23:59:59', // créé le 13 + 7 jours
                    'date_creation' => '2026-07-13 00:00:00',
                    'active' => true
                ]
            ],
            'paiements' => [
                // Ayta Gueye (ID 3) : Semaines 1, 2, 4, 5, 6 payées (S3 en retard)
                ['id' => 1, 'user_id' => 3, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 1, 'montant' => 500, 'date_paiement' => '2026-06-06 14:00:00'],
                ['id' => 2, 'user_id' => 3, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 2, 'montant' => 500, 'date_paiement' => '2026-06-13 10:30:00'],
                ['id' => 3, 'user_id' => 3, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 4, 'montant' => 500, 'date_paiement' => '2026-06-27 16:15:00'],
                ['id' => 4, 'user_id' => 3, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 5, 'montant' => 500, 'date_paiement' => '2026-07-04 11:00:00'],
                ['id' => 5, 'user_id' => 3, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 6, 'montant' => 500, 'date_paiement' => '2026-07-11 09:00:00'],
                
                // Mouhamed Ba (ID 4) : Semaines 1, 3, 4, 5 payées (S2, S6 en retard)
                ['id' => 6, 'user_id' => 4, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 1, 'montant' => 500, 'date_paiement' => '2026-06-06 15:00:00'],
                ['id' => 7, 'user_id' => 4, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 3, 'montant' => 500, 'date_paiement' => '2026-06-20 12:00:00'],
                ['id' => 8, 'user_id' => 4, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 4, 'montant' => 500, 'date_paiement' => '2026-06-27 18:00:00'],
                ['id' => 9, 'user_id' => 4, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 5, 'montant' => 500, 'date_paiement' => '2026-07-04 14:30:00'],
                
                // Mame Fatou (ID 5) : S1, S2, S3, S5, S6 payées (S4 en retard)
                ['id' => 10, 'user_id' => 5, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 1, 'montant' => 500, 'date_paiement' => '2026-06-06 09:30:00'],
                ['id' => 11, 'user_id' => 5, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 2, 'montant' => 500, 'date_paiement' => '2026-06-13 11:20:00'],
                ['id' => 12, 'user_id' => 5, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 3, 'montant' => 500, 'date_paiement' => '2026-06-20 15:45:00'],
                ['id' => 13, 'user_id' => 5, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 5, 'montant' => 500, 'date_paiement' => '2026-07-04 10:10:00'],
                ['id' => 14, 'user_id' => 5, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 6, 'montant' => 500, 'date_paiement' => '2026-07-11 17:00:00'],
                
                // Mariama Ndour (ID 6) : S2, S3, S4, S5, S6 payées (S1 en retard)
                ['id' => 15, 'user_id' => 6, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 2, 'montant' => 500, 'date_paiement' => '2026-06-13 13:00:00'],
                ['id' => 16, 'user_id' => 6, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 3, 'montant' => 500, 'date_paiement' => '2026-06-20 14:00:00'],
                ['id' => 17, 'user_id' => 6, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 4, 'montant' => 500, 'date_paiement' => '2026-06-27 10:00:00'],
                ['id' => 18, 'user_id' => 6, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 5, 'montant' => 500, 'date_paiement' => '2026-07-04 11:30:00'],
                ['id' => 19, 'user_id' => 6, 'campagne_id' => 1, 'type_cible' => 'semaine', 'semaine_no' => 6, 'montant' => 500, 'date_paiement' => '2026-07-11 16:30:00'],
                
                // Cotisations anniversaires
                ['id' => 20, 'user_id' => 3, 'campagne_id' => 2, 'type_cible' => 'anniversaire', 'semaine_no' => null, 'montant' => 1000, 'date_paiement' => '2026-06-25 12:00:00']
            ],
            'notifications' => [
                ['id' => 1, 'user_id' => 3, 'message' => 'Rappel : cotisation anniversaire due avant le 30/07', 'date_envoi' => '2026-07-13 01:00:00', 'lu' => false],
                ['id' => 2, 'user_id' => 4, 'message' => 'Alerte : Vous avez 2 semaines de retard sur vos cotisations hebdomadaires.', 'date_envoi' => '2026-07-13 02:00:00', 'lu' => false],
                ['id' => 3, 'user_id' => 5, 'message' => 'Nouvel événement créé : Décès parent d\'apprenant. Don libre de soutien requis.', 'date_envoi' => '2026-07-13 02:15:00', 'lu' => false]
            ]
        ];
    }
}
