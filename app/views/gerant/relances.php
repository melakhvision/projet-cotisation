<?php
$title = 'Relances';
$activePage = 'gerant-relances';
$pageLabel = 'Relancer les retardataires';
?>

<h1>Retardataires</h1>
<p class="subtitle">Détection automatique des paiements en retard.</p>

<div class="banner banner-red">
    🔍 <?= count($retardataires) ?> apprenant(s) détecté(s) en retard sur les cotisations hebdomadaires.
</div>

<div class="card">
    <?php if (empty($retardataires)): ?>
        <p style="text-align:center; font-size:13px; color:var(--muted); margin:10px 0;">Aucun retardataire détecté. Tous les apprenants sont à jour ! 🎉</p>
    <?php else: ?>
        <?php foreach ($retardataires as $r): ?>
            <?php
            $names = explode(' ', trim($r['nom']));
            $initials = '';
            foreach ($names as $n) {
                $initials .= strtoupper(substr($n, 0, 1));
            }
            $initials = substr($initials, 0, 2);
            ?>
            <div class="list-row" style="justify-content:space-between;">
                <div class="list-row" style="padding:0; border:none; margin:0;">
                    <div class="avatar"><?= $this->e($initials) ?></div>
                    <div>
                        <div class="name"><?= $this->e($r['nom']) ?></div>
                        <div class="meta" style="color:var(--red); font-weight:700;"><?= $r['late_weeks'] ?> semaine(s) de retard</div>
                    </div>
                </div>
                <form action="/gerant/relances" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">
                    <input type="hidden" name="user_id" value="<?= $r['id'] ?>">
                    <button type="submit" class="btn btn-outline" style="width:auto; padding:6px 12px; font-size:11px; cursor:pointer;">Relancer</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if (!empty($retardataires)): ?>
    <form action="/gerant/relances" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $this->e($csrfToken) ?>">
        <input type="hidden" name="user_id" value="all">
        <button type="submit" class="btn btn-amber">Relancer tous les retardataires</button>
    </form>
<?php endif; ?>
