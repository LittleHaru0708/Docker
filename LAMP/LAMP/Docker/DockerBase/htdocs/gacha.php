<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$message = '';
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $pdo->beginTransaction();

        $userStmt = $pdo->prepare('SELECT gems FROM users WHERE id=? FOR UPDATE');
        $userStmt->execute([$_SESSION['user_id']]);
        $user = $userStmt->fetch();

        if (!$user || (int)$user['gems'] < 900) {
            throw new Exception('10連ガチャには900ジェム必要です。');
        }

        $pool = $pdo->query('SELECT id,name,rarity,power,weight FROM characters')->fetchAll();
        $totalWeight = array_sum(array_column($pool, 'weight'));
        if (!$pool || $totalWeight <= 0) {
            throw new Exception('ガチャの設定がありません。');
        }

        $pdo->prepare('UPDATE users SET gems=gems-900 WHERE id=?')->execute([$_SESSION['user_id']]);
        $insert = $pdo->prepare('INSERT INTO user_characters(user_id,character_id) VALUES(?,?)');

        for ($i = 0; $i < 10; $i++) {
            $roll = random_int(1, $totalWeight);
            foreach ($pool as $character) {
                $roll -= (int)$character['weight'];
                if ($roll <= 0) {
                    $insert->execute([$_SESSION['user_id'], $character['id']]);
                    $results[] = $character;
                    break;
                }
            }
        }

        $pdo->commit();
        $message = '10連ガチャを引きました！';
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $message = $e->getMessage();
    }
}

$gemsStmt = $pdo->prepare('SELECT gems FROM users WHERE id=?');
$gemsStmt->execute([$_SESSION['user_id']]);
$gems = $gemsStmt->fetchColumn();

$pool = $pdo->query('SELECT name,rarity,power,weight FROM characters ORDER BY rarity DESC')->fetchAll();
$total = array_sum(array_column($pool, 'weight'));

page_header('ガチャ');
?>
<section class="panel">
<h1>キャラクター10連ガチャ</h1>
<p>10連：900ジェム / 所持ジェム：<strong><?= (int)$gems ?></strong></p>
<p class="muted">新規登録時に1,000ジェムを所持しています。</p>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
<button>10連ガチャを引く（900ジェム）</button>
</form>
<?php if ($message): ?><p class="success"><?= h($message) ?></p><?php endif; ?>
<?php if ($results): ?>
<h2>ガチャ結果</h2>
<div class="grid">
<?php foreach ($results as $i => $c): ?>
<div class="card">
<strong><?= $i + 1 ?>回目：<?= h($c['name']) ?></strong>
<p>★<?= (int)$c['rarity'] ?> / 戦力 <?= (int)$c['power'] ?></p>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</section>
<section class="panel">
<h2>提供キャラクター</h2>
<div class="grid">
<?php foreach ($pool as $c): ?>
<div class="card">
<strong><?= h($c['name']) ?></strong>
<p>★<?= (int)$c['rarity'] ?> / 戦力 <?= (int)$c['power'] ?></p>
<p class="muted">排出率 <?= $total ? round($c['weight'] / $total * 100, 2) : 0 ?>%</p>
</div>
<?php endforeach; ?>
</div>
</section>
<?php page_footer(); ?>
