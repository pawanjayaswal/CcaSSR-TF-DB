<?php
/* Admin panel: upload CSV data into SQL tables, view feedback. */
session_start();
$base = '../';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_GET['logout'])) { session_destroy(); header('Location: index.php'); exit; }
if (p('pw') !== '' && hash_equals(ADMIN_PASSWORD, p('pw'))) { session_regenerate_id(true); $_SESSION['adm'] = 1; }
$logged = !empty($_SESSION['adm']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$tables = [
  'transcripts' => ['transcript_id', 'length', 'gc_content', 'annotation', 'pfam', 'ec_number', 'sequence'],
  'ssr'         => ['ssr_id', 'transcript_id', 'ssr_type', 'motif_repeat', 'motif', 'repeat_count', 'ssr_length', 'start_pos', 'end_pos', 'is_perfect'],
  'primers'     => ['ssr_id', 'pair_no', 'forward_primer', 'reverse_primer', 'fwd_tm', 'rev_tm', 'fwd_gc', 'rev_gc', 'product_size'],
  'go_terms'    => ['transcript_id', 'go_id', 'go_term', 'go_class'],
  'tf_family'   => ['family', 'description'],
  'tf'          => ['tf_id', 'transcript_id', 'family', 'best_hit', 'hit_species', 'evalue', 'identity', 'length'],
];
$msg = ''; $err = '';
if ($logged && isset($_FILES['csv']) && hash_equals($_SESSION['csrf'], p('csrf'))) {
    $tbl = p('table');
    if (!isset($tables[$tbl])) $err = 'Unknown table.';
    elseif ($_FILES['csv']['error'] !== UPLOAD_ERR_OK) $err = 'Upload failed.';
    else {
        $fh = fopen($_FILES['csv']['tmp_name'], 'r');
        $head = array_map(fn($x) => strtolower(trim($x, " \t\n\r\0\x0B\xEF\xBB\xBF")), fgetcsv($fh, 0, ',', '"', '\\') ?: []);
        $miss = array_diff($tables[$tbl], $head);
        if ($miss) $err = 'CSV is missing column(s): ' . implode(', ', $miss);
        else {
            $cols = $tables[$tbl]; $pos = array_map(fn($c) => array_search($c, $head, true), $cols);
            $pdo = db();
            try {
                $pdo->beginTransaction();
                if (p('mode') === 'replace') $pdo->exec("DELETE FROM $tbl");
                $st = $pdo->prepare("INSERT INTO $tbl (" . implode(',', $cols) . ') VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')');
                $n = 0;
                while (($r = fgetcsv($fh, 0, ',', '"', '\\')) !== false) { if (count($r) < count($head)) continue; $st->execute(array_map(fn($i) => $r[$i], $pos)); $n++; }
                $pdo->commit(); $msg = number_format($n) . " rows imported into <b>$tbl</b>.";
            } catch (Throwable $e) { $pdo->rollBack(); $err = 'Import failed: ' . $e->getMessage(); }
        }
    }
}
$page_title = 'Admin'; $active = '';
require __DIR__ . '/../includes/header.php';
?>
<h1>Administration</h1>
<?php if (!$logged): ?>
  <div class="card" style="max-width:460px"><div class="card-h">Login</div>
    <form method="post"><div class="field"><label>Admin password</label><input type="password" name="pw" required></div>
    <p><button class="btn">Login</button></p></form></div>
<?php else: ?>
  <p><a class="btn btn-outline btn-sm" href="?logout=1">Log out</a></p>
  <?php if ($msg): ?><div class="alert ok"><?= $msg ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
  <div class="grid g2">
    <div class="card"><div class="card-h">Upload data (CSV)</div>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
        <div class="field"><label>Target table</label><select name="table" id="tbl" onchange="document.getElementById('cols').textContent=COLS[this.value]">
          <?php foreach ($tables as $t => $c): ?><option><?= $t ?></option><?php endforeach; ?></select></div>
        <p class="hint">Required header columns: <code id="cols"><?= implode(', ', $tables['transcripts']) ?></code></p>
        <div class="field"><label>CSV file</label><input type="file" name="csv" accept=".csv" required></div>
        <div class="form-row" style="margin-top:10px">
          <label class="chk"><input type="radio" name="mode" value="append" checked> Append</label>
          <label class="chk"><input type="radio" name="mode" value="replace"> Replace all rows</label>
        </div>
        <p class="hint">Load order: transcripts → ssr → primers → go_terms → tf_family → tf.</p>
        <button class="btn">Import</button>
      </form>
      <script>const COLS = <?= json_encode(array_map(fn($c) => implode(', ', $c), $tables)) ?>;</script>
    </div>
    <div class="card"><div class="card-h">Table counts</div>
      <table class="kv"><?php foreach (array_keys($tables) + ['x' => 'feedback'] as $t): ?><tr><th><?= $t ?></th><td><?= number_format((int) q_val("SELECT COUNT(*) FROM $t")) ?></td></tr><?php endforeach; ?></table></div>
  </div>
  <div class="card"><div class="card-h">Latest feedback</div>
    <div class="tbl-wrap"><table class="data"><tr><th>Date</th><th>Name</th><th>E-mail</th><th>Institution</th><th>Subject</th><th>Message</th></tr>
      <?php foreach (q_all('SELECT * FROM feedback ORDER BY id DESC LIMIT 50') as $f): ?><tr><td class="mono"><?= h($f['created_at']) ?></td><td><?= h($f['name']) ?></td><td><?= h($f['email']) ?></td><td><?= h($f['institution']) ?></td><td><?= h($f['subject']) ?></td><td><?= nl2br(h($f['message'])) ?></td></tr><?php endforeach; ?>
    </table></div></div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
