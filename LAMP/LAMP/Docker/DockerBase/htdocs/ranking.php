<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$date = date('Y-m-d');
$stmt = $pdo->prepare('SELECT rank_no,username,total_score FROM daily_rankings WHERE ranking_date=? ORDER BY rank_no LIMIT 100');
$stmt->execute([$date]);
$rows = $stmt->fetchAll();
page_header('ランキング');
?>
<section class="panel"><h1>デイリーランキング</h1><p>集計日：<?= h($date) ?></p>
<?php if(!$rows): ?><p>まだランキングが作成されていません。毎日0時に自動更新されます。</p>
<?php else: ?><table><thead><tr><th>順位</th><th>プレイヤー</th><th>累計スコア</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r['rank_no'] ?></td><td><?= h($r['username']) ?></td><td><?= (int)$r['total_score'] ?></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?>
</section>
<?php page_footer(); ?>
