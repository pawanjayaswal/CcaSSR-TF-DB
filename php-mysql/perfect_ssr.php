<?php
$page_title = 'Perfect SSR Search'; $active = 'perfect';
require __DIR__ . '/includes/header.php';
$page = max(1, (int) g('page', 1));
$perfectTypes = ['Di', 'Tri', 'Tetra', 'Penta', 'Hexa'];
$counts = [];
foreach (q_all("SELECT ssr_type, COUNT(*) n FROM ssr WHERE is_perfect = 1 GROUP BY ssr_type") as $r) $counts[$r['ssr_type']] = $r['n'];
$sel = g('ssr_type');
?>
<div class="crumbs">Home › Database › Perfect SSR Search</div>
<h1>Perfect SSR Search</h1>
<p class="lead">Perfect SSRs are uninterrupted tandem repeats of one motif, e.g. <code>(AG)<sub>8</sub></code>.
They are usually the most polymorphic and are preferred for marker development. Di- to hexa-nucleotide perfect repeats are listed below.</p>

<div class="card">
  <form method="get" class="form-row">
    <input type="hidden" name="go" value="1"><input type="hidden" name="perfect" value="1">
    <div class="field"><label>Repeat type</label><select name="ssr_type"><option value="">All (di–hexa)</option>
      <?php foreach ($perfectTypes as $t): ?><option value="<?= $t ?>" <?= $sel === $t ? 'selected' : '' ?>><?= $t ?>-nucleotide (<?= (int)($counts[$t] ?? 0) ?>)</option><?php endforeach; ?></select></div>
    <div class="field"><label>Motif (optional)</label><input type="text" name="motif" value="<?= h(g('motif')) ?>" placeholder="e.g. GA"></div>
    <div class="field" style="max-width:150px"><label>Min repeats</label><input type="number" name="min_rep" min="1" value="<?= h(g('min_rep')) ?>"></div>
    <button class="btn">Search</button>
  </form>
</div>

<?php
$in = $_GET; $in['perfect'] = 1;
[$where, $params] = ssr_where($in);
if (!$sel) $where .= " AND s.ssr_type IN ('Di','Tri','Tetra','Penta','Hexa')";
$from = ' FROM ssr s JOIN transcripts t ON t.transcript_id = s.transcript_id';
[$rows, $total] = paginate('SELECT s.*, t.annotation' . $from . $where . ' ORDER BY s.repeat_count DESC, s.ssr_id', 'SELECT COUNT(*)' . $from . $where, $params, $page);
?>
<div class="resbar"><h2>Perfect SSRs <span class="badge"><?= number_format($total) ?></span></h2><?= $total ? export_link('ssr') : '' ?></div>
<div class="tbl-wrap"><table class="data">
  <tr><th>SSR ID</th><th>Transcript ID</th><th>Type</th><th>Motif</th><th>Motif (repeat)</th><th>Repeats</th><th>Length</th><th>Annotation</th></tr>
  <?php foreach ($rows as $r): ?><tr>
    <td class="mono"><a href="ssr.php?id=<?= urlencode($r['ssr_id']) ?>"><?= h($r['ssr_id']) ?></a></td>
    <td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td>
    <td><?= h($r['ssr_type']) ?></td><td class="mono"><?= h($r['motif']) ?></td><td class="mono"><?= h($r['motif_repeat']) ?></td>
    <td class="num"><?= (int)$r['repeat_count'] ?></td><td class="num"><?= (int)$r['ssr_length'] ?></td><td><?= h($r['annotation']) ?></td>
  </tr><?php endforeach; ?>
</table></div>
<?= pager($total, $page) ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
