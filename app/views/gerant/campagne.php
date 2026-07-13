<?php
$title = 'Nouvelle campagne';
$activePage = 'gerant-campagne';
$pageLabel = 'Nouvelle campagne';
?>

<h1>Créer une campagne ponctuelle</h1>
<p class="subtitle">Choisissez le type d'événement.</p>

<form action="/gerant/campagnes/create" method="POST" class="card">
    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">

    <label for="titre">Titre de l'événement</label>
    <input type="text" id="titre" name="titre" placeholder="Ex: Anniversaire Juillet 2026, Matériel de classe..." required>

    <label for="type">Type de campagne</label>
    <select id="type" name="type" onchange="toggleCampagneFields()" required style="margin-bottom:14px;">
        <option value="anniversaire">🎂 Anniversaire — montant fixe</option>
        <option value="deces">🕊️ Décès — montant libre, 7 jours</option>
        <option value="autre">📦 Autre événement</option>
    </select>

    <div id="montant-group">
        <label for="montant">Montant par apprenant (FCFA)</label>
        <input type="number" id="montant" name="montant" placeholder="1 000" min="1">
    </div>

    <div id="date-group">
        <label for="date_limite">Date limite</label>
        <input type="date" id="date_limite" name="date_limite">
    </div>

    <div class="banner banner-green" id="campagne-info">
        🎂 Les campagnes d'anniversaires ne peuvent être créées que durant la dernière semaine de chaque mois.
    </div>

    <button type="submit" class="btn btn-amber">Publier la campagne</button>
</form>

<script>
function toggleCampagneFields() {
    var type = document.getElementById('type').value;
    var mtGroup = document.getElementById('montant-group');
    var dtGroup = document.getElementById('date-group');
    var info = document.getElementById('campagne-info');

    if (type === 'deces') {
        mtGroup.style.display = 'none';
        dtGroup.style.display = 'none';
        info.className = 'banner banner-red';
        info.innerText = '🕊️ Cas social (Décès) : Contribution libre pour chaque apprenant. Date limite automatiquement fixée à +7 jours à compter de la création.';
    } else if (type === 'anniversaire') {
        mtGroup.style.display = 'block';
        dtGroup.style.display = 'block';
        info.className = 'banner banner-green';
        info.innerText = '🎂 Anniversaire : Montant fixe obligatoire. Programmation possible uniquement durant la dernière semaine du mois.';
    } else {
        mtGroup.style.display = 'block';
        dtGroup.style.display = 'block';
        info.className = 'banner banner-green';
        info.innerText = '📦 Autre : Définissez librement un montant de participation ainsi qu\'une date de fin.';
    }
}
toggleCampagneFields();
</script>
