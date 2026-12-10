<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id,password_hash FROM users WHERE username=?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        header('Location: index.php');
        exit;
    }
    $error = 'ユーザー名またはパスワードが違います。';
}
page_header('ログイン');
?>
<section class="panel"><h1>ログイン</h1>
<?php if($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
<label>ユーザー名<input name="username" required></label>
<label>パスワード<input type="password" name="password" required></label>
<button>ログイン</button>
</form></section>
<?php page_footer(); ?>
