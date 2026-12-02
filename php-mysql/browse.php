<?php
$page_title = 'Browse Transcripts'; $active = 'browse';
require __DIR__ . '/includes/header.php';
$page = max(1, (int) g('page', 1));
$sort = in_array(g('sort'), ['transcript_id', 'length', 'gc_content', 'nssr'], true) ? g('sort') : 'transcript_id';
$dir = g('dir') === 'desc' ? 'DESC' : 'ASC';
$w = []; $p = [];
if (g('kw') !== '') { $w[] = '(t.transcript_id LIKE ? OR t.annotation LIKE ? OR t.pfam LIKE ?)'; array_push($p, '%' . g('kw') . '%', '%' . g('kw') . '%', '%' . g('kw') . '%'); }
if (g('ec') === '1') $w[] = "t.ec_number <> '-'";
$where = $w ? ' WHERE ' . implode(' AND ', $w) : '';
$sql = 'SELECT t.transcript_id, t.length, t.gc_content, t.annotation, t.pfam, t.ec_number,
        (SELECT COUNT(*) FROM ssr s WHERE s.transcript_id = t.transcript_id) nssr,
        (SELECT family FROM tf WHERE tf.transcript_id = t.transcript_id) tf_family
        FROM transcripts t' . $where . " ORDER BY $sort $dir";
[$rows, $total] = paginate($sql, 'SELECT COUNT(*) FROM transcripts t' . $where, $p, $page);
function sortlink($col, $lbl) { $qs = $_GET; $qs['sort'] = $col; $qs['dir'] = (g('sort') === $col && g('dir') !== 'desc') ? 'desc' : 'asc'; unset($qs['page']);
  return '<a style="color:#fff" href="?' . h(http_build_query($qs)) . '">' . $lbl . ' &#8597;</a>'; }
?>
<div class="crumbs">Home › Database › Browse Transcripts</div>
<h1>Browse Transcripts</h1>
<div class="card"><form method="get" class="form-row">
  <div class="field"><label>Filter by ID, annotation or Pfam</label><input type="text" name="kw" value="<?= h(g('kw')) ?>" placeholder="e.g. synthase, PF00067"></div>
  <label class="chk"><input type="checkbox" name="ec" value="1" <?= g('ec') === '1' ? 'checked' : '' ?>> Enzymes only (has EC)</label>
  <button class="btn">Apply</button></form></div>
<div class="resbar"><h2>Transcripts <span class="badge"><?= number_format($total) ?></span></h2></div>
<div class="tbl-wrap"><table class="data">
  <tr><th><?= sortlink('transcript_id', 'Transcript ID') ?></th><th><?= sortlink('length', 'Length') ?></th><th><?= sortlink('gc_content', 'GC %') ?></th><th>Annotation</th><th>Pfam</th><th>EC</th><th><?= sortlink('nssr', 'SSRs') ?></th><th>TF</th></tr>
  <?php foreach ($rows as $r): ?><tr>
    <td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td>
    <td class="num"><?= (int)$r['length'] ?></td><td class="num"><?= h($r['gc_content']) ?></td><td><?= h($r['annotation']) ?></td>
    <td class="mono"><?= h($r['pfam']) ?></td><td class="mono"><?= h($r['ec_number']) ?></td><td class="num"><?= (int)$r['nssr'] ?></td>
    <td><?= $r['tf_family'] ? '<span class="badge">' . h($r['tf_family']) . '</span>' : '' ?></td></tr><?php endforeach; ?>
</table></div>
<?= pager($total, $page) ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
