<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$message = '';
$last = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(c.power),0) FROM teams t JOIN user_characters uc ON uc.id=t.user_character_id AND uc.user_id=t.user_id JOIN characters c ON c.id=uc.character_id WHERE t.user_id=?');
        $stmt->execute([$_SESSION['user_id']]);
        $teamPower = (int)$stmt->fetchColumn();
        if ($teamPower <= 0) throw new Exception('チームを1体以上編成してください。');
        $enemyPower = random_int(100, 350);
        $win = $teamPower >= $enemyPower;
        $result = $win ? 'WIN' : 'LOSE';
        $gain = $win ? $enemyPower : 10;
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO battle_logs(user_id,team_power,enemy_power,result,score_gain) VALUES(?,?,?,?,?)')->execute([$_SESSION['user_id'],$teamPower,$enemyPower,$result,$gain]);
        $pdo->prepare('UPDATE users SET total_score=total_score+?,gems=gems+? WHERE id=?')->execute([$gain,$win?50:10,$_SESSION['user_id']]);
        $pdo->commit();
        $last = compact('teamPower','enemyPower','result','gain');
        $message = $win ? '勝利！報酬を獲得しました。' : '敗北…参加報酬を獲得しました。';
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $message = $e->getMessage();
    }
}
$power = $pdo->prepare('SELECT COALESCE(SUM(c.power),0) FROM teams t JOIN user_characters uc ON uc.id=t.user_character_id AND uc.user_id=t.user_id JOIN characters c ON c.id=uc.character_id WHERE t.user_id=?');
$power->execute([$_SESSION['user_id']]);
$teamPower = (int)$power->fetchColumn();
page_header('バトル');
?>
<section class="panel"><h1>クエストバトル</h1>
<p>現在のチーム戦力：<strong><?= $teamPower ?></strong></p>
<p>敵の戦力は100～350の範囲でランダムに決まります。</p>
<form method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button>バトル開始</button></form>
<?php if($message): ?><p class="success"><?= h($message) ?></p><?php endif; ?>
<?php if($last): ?><div class="card"><h2><?= h($last['result']) ?></h2><p>自チーム戦力：<?= (int)$last['teamPower'] ?></p><p>敵戦力：<?= (int)$last['enemyPower'] ?></p><p>獲得スコア：<?= (int)$last['gain'] ?></p></div><?php endif; ?>
</section>
<?php page_footer(); ?>
