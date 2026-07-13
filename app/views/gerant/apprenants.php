<?php
$title = 'Apprenants';
$activePage = 'gerant-apprenants';
$pageLabel = 'Gestion des apprenants';
?>

<div class="top-row">
    <h1 style="margin:0;"><?= count($apprenants) ?> apprenants</h1>
    <button class="btn btn-navy" style="width:auto; padding:8px 14px;" onclick="toggleAddForm()">+ Ajouter</button>
</div>
<p class="subtitle">&nbsp;</p>

<!-- Formulaire d'ajout manuel caché -->
<form id="add-form" action="/gerant/apprenants" method="POST" class="card" style="display:none; margin-bottom:20px;">
    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">
    <input type="hidden" name="action" value="add">

    <label for="nom">Nom complet</label>
    <input type="text" id="nom" name="nom" placeholder="Fatou Ndao" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="fatou@mail.com" required>

    <label for="telephone">Téléphone</label>
    <input type="tel" id="telephone" name="telephone" placeholder="+221 77 000 00 00">

    <label for="password">Mot de passe (par défaut : password123)</label>
    <input type="password" id="password" name="password" value="password123">

    <button type="submit" class="btn btn-amber">Enregistrer l'apprenant</button>
</form>

<!-- Bouton d'importation CSV masqué, déclenché au clic sur la boîte pointillée -->
<form action="/gerant/apprenants" method="POST" enctype="multipart/form-data" class="card" style="border-style:dashed; text-align:center; color:var(--muted); font-size:12px; cursor:pointer; padding:15px;" onclick="triggerCsvSelect()">
    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">
    <input type="hidden" name="action" value="import">
    <input type="file" id="csv_file" name="csv_file" accept=".csv" style="display:none;" onchange="this.form.submit()">
    📄 Importer un fichier Excel / CSV (séparateur point-virgule ou virgule)
</form>

<div class="card">
    <?php foreach ($apprenants as $apprenant): ?>
        <?php
        $names = explode(' ', trim($apprenant['nom']));
        $initials = '';
        foreach ($names as $n) {
            $initials .= strtoupper(substr($n, 0, 1));
        }
        $initials = substr($initials, 0, 2);
        ?>
        <div class="list-row">
            <div class="avatar"><?= $this->e($initials) ?></div>
            <div>
                <div class="name"><?= $this->e($apprenant['nom']) ?></div>
                <?php if ($apprenant['late_weeks'] > 0): ?>
                    <div class="meta" style="color:var(--red); font-weight:700;"><?= $apprenant['late_weeks'] ?> semaine(s) de retard</div>
                <?php else: ?>
                    <div class="meta" style="color:var(--green); font-weight:700;">À jour</div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
function toggleAddForm() {
    var form = document.getElementById('add-form');
    if (form.style.display === 'none') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}
function triggerCsvSelect() {
    document.getElementById('csv_file').click();
}
</script>
