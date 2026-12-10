<?php
require_once __DIR__ . '/../config/db.php';

$pdo->beginTransaction();
try {
    $today = date('Y-m-d');
    $pdo->prepare('DELETE FROM daily_rankings WHERE ranking_date=?')->execute([$today]);

    $sql = "
        INSERT INTO daily_rankings (ranking_date, rank_no, user_id, username, total_score)
        SELECT ?, ranked.rank_no, ranked.id, ranked.username, ranked.total_score
        FROM (
            SELECT id, username, total_score,
                   ROW_NUMBER() OVER (ORDER BY total_score DESC, id ASC) AS rank_no
            FROM users
        ) AS ranked
        WHERE ranked.rank_no <= 100
    ";
    $pdo->prepare($sql)->execute([$today]);
    $pdo->commit();
    echo '[' . date('Y-m-d H:i:s') . "] Ranking updated.\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Ranking update failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
