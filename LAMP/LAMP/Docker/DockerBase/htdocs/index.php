<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if (empty($_SESSION['user_id'])) {
    page_header('トップ');
    echo '<section class="panel"><h1>FANTASY QUEST</h1><p>キャラクターを集め、チームを編成してバトルに挑戦しよう。</p>';
    echo '<a class="button" href="register.php">新規登録</a> <a class="button" href="login.php">ログイン</a></section>';
    page_footer();
    exit;
}
require_login();
$stmt = $pdo->prepare('SELECT username,gems,total_score FROM users WHERE id=?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
page_header('マイページ');
?>
<section class="panel">
<h1>マイページ</h1>
<p>プレイヤー：<?= h($user['username']) ?></p>
<div class="grid">
<div class="card"><div class="muted">所持ジェム</div><div class="stat"><?= (int)$user['gems'] ?></div></div>
<div class="card"><div class="muted">累計スコア</div><div class="stat"><?= (int)$user['total_score'] ?></div></div>
</div>
<h2>冒険メニュー</h2>
<div class="grid">
<a class="button" href="gacha.php">ガチャを引く</a>
<a class="button" href="characters.php">キャラクター一覧</a>
<a class="button" href="team.php">チーム編成</a>
<a class="button" href="battle.php">バトルに挑戦</a>
<a class="button" href="ranking.php">ランキングを見る</a>
</div>
</section>
<?php page_footer(); ?>
