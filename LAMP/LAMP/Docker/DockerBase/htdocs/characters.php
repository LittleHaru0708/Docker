<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$stmt = $pdo->prepare('SELECT uc.id AS owned_id,c.name,c.rarity,c.power,uc.obtained_at FROM user_characters uc JOIN characters c ON c.id=uc.character_id WHERE uc.user_id=? ORDER BY c.rarity DESC,uc.id');
$stmt->execute([$_SESSION['user_id']]);
$characters = $stmt->fetchAll();
page_header('所持キャラクター');
?>
<section class="panel"><h1>所持キャラクター</h1><div class="grid">
<?php foreach($characters as $c): ?><div class="card"><h2><?= h($c['name']) ?></h2><p>★<?= (int)$c['rarity'] ?> / 戦力 <?= (int)$c['power'] ?></p><p class="muted">所持ID：<?= (int)$c['owned_id'] ?></p></div><?php endforeach; ?>
</div></section>
<?php page_footer(); ?>
