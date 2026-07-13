<?php
// Vue d'inscription
$title = 'Inscription';
$activePage = 'inscription';
$pageLabel = 'Inscription';
?>

<h1>Créer mon compte</h1>
<p class="subtitle">Rejoignez la classe et suivez vos cotisations.</p>

<form action="/inscription" method="POST" class="card">
    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">

    <label for="nom">Nom complet</label>
    <input type="text" id="nom" name="nom" placeholder="Fatou Ndao" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="fatou@mail.com" required>

    <label for="telephone">Téléphone</label>
    <input type="tel" id="telephone" name="telephone" placeholder="+221 77 000 00 00">

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" placeholder="••••••••" required>

    <button type="submit" class="btn btn-amber">S'inscrire</button>
</form>

<a href="/login" class="link-muted">J'ai déjà un compte → Se connecter</a>
