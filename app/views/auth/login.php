<?php
// Vue de connexion
$title = 'Connexion';
$activePage = 'login';
$pageLabel = 'Connexion';
?>

<h1>Connexion</h1>
<p class="subtitle">Accédez à votre espace de cotisation.</p>

<form action="/login" method="POST" class="card">
    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="nom@exemple.com" required>

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" placeholder="••••••••" required>

    <button type="submit" class="btn btn-amber">Se connecter</button>
</form>

<a href="/inscription" class="link-muted">Pas encore de compte ? S'inscrire</a>
