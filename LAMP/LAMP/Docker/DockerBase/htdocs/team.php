<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo->beginTransaction();
    try {
        $check = $pdo->prepare('SELECT id FROM user_characters WHERE id=? AND user_id=?');
        $update = $pdo->prepare('UPDATE teams SET user_character_id=? WHERE user_id=? AND slot=?');
        for ($slot=1; $slot<=3; $slot++) {
            $value = $_POST['slot'.$slot] ?? '';
            $ownedId = null;
            if ($value !== '') {
                $check->execute([(int)$value,$_SESSION['user_id']]);
                if (!$check->fetch()) throw new Exception('自分が所持していないキャラクターが指定されました。');
                $ownedId = (int)$value;
            }
            $update->execute([$ownedId,$_SESSION['user_id'],$slot]);
        }
        $pdo->commit();
        $message = 'チームを保存しました。';
    } catch (Throwable $e) {
        $pdo->rollBack();
        $message = $e->getMessage();
    }
}
$owned = $pdo->prepare('SELECT uc.id,c.name,c.power FROM user_characters uc JOIN characters c ON c.id=uc.character_id WHERE uc.user_id=? ORDER BY uc.id');
$owned->execute([$_SESSION['user_id']]);
$list = $owned->fetchAll();
$team = $pdo->prepare('SELECT t.slot,t.user_character_id,c.name,c.power FROM teams t LEFT JOIN user_characters uc ON uc.id=t.user_character_id LEFT JOIN characters c ON c.id=uc.character_id WHERE t.user_id=? ORDER BY t.slot');
$team->execute([$_SESSION['user_id']]);
$slots = $team->fetchAll();
page_header('チーム編成');
?>
<section class="panel"><h1>チーム編成（最大3体）</h1>
<?php if($message): ?><p class="success"><?= h($message) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
<?php foreach($slots as $s): ?>
<label>スロット <?= (int)$s['slot'] ?>
<select name="slot<?= (int)$s['slot'] ?>">
<option value="">未設定</option>
<?php foreach($list as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$s['user_character_id']===(int)$c['id']?'selected':'' ?>><?= h($c['name']) ?>（戦力 <?= (int)$c['power'] ?> / ID <?= (int)$c['id'] ?>）</option><?php endforeach; ?>
</select></label>
<?php endforeach; ?>
<button>編成を保存</button>
</form></section>
<?php page_footer(); ?>
