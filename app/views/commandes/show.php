<?php
$title = 'Commande #' . (int) $commande['id'] . ' — FlightPHP';
ob_start();
?>
<div class="card">
    <p class="muted"><a href="<?= $e($base_url) ?>commandes">← Toutes les commandes</a></p>
    <h1><?= $e($commande['client']) ?></h1>
    <p>Montant : <?= $e($commande['montant']) ?> Ar</p>
    <p>Statut : <?= $e($commande['statut']) ?></p>
    <p>Date : <?= $e($commande['date_cmd']) ?></p>
</div>
<?php
$content = (string) ob_get_clean();
require dirname(__DIR__) . '/layout.php';
