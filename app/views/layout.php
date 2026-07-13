<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotisations — <?= $this->e($title ?? '') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<?php
$activePage = $activePage ?? '';
$user = $_SESSION['user'] ?? null;
?>

<nav class="demo-nav">
    <?php if (!$user): ?>
        <span class="tag">Démo</span>
        <a href="/login" class="<?= $activePage === 'login' ? 'active' : '' ?>">Connexion</a>
        <a href="/inscription" class="<?= $activePage === 'inscription' ? 'active' : '' ?>">Inscription</a>
    <?php else: ?>
        <span class="tag"><?= ucfirst($user['role']) ?></span>
        <a href="/accueil">← Accueil</a>
        <?php if ($user['role'] === 'gerant'): ?>
            <a href="/gerant/dashboard" class="<?= $activePage === 'gerant-dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="/gerant/paiements/create" class="<?= $activePage === 'gerant-paiement' ? 'active' : '' ?>">Paiement</a>
            <a href="/gerant/campagnes/create" class="<?= $activePage === 'gerant-campagne' ? 'active' : '' ?>">Campagne</a>
            <a href="/gerant/apprenants" class="<?= $activePage === 'gerant-apprenants' ? 'active' : '' ?>">Apprenants</a>
            <a href="/gerant/relances" class="<?= $activePage === 'gerant-relances' ? 'active' : '' ?>">Relances</a>
        <?php elseif ($user['role'] === 'apprenant'): ?>
            <a href="/apprenant/dashboard" class="<?= $activePage === 'apprenant-dashboard' ? 'active' : '' ?>">Mon espace</a>
        <?php elseif ($user['role'] === 'coach'): ?>
            <a href="/coach/dashboard" class="<?= $activePage === 'coach-dashboard' ? 'active' : '' ?>">Vue d'ensemble</a>
        <?php endif; ?>
        <a href="/logout">Déconnexion</a>
    <?php endif; ?>
</nav>

<header class="app">
    <span class="brand">💰 Cotisations</span>
    <span class="page-label"><?= $this->e($pageLabel ?? '') ?></span>
</header>

<main class="<?= $mainClass ?? '' ?>">
    <?php if ($successMsg = $this->getFlash('success')): ?>
        <div class="banner banner-green">
            ✔ <?= $this->e($successMsg) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMsg = $this->getFlash('error')): ?>
        <div class="banner banner-red">
            ✕ <?= $this->e($errorMsg) ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>

</body>
</html>
