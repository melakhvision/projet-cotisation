<?php
$title = 'Nouveau paiement';
$activePage = 'gerant-paiement';
$pageLabel = 'Nouveau paiement';
?>

<h1>Enregistrer un paiement</h1>
<p class="subtitle">Saisie manuelle après réception des fonds.</p>

<form action="/gerant/paiements/create" method="POST" class="card">
    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">
    <input type="hidden" name="cible" id="cible_hidden" value="semaine">
    <input type="hidden" name="campagne_id" id="campagne_id_hidden" value="1">

    <label for="user_id">Apprenant</label>
    <select name="user_id" id="user_id" required>
        <option value="">-- Choisir un apprenant --</option>
        <?php foreach ($apprenants as $apprenant): ?>
            <option value="<?= $apprenant['id'] ?>"><?= $this->e($apprenant['nom']) ?> (<?= $this->e($apprenant['email']) ?>)</option>
        <?php endforeach; ?>
    </select>

    <label for="montant">Montant reçu (FCFA)</label>
    <input type="number" id="montant" name="montant" placeholder="2500" min="1" required>

    <label for="cible_select">Cibler</label>
    <select id="cible_select" onchange="updateCible()" style="margin-bottom:14px;">
        <option value="semaine|1">Semaines (Ventilation Auto)</option>
        <?php foreach ($activeCampagnes as $c): ?>
            <?php if ($c['type'] !== 'hebdomadaire'): ?>
                <option value="<?= $this->e($c['type']) ?>|<?= $c['id'] ?>"><?= $this->e($c['titre']) ?> (<?= $c['type'] === 'anniversaire' ? 'Fixe : ' . $c['montant'] . ' F' : 'Don libre' ?>)</option>
            <?php endif; ?>
        <?php endforeach; ?>
    </select>

    <div class="banner banner-green" id="ventilation-info">
        ✔ Ventilation auto : le montant validera automatiquement les semaines consécutives non payées (500 FCFA/semaine).
    </div>

    <button type="submit" class="btn btn-amber">Confirmer le paiement</button>
</form>

<script>
function updateCible() {
    var select = document.getElementById('cible_select');
    var val = select.value.split('|');
    var type = val[0];
    var id = val[1];

    document.getElementById('cible_hidden').value = type;
    document.getElementById('campagne_id_hidden').value = id;

    var info = document.getElementById('ventilation-info');
    if (type === 'semaine') {
        info.className = 'banner banner-green';
        info.innerText = '✔ Ventilation auto : le montant validera automatiquement les semaines consécutives non payées (500 FCFA/semaine).';
    } else if (type === 'anniversaire') {
        info.className = 'banner banner-green';
        info.innerText = '🎂 Cotisation anniversaire : participation au montant fixe demandé.';
    } else if (type === 'deces') {
        info.className = 'banner banner-green';
        info.innerText = '🕊️ Cas social (Décès) : participation libre selon la volonté et les moyens.';
    } else {
        info.className = 'banner banner-green';
        info.innerText = '📦 Autre événement : participation à la campagne.';
    }
}
</script>
