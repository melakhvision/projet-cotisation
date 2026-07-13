<?php
$title = 'Mon espace';
$activePage = 'apprenant-dashboard';
$pageLabel = 'Mon espace';
?>

<h1>Bonjour <?= $this->e($user['nom']) ?> 👋</h1>
<p class="subtitle">&nbsp;</p>

<div class="card" style="background:var(--navy); color:#fff; border:none; margin-bottom:16px;">
    <div style="font-size:10px; font-weight:700; text-transform:uppercase; opacity:0.8;">Statut cette semaine</div>
    <?php if ($weekStatus === 'paid'): ?>
        <div style="font-size:20px; font-weight:800; color:var(--amber); margin-top:4px;">✔ Payée</div>
    <?php else: ?>
        <div style="font-size:20px; font-weight:800; color:var(--red); margin-top:4px;">✕ En retard (Semaine <?= $currentWeek ?>)</div>
    <?php endif; ?>
</div>

<?php if (!empty($notifications)): ?>
    <?php foreach ($notifications as $notif): ?>
        <div class="banner banner-red">
            ⚠ <?= $this->e($notif['message']) ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<h2 style="font-size:14px; margin-bottom:8px;">Historique récent</h2>
<div class="card">
    <?php if (empty($historique)): ?>
        <p style="text-align:center; font-size:13px; color:var(--muted); margin:10px 0;">Aucun paiement enregistré pour le moment.</p>
    <?php else: ?>
        <?php foreach ($historique as $p): ?>
            <div class="list-row" style="justify-content:space-between;">
                <span>
                    <?php if ($p['type_cible'] === 'semaine'): ?>
                        Semaine <?= $p['semaine_no'] ?>
                    <?php else: ?>
                        Cotisation ponctuelle
                    <?php endif; ?>
                </span>
                <span class="meta"><?= number_format($p['montant'], 0, ',', ' ') ?> FCFA</span>
                <span class="status status-done">Payé</span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
