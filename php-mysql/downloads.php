<?php
$page_title = 'Downloads'; $active = 'download';
require __DIR__ . '/includes/header.php';
$s = stats();
$types = q_all('SELECT ssr_type, COUNT(*) n FROM ssr GROUP BY ssr_type ORDER BY n DESC');
$fams  = q_all('SELECT family, COUNT(*) n FROM tf GROUP BY family ORDER BY n DESC');
function dl_row($href, $ft, $title, $desc) {
  return '<div class="dl"><div><span class="ft">' . $ft . '</span><b>' . $title . '</b><small>' . $desc . '</small></div><a class="btn btn-sm" href="' . h($href) . '">&#8681; Download</a></div>';
}
?>
<div class="crumbs">Home › Download</div>
<h1>Downloads</h1>
<p class="lead">All files are generated live from the SQL database, so they always match what you see in the search pages.
Please cite <?= SITE_NAME ?> when you use these data.</p>

<div class="grid g2">
  <div class="card"><div class="card-h">SSR markers &amp; primers</div>
    <?= dl_row('export.php?type=ssr', 'CSV', 'All SSR markers', number_format($s['ssr']) . ' SSRs with type, motif, repeat, position and annotation') ?>
    <?= dl_row('export.php?type=ssr&perfect=1', 'CSV', 'Perfect SSRs only', number_format($s['perfect']) . ' uninterrupted repeats') ?>
    <?= dl_row('export.php?type=primers', 'CSV', 'SSR primer pairs', number_format($s['primers']) . ' primer pairs (Tm, GC %, product size)') ?>
    <?= dl_row('export.php?type=ssr_flank', 'FASTA', 'SSR with 100 bp flanks', 'For re-designing primers with your own settings') ?>
  </div>
  <div class="card"><div class="card-h">Transcripts &amp; annotation</div>
    <?= dl_row('export.php?type=fasta', 'FASTA', 'SSR/TF-bearing transcripts', number_format($s['transcripts']) . ' nucleotide sequences') ?>
    <?= dl_row('export.php?type=annotation', 'CSV', 'Transcript annotation', 'BLASTx description, Pfam and EC number') ?>
    <?= dl_row('export.php?type=go', 'CSV', 'Gene Ontology annotation', number_format($s['go']) . ' distinct GO terms (BP, MF, CC)') ?>
    <?= dl_row('export.php?type=tf', 'CSV', 'Transcription factor table', number_format($s['tf']) . ' TFs with best BLASTx hit') ?>
  </div>
</div>

<div class="grid g2">
  <div class="card"><div class="card-h light">SSRs by repeat type</div>
    <div class="tbl-wrap"><table class="data"><tr><th>SSR type</th><th>Count</th><th>CSV</th></tr>
      <?php foreach ($types as $t): ?><tr><td><?= h($t['ssr_type']) ?>-nucleotide</td><td class="num"><?= (int)$t['n'] ?></td>
        <td><a class="btn btn-outline btn-sm" href="export.php?type=ssr&ssr_type=<?= urlencode($t['ssr_type']) ?>">Download</a></td></tr><?php endforeach; ?>
    </table></div></div>
  <div class="card"><div class="card-h light">Transcription factors by family</div>
    <div class="tbl-wrap"><table class="data"><tr><th>TF family</th><th>Count</th><th>FASTA</th><th>CSV</th></tr>
      <?php foreach ($fams as $f): ?><tr><td><b><?= h($f['family']) ?></b></td><td class="num"><?= (int)$f['n'] ?></td>
        <td><a class="btn btn-outline btn-sm" href="export.php?type=tf_fasta&family=<?= urlencode($f['family']) ?>">FASTA</a></td>
        <td><a class="btn btn-outline btn-sm" href="export.php?type=tf&family=<?= urlencode($f['family']) ?>">CSV</a></td></tr><?php endforeach; ?>
    </table></div></div>
</div>

<div class="card"><div class="card-h light">Database dump (for mirror sites)</div>
  <?= dl_row('sql/schema_mysql.sql', 'SQL', 'MySQL schema', 'CREATE DATABASE / TABLE statements') ?>
  <?= dl_row('sql/sample_data_mysql.sql', 'SQL', 'MySQL data dump', 'INSERT statements for all tables') ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
