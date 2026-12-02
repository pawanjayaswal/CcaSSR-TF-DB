<?php
$page_title = 'GO Search'; $active = 'go';
require __DIR__ . '/includes/header.php';
$page = max(1, (int) g('page', 1));
$top = q_all('SELECT go_id, go_term, go_class, COUNT(DISTINCT transcript_id) n FROM go_terms GROUP BY go_id, go_term, go_class ORDER BY n DESC LIMIT 12');
?>
<div class="crumbs">Home › Database › GO Search</div>
<h1>Gene Ontology Search</h1>
<p class="lead">Find transcripts by GO accession or functional keyword, optionally restricted to Biological Process (BP), Molecular Function (MF) or Cellular Component (CC).</p>
<div class="card">
  <form method="get" class="form-row">
    <input type="hidden" name="go" value="1">
    <div class="field"><label>GO ID</label><input type="text" name="go_id" value="<?= h(g('go_id')) ?>" placeholder="GO:0016114"></div>
    <div class="field"><label>Functional keyword</label><input type="text" name="term" value="<?= h(g('term')) ?>" placeholder="e.g. terpenoid, stress, transcription"></div>
    <div class="field" style="max-width:220px"><label>GO class</label><select name="cls"><option value="">All</option>
      <?php foreach (['BP' => 'Biological Process', 'MF' => 'Molecular Function', 'CC' => 'Cellular Component'] as $k => $v): ?><option value="<?= $k ?>" <?= g('cls') === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <button class="btn">Search</button>
  </form>
  <p class="hint" style="margin-bottom:0">Popular terms:
    <?php foreach ($top as $t): ?><a class="badge <?= strtolower($t['go_class']) ?>" style="margin:2px" href="?go=1&go_id=<?= urlencode($t['go_id']) ?>"><?= h($t['go_term']) ?> (<?= $t['n'] ?>)</a><?php endforeach; ?></p>
</div>
<?php if (g('go') !== ''):
  $w = []; $p = [];
  if (g('go_id') !== '') { $w[] = 'g.go_id = ?'; $p[] = strtoupper(g('go_id')); }
  if (g('term') !== '')  { $w[] = 'g.go_term LIKE ?'; $p[] = '%' . g('term') . '%'; }
  if (in_array(g('cls'), ['BP', 'MF', 'CC'], true)) { $w[] = 'g.go_class = ?'; $p[] = g('cls'); }
  $where = $w ? ' WHERE ' . implode(' AND ', $w) : '';
  $from = ' FROM go_terms g JOIN transcripts t ON t.transcript_id = g.transcript_id';
  [$rows, $total] = paginate('SELECT g.*, t.annotation, t.length' . $from . $where . ' ORDER BY g.go_id, g.transcript_id', 'SELECT COUNT(*)' . $from . $where, $p, $page); ?>
  <div class="resbar"><h2>Matching annotations <span class="badge"><?= number_format($total) ?></span></h2><?= $total ? export_link('go') : '' ?></div>
  <div class="tbl-wrap"><table class="data">
    <tr><th>Transcript ID</th><th>GO ID</th><th>GO term</th><th>Class</th><th>Annotation</th><th>Length</th></tr>
    <?php foreach ($rows as $r): ?><tr>
      <td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td>
      <td class="mono"><?= h($r['go_id']) ?></td><td><?= h($r['go_term']) ?></td>
      <td><span class="badge <?= strtolower($r['go_class']) ?>"><?= h($r['go_class']) ?></span></td><td><?= h($r['annotation']) ?></td><td class="num"><?= (int)$r['length'] ?></td>
    </tr><?php endforeach; ?>
  </table></div>
  <?= pager($total, $page) ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
