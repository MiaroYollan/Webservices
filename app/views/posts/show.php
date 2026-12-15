<?php
$title = (string) $post->title . ' — FlightPHP Skeleton';
ob_start();
?>
<div class="card">
    <p class="muted"><a href="<?= $e($base_url) ?>posts">← All posts</a></p>
    <h1><?= $e($post->title) ?></h1>
    <p><?= $e($post->content) ?></p>
    <?php if (!empty($post->created_at)): ?><p class="muted">Created <?= $e($post->created_at) ?></p><?php endif; ?>
</div>
<?php
$content = (string) ob_get_clean();
require dirname(__DIR__) . '/layout.php';
