# Test de l'application de Gestion des Cotisations

Le backend MVC dynamique a été entièrement implémenté.

L'installation de PHP et autres est obligatoire.

1. Excuter les commandes suivantes pour commencer

```bash

# Mise à jour des paquets existants
sudo apt update && sudo apt upgrade -y

# Ajout du dépôt de confiance pour PHP (PPA Ondřej Surý)
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Installation de PHP 8.2 et des extensions courantes nécessairess
sudo apt install -y php8.2 php8.2-cli php8.2-common php8.2-mbstring php8.2-xml

# Lancer ensuite le serveur de test depuis le dossier du projet dans projet-cotisation :
php -S localhost:8000 -t public

```

Le serveur local PHP est en cours d'exécution sur **[http://localhost:8000](http://localhost:8000)**.

Voici le guide pour tester et valider l'ensemble des scénarios décrits dans le cahier des charges.

---

## 1. Identifiants de connexion (Mot de passe : `password123`)

Pour vous connecter, utilisez l'un des comptes pré-remplis en session :

| Rôle          | Email               | Nom complet       | Objectif du test                                     |
| :------------ | :------------------ | :---------------- | :--------------------------------------------------- |
| **Gérant**    | `gerant@cotis.sn`   | Genius Khalipha   | Gérer les paiements, campagnes, apprenants, relances |
| **Coach**     | `coach@cotis.sn`    | Coach Superviseur | Auditer la trésorerie et exporter le rapport CSV     |
| **Apprenant** | `ayta@cotis.sn`     | Ayta Gueye        | Consulter son espace, son statut et ses relances     |
| **Apprenant** | `mouhamed@cotis.sn` | Mouhamed Ba       | Voir ses retards et son historique                   |

---

## 2. Scénarios de vérification pas à pas

### Étape A : Connexion et Rôles

1. Ouvrez votre navigateur sur [http://localhost:8000](http://localhost:8000).
2. Connectez-vous avec `gerant@cotis.sn` / `password123`. Vous devez être redirigé vers le Dashboard Gérant.
3. Observez la matrice des cotisations de la semaine 1 à 6 (Ayta Gueye, Mouhamed Ba, etc.) avec les indicateurs dynamiques (Collecté ce mois, Apprenants en retard).

### Étape B : Ventilation Automatique (Gérant)

1. Allez sur l'onglet **Paiement** (ou via `/gerant/paiements/create`).
2. Sélectionnez l'apprenant **Mouhamed Ba** (qui a la semaine 2 et la semaine 6 non payées).
3. Entrez un montant de **1500 FCFA** et ciblez **Semaines (Ventilation Auto)**.
4. Cliquez sur **Confirmer le paiement**.
5. **Résultat attendu :** Un message de succès s'affiche indiquant que 1500 FCFA ont validé 3 semaines. Les semaines 2 et 6 (précédemment en retard) et la semaine 7 passent au statut payé (✓) sur le dashboard.

### Étape C : Création de Campagne (Gérant)

1. Accédez à l'onglet **Campagne** (ou via `/gerant/campagnes/create`).
2. Créez une campagne de type **🕊️ Décès**. Entrez le titre "Soutien Décès Parent". Remarquez que les champs montant et date limite se masquent (car le montant est libre et la date limite est calculée à J+7 automatiquement).
3. Cliquez sur **Publier la campagne**.
4. Connectez-vous ensuite en tant qu'apprenant (ex: `ayta@cotis.sn` / `password123`). Vous devriez voir une alerte de notification concernant ce nouvel événement sur votre espace apprenant.

### Étape D : Importation de fichiers CSV (Gérant)

1. Accédez à l'onglet **Apprenants** (ou via `/gerant/apprenants`).
2. Cliquez sur la zone en pointillés **📄 Importer un fichier Excel / CSV**.
3. Sélectionnez un fichier `.csv` structuré comme suit :
   ```csv
   Nom;Email;Telephone
   Ousmane Diop;ousmane@cotis.sn;+221778889900
   Fatima Sy;fatima@cotis.sn;+221779990011
   ```
4. Le formulaire se soumettra automatiquement au choix du fichier.
5. **Résultat attendu :** Les nouveaux apprenants s'ajoutent à la liste et à la matrice de suivi générale.

### Étape E : Relance des retardataires (Gérant)

1. Allez dans l'onglet **Relances** (ou via `/gerant/relances`).
2. Cliquez sur le bouton **Relancer** en face de l'apprenant **Mariama Ndour**.
3. Connectez-vous avec le compte de Mariama (`mariama@cotis.sn` / `password123`).
4. **Résultat attendu :** Une alerte de relance rouge s'affiche sur son tableau de bord : _"Relance de cotisation : Vous avez X semaines de retard. Veuillez régulariser votre solde."_

### Étape F : Supervision & Export CSV (Coach)

1. Connectez-vous en tant que coach (`coach@cotis.sn` / `password123`).
2. Vérifiez que la vue est en lecture seule, affichant la trésorerie globale et le taux de recouvrement de la classe.
3. Cliquez sur **Exporter le rapport**. Un fichier CSV se télécharge instantanément sur votre ordinateur contenant le grand livre comptable.
