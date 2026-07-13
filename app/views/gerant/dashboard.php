<?php
$title = 'Dashboard Gérant';
$activePage = 'gerant-dashboard';
$pageLabel = 'Tableau de bord — Gérant';
$mainClass = 'wide';

$maxWeek = max(6, $currentWeek);
?>

<h1>Suivi hebdomadaire</h1>
<p class="subtitle">Semaines 1 à <?= $maxWeek ?> / 40 · Vert = payé, Rouge = retard</p>

<div class="grid-weeks" style="grid-template-columns: 90px repeat(<?= $maxWeek ?>, 1fr);">
    <div></div>
    <?php for ($w = 1; $w <= $maxWeek; $w++): ?>
        <div class="head">S<?= $w ?></div>
    <?php endfor; ?>

    <?php foreach ($apprenants as $apprenant): ?>
        <div class="name"><?= $this->e($apprenant['nom']) ?></div>
        <?php for ($w = 1; $w <= $maxWeek; $w++): ?>
            <?php 
            $status = (new \App\Models\ApprenantModel())->getWeekStatus($apprenant['id'], $w);
            if ($status === 'paid'): 
            ?>
                <div class="cell cell-paid" title="Semaine <?= $w ?> : Payée">✓</div>
            <?php elseif ($status === 'late'): ?>
                <div class="cell cell-late" title="Semaine <?= $w ?> : En retard">✕</div>
            <?php else: ?>
                <div class="cell" style="background:var(--line); color:var(--muted);" title="Semaine <?= $w ?> : Non due / En attente">-</div>
            <?php endif; ?>
        <?php endfor; ?>
    <?php endforeach; ?>
</div>

<div class="stat-row">
    <div class="stat">
        <div class="label">Collecté ce mois</div>
        <div class="value value-green"><?= number_format($collecteMois, 0, ',', ' ') ?> FCFA</div>
    </div>
    <div class="stat">
        <div class="label">En retard</div>
        <div class="value value-red"><?= $retardatairesCount ?> apprenant(s)</div>
    </div>
</div>

<div style="display:flex; gap:10px; margin-top:20px;">
    <a href="/gerant/paiements/create" style="flex:1;"><button class="btn btn-amber">Enregistrer un paiement</button></a>
    <a href="/gerant/campagnes/create" style="flex:1;"><button class="btn btn-navy">Créer une campagne</button></a>
</div>
