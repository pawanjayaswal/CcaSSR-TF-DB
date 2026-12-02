<?php
$page_title = 'Transcript Annotation'; $active = 'browse';
require __DIR__ . '/includes/header.php';
$id = g('id');
$t = q_one('SELECT * FROM transcripts WHERE transcript_id = ?', [$id]);
?>
<div class="crumbs">Home › Database › <a href="browse.php">Transcripts</a> › <?= h($id) ?></div>
<?php if (!$t): ?>
  <h1>Transcript not found</h1><div class="alert err">No transcript with ID <b><?= h($id) ?></b>.</div>
<?php else:
  $ssrs = q_all('SELECT * FROM ssr WHERE transcript_id = ? ORDER BY start_pos', [$id]);
  $gos  = q_all('SELECT * FROM go_terms WHERE transcript_id = ? ORDER BY go_class, go_id', [$id]);
  $tf   = q_one('SELECT * FROM tf WHERE transcript_id = ?', [$id]);
  $first = $ssrs[0] ?? null; ?>
  <h1>Annotation of <span class="mono"><?= h($t['transcript_id']) ?></span></h1>
  <div class="grid g2">
    <div class="card"><div class="card-h">Functional annotation</div>
      <table class="kv">
        <tr><th>Transcript ID</th><td class="mono"><?= h($t['transcript_id']) ?></td></tr>
        <tr><th>Description (BLASTx)</th><td><?= h($t['annotation']) ?></td></tr>
        <tr><th>Pfam domain</th><td><?= h($t['pfam']) ?></td></tr>
        <tr><th>EC number</th><td><?= h($t['ec_number']) ?></td></tr>
        <tr><th>Length</th><td><?= number_format($t['length']) ?> bp</td></tr>
        <tr><th>GC content</th><td><?= h($t['gc_content']) ?> %</td></tr>
        <?php if ($tf): ?><tr><th>Transcription factor</th><td><a href="tf.php?family=<?= urlencode($tf['family']) ?>"><span class="badge"><?= h($tf['family']) ?></span></a> <span class="mono"><?= h($tf['tf_id']) ?></span></td></tr><?php endif; ?>
      </table>
    </div>
    <div class="card"><div class="card-h">Gene Ontology</div>
      <?php if (!$gos): ?><p class="hint">No GO terms assigned.</p><?php else: ?>
      <div class="tbl-wrap"><table class="data"><tr><th>GO ID</th><th>Term</th><th>Class</th></tr>
        <?php foreach ($gos as $g): ?><tr><td class="mono"><a href="go_search.php?go=1&go_id=<?= urlencode($g['go_id']) ?>"><?= h($g['go_id']) ?></a></td><td><?= h($g['go_term']) ?></td><td><span class="badge <?= strtolower($g['go_class']) ?>"><?= h($g['go_class']) ?></span></td></tr><?php endforeach; ?>
      </table></div><?php endif; ?>
    </div>
  </div>
  <div class="card"><div class="card-h">SSRs in this transcript (<?= count($ssrs) ?>)</div>
    <?php if (!$ssrs): ?><p class="hint">No SSR detected in this transcript.</p><?php else: ?>
    <div class="tbl-wrap"><table class="data"><tr><th>SSR ID</th><th>Type</th><th>Motif (repeat)</th><th>Start–End</th><th>Length</th></tr>
      <?php foreach ($ssrs as $r): ?><tr><td class="mono"><a href="ssr.php?id=<?= urlencode($r['ssr_id']) ?>"><?= h($r['ssr_id']) ?></a></td><td><?= h($r['ssr_type']) ?></td><td class="mono"><?= h($r['motif_repeat']) ?></td><td class="mono"><?= $r['start_pos'] ?>–<?= $r['end_pos'] ?></td><td class="num"><?= $r['ssr_length'] ?></td></tr><?php endforeach; ?>
    </table></div><?php endif; ?>
  </div>
  <div class="card"><div class="card-h">Transcript sequence<?= $first ? ' (first SSR highlighted)' : '' ?></div>
    <p><button class="btn btn-outline btn-sm" data-copy="#seq">Copy sequence</button>
       <a class="btn btn-outline btn-sm" href="export.php?type=fasta&id=<?= urlencode($t['transcript_id']) ?>">Download FASTA</a></p>
    <pre class="seq" id="seq"><?= highlight_seq($t['sequence'], $first ? (int)$first['start_pos'] : 0, $first ? (int)$first['end_pos'] : -1) ?></pre>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
