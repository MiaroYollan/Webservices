<?php
$title = 'Commandes — FlightPHP';
ob_start();
?>
<div class="card">
    <h1>Commandes</h1>
    <?php if ($commandes === []): ?>
        <p>Aucune commande.</p>
    <?php else: ?>
        <ul class="posts">
            <?php foreach ($commandes as $commande): ?>
                <li>
                    <a href="<?= $e($base_url) ?>commandes/<?= $e($commande['id']) ?>"><strong><?= $e($commande['client']) ?></strong></a>
                    <div class="muted">#<?= $e($commande['id']) ?> · <?= $e($commande['montant']) ?> Ar · <?= $e($commande['statut']) ?> · <?= $e($commande['date_cmd']) ?></div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php
$content = (string) ob_get_clean();
require dirname(__DIR__) . '/layout.php';
