<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(400);
        exit('不正なリクエストです。画面を更新してください。');
    }
}

function page_header(string $title): void {
    echo '<!doctype html><html lang="ja"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . '</title><link rel="stylesheet" href="style.css">';
    echo '</head><body><header><a class="brand" href="index.php">FANTASY QUEST</a>';
    echo '<nav><a href="gacha.php">ガチャ</a><a href="characters.php">所持キャラ</a>';
    echo '<a href="team.php">チーム編成</a><a href="battle.php">バトル</a>';
    echo '<a href="ranking.php">ランキング</a>';
    if (!empty($_SESSION['user_id'])) echo '<a href="logout.php">ログアウト</a>';
    echo '</nav></header><main>';
}

function page_footer(): void {
    echo '</main><footer>FANTASY QUEST - PHP / MySQL</footer></body></html>';
}
