<?php
$page_title = 'Statistics'; $active = 'stats';
require __DIR__ . '/includes/header.php';
$s = stats();
$types  = q_all('SELECT ssr_type k, COUNT(*) n FROM ssr GROUP BY ssr_type ORDER BY n DESC');
$motifs = q_all("SELECT motif k, COUNT(*) n FROM ssr WHERE ssr_type <> 'Compound' GROUP BY motif ORDER BY n DESC LIMIT 15");
$reps   = q_all('SELECT repeat_count k, COUNT(*) n FROM ssr GROUP BY repeat_count ORDER BY repeat_count');
$fams   = q_all('SELECT family k, COUNT(*) n FROM tf GROUP BY family ORDER BY n DESC');
$gocls  = q_all('SELECT go_class k, COUNT(*) n FROM go_terms GROUP BY go_class ORDER BY n DESC');
$avgLen = q_val('SELECT AVG(length) FROM transcripts');
$avgGC  = q_val('SELECT AVG(gc_content) FROM transcripts');
$prod   = q_one('SELECT MIN(product_size) mn, MAX(product_size) mx, AVG(product_size) av FROM primers');
function bars(array $rows, string $suffix = '', int $lw = 140) {
  $max = max(array_column($rows, 'n') ?: [1]); $o = '';
  foreach ($rows as $r) $o .= '<div class="hbar" style="grid-template-columns:' . $lw . 'px 1fr 60px"><span class="mono">' . h($r['k']) . $suffix . '</span><div class="track"><div class="fill" style="width:' . round(100 * $r['n'] / $max) . '%"></div></div><span class="v">' . number_format($r['n']) . '</span></div>';
  return $o;
}
?>
<div class="crumbs">Home › Statistics</div>
<h1>Database Statistics</h1>
<div class="grid g4" style="margin-bottom:22px">
  <div class="stat"><b><?= number_format($s['ssr']) ?></b><span>Total SSRs</span></div>
  <div class="stat"><b><?= $s['transcripts'] ? number_format($s['ssr'] / $s['transcripts'], 2) : 0 ?></b><span>SSRs per transcript</span></div>
  <div class="stat"><b><?= number_format((float)$avgLen) ?> bp</b><span>Mean transcript length (GC <?= number_format((float)$avgGC, 1) ?>%)</span></div>
  <div class="stat"><b><?= (int)$prod['mn'] ?>–<?= (int)$prod['mx'] ?></b><span>Amplicon range, bp (mean <?= number_format((float)$prod['av']) ?>)</span></div>
</div>
<div class="grid g2">
  <div class="card"><div class="card-h">SSRs by repeat type</div><?= bars($types, '') ?></div>
  <div class="card"><div class="card-h">Top 15 repeat motifs</div><?= bars($motifs, '', 90) ?></div>
  <div class="card"><div class="card-h">Transcription factor families</div><?= bars($fams, '', 110) ?></div>
  <div class="card"><div class="card-h">Repeat number distribution</div><?= bars($reps, ' repeats', 110) ?></div>
  <div class="card"><div class="card-h">GO annotations by class</div>
    <?= bars(array_map(fn($r) => ['k' => ['BP' => 'Biological Process', 'MF' => 'Molecular Function', 'CC' => 'Cellular Component'][$r['k']] ?? $r['k'], 'n' => $r['n']], $gocls), '', 170) ?></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
