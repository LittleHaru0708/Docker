<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!preg_match('/^[a-zA-Z0-9ぁ-んァ-ヶ一-龠_-]{2,40}$/u', $username)) {
        $error = 'ユーザー名は2～40文字で入力してください。';
    } elseif (strlen($password) < 8) {
        $error = 'パスワードは8文字以上にしてください。';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO users(username,password_hash) VALUES(?,?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            $uid = (int)$pdo->lastInsertId();
            $team = $pdo->prepare('INSERT INTO teams(user_id,slot) VALUES(?,?)');
            for ($i=1; $i<=3; $i++) $team->execute([$uid,$i]);
            $starter = $pdo->prepare('INSERT INTO user_characters(user_id,character_id) VALUES(?,5)');
            $starter->execute([$uid]);
            $ownedId = (int)$pdo->lastInsertId();
            $pdo->prepare('UPDATE teams SET user_character_id=? WHERE user_id=? AND slot=1')->execute([$ownedId,$uid]);
            $pdo->commit();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $uid;
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = '登録できませんでした。ユーザー名が使用済みの可能性があります。';
        }
    }
}
page_header('新規登録');
?>
<section class="panel"><h1>新規プレイヤー登録</h1>
<?php if($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
<label>ユーザー名<input name="username" required minlength="2" maxlength="40"></label>
<label>パスワード<input type="password" name="password" required minlength="8"></label>
<button>登録する</button>
</form></section>
<?php page_footer(); ?>
