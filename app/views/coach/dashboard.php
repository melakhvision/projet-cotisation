<?php
$title = 'Supervision';
$activePage = 'coach-dashboard';
$pageLabel = 'Supervision';
?>

<h1>Vue d'ensemble</h1>
<p class="subtitle">Lecture seule · Audit de la classe</p>

<div class="stat-row">
    <div class="stat">
        <div class="label">Trésorerie totale</div>
        <div class="value value-green"><?= number_format($totalRecolte, 0, ',', ' ') ?> FCFA</div>
    </div>
    <div class="stat">
        <div class="label">Taux de recouvrement</div>
        <div class="value"><?= $tauxRecouvrement ?>%</div>
    </div>
</div>

<h2 style="font-size:14px; margin-bottom:8px;">Dernières transactions</h2>
<div class="card">
    <?php if (empty($recentTransactions)): ?>
        <p style="text-align:center; font-size:13px; color:var(--muted); margin:10px 0;">Aucune transaction enregistrée pour le moment.</p>
    <?php else: ?>
        <?php foreach ($recentTransactions as $tx): ?>
            <div class="list-row" style="justify-content:space-between;">
                <div>
                    <div class="name"><?= $this->e($tx['user_nom']) ?></div>
                    <div class="meta">
                        <?= $this->e($tx['campagne_titre']) ?>
                        <?php if ($tx['type_cible'] === 'semaine'): ?>
                            (Semaine <?= $tx['semaine_no'] ?>)
                        <?php endif; ?>
                    </div>
                </div>
                <span style="color:var(--green); font-weight:700; font-size:12px;">+ <?= number_format($tx['montant'], 0, ',', ' ') ?> FCFA</span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<a href="/coach/dashboard?action=export" class="btn btn-navy" style="text-decoration:none; display:block; text-align:center;">Exporter le rapport</a>
