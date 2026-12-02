<?php
$page_title = 'Quick Search';
require __DIR__ . '/includes/header.php';
$qv = g('q'); $like = "%$qv%";
?>
<div class="crumbs">Home › Quick search</div>
<h1>Quick search: “<?= h($qv) ?>”</h1>
<?php if ($qv === ''): ?><div class="alert info">Type an SSR ID, transcript ID, TF ID, motif, TF family or keyword in the search box above.</div>
<?php else:
  $motif = strtoupper(preg_replace('/[^ACGTacgt]/', '', $qv));
  $ssr = q_all('SELECT s.ssr_id, s.transcript_id, s.motif_repeat, s.ssr_type, t.annotation FROM ssr s JOIN transcripts t ON t.transcript_id = s.transcript_id
                WHERE s.ssr_id LIKE ? OR s.transcript_id LIKE ? OR (s.motif = ? AND ? <> \'\') OR t.annotation LIKE ? ORDER BY s.ssr_id LIMIT 50', [$like, $like, $motif, $motif, $like]);
  $tfs = q_all('SELECT * FROM tf WHERE tf_id LIKE ? OR transcript_id LIKE ? OR family LIKE ? OR best_hit LIKE ? ORDER BY tf_id LIMIT 50', [$like, $like, $like, $like]);
  $tr  = q_all('SELECT transcript_id, annotation, length FROM transcripts WHERE transcript_id LIKE ? OR annotation LIKE ? OR pfam LIKE ? LIMIT 50', [$like, $like, $like]); ?>
  <div class="grid g3" style="margin-bottom:20px">
    <div class="stat"><b><?= count($ssr) ?></b><span>SSR hits<?= count($ssr) == 50 ? ' (first 50)' : '' ?></span></div>
    <div class="stat"><b><?= count($tfs) ?></b><span>Transcription factor hits</span></div>
    <div class="stat"><b><?= count($tr) ?></b><span>Transcript hits</span></div>
  </div>
  <?php if ($ssr): ?><h2>SSRs</h2><div class="tbl-wrap"><table class="data"><tr><th>SSR ID</th><th>Transcript</th><th>Type</th><th>Motif</th><th>Annotation</th></tr>
    <?php foreach ($ssr as $r): ?><tr><td class="mono"><a href="ssr.php?id=<?= urlencode($r['ssr_id']) ?>"><?= h($r['ssr_id']) ?></a></td><td class="mono"><?= h($r['transcript_id']) ?></td><td><?= h($r['ssr_type']) ?></td><td class="mono"><?= h($r['motif_repeat']) ?></td><td><?= h($r['annotation']) ?></td></tr><?php endforeach; ?></table></div><?php endif; ?>
  <?php if ($tfs): ?><h2>Transcription factors</h2><div class="tbl-wrap"><table class="data"><tr><th>TF ID</th><th>Transcript</th><th>Family</th><th>Best hit</th></tr>
    <?php foreach ($tfs as $r): ?><tr><td class="mono"><?= h($r['tf_id']) ?></td><td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td><td><span class="badge"><?= h($r['family']) ?></span></td><td><?= h($r['best_hit']) ?></td></tr><?php endforeach; ?></table></div><?php endif; ?>
  <?php if ($tr): ?><h2>Transcripts</h2><div class="tbl-wrap"><table class="data"><tr><th>Transcript</th><th>Annotation</th><th>Length</th></tr>
    <?php foreach ($tr as $r): ?><tr><td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td><td><?= h($r['annotation']) ?></td><td class="num"><?= (int)$r['length'] ?></td></tr><?php endforeach; ?></table></div><?php endif; ?>
  <?php if (!$ssr && !$tfs && !$tr): ?><div class="alert info">Nothing found. Try the <a href="ssr_search.php">advanced SSR search</a>.</div><?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
