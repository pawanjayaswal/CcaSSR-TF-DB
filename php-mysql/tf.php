<?php
$page_title = 'Transcription Factors'; $active = 'tf';
require __DIR__ . '/includes/header.php';
$fams = q_all('SELECT f.family, f.description, COUNT(t.tf_id) n FROM tf_family f LEFT JOIN tf t ON t.family = f.family GROUP BY f.family, f.description ORDER BY n DESC, f.family');
$max = max(array_column($fams, 'n') ?: [1]);
$fam = g('family'); $kw = g('kw'); $page = max(1, (int) g('page', 1));
?>
<div class="crumbs">Home › Database › Transcription Factors</div>
<h1>Transcription Factors of <i>C. caesia</i></h1>
<p class="lead">Transcripts were classified into TF families with iTAK/PlantTFDB and confirmed by BLASTx. Pick a family to list its members, or search by keyword.
Each family can be downloaded as FASTA.</p>

<div class="famgrid" style="margin-bottom:22px">
  <?php foreach ($fams as $f): ?>
    <a class="fam<?= $fam === $f['family'] ? ' on' : '' ?>" href="?family=<?= urlencode($f['family']) ?>" title="<?= h($f['description']) ?>">
      <b><?= h($f['family']) ?></b><span class="n"><?= (int)$f['n'] ?></span>
      <div class="bar"><i style="width:<?= round(100 * $f['n'] / $max) ?>%"></i></div>
    </a>
  <?php endforeach; ?>
</div>

<div class="card">
  <form method="get" class="form-row">
    <div class="field"><label>TF family</label><select name="family"><option value="">All families</option>
      <?php foreach ($fams as $f): ?><option <?= $fam === $f['family'] ? 'selected' : '' ?>><?= h($f['family']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Keyword (TF ID, transcript ID, hit, species)</label><input type="text" name="kw" value="<?= h($kw) ?>" placeholder="e.g. Musa, CcaTF_00010"></div>
    <button class="btn">Search</button>
  </form>
</div>

<?php if ($fam !== '' || $kw !== ''):
  $w = []; $p = [];
  if ($fam !== '') { $w[] = 't.family = ?'; $p[] = $fam; }
  if ($kw !== '')  { $w[] = '(t.tf_id LIKE ? OR t.transcript_id LIKE ? OR t.best_hit LIKE ? OR t.hit_species LIKE ?)'; array_push($p, "%$kw%", "%$kw%", "%$kw%", "%$kw%"); }
  $where = ' WHERE ' . implode(' AND ', $w);
  [$rows, $total] = paginate('SELECT t.* FROM tf t' . $where . ' ORDER BY t.family, t.tf_id', 'SELECT COUNT(*) FROM tf t' . $where, $p, $page);
  $desc = $fam !== '' ? q_val('SELECT description FROM tf_family WHERE family = ?', [$fam]) : '';
?>
  <?php if ($desc): ?><div class="alert info"><b><?= h($fam) ?></b>: <?= h($desc) ?></div><?php endif; ?>
  <div class="resbar"><h2>TF transcripts <span class="badge"><?= number_format($total) ?></span></h2>
    <span><?= $total ? export_link('tf') : '' ?>
    <?php if ($fam !== ''): ?> <a class="btn btn-sm" href="export.php?type=tf_fasta&family=<?= urlencode($fam) ?>">&#8681; <?= h($fam) ?> FASTA</a><?php endif; ?></span></div>
  <div class="tbl-wrap"><table class="data">
    <tr><th>TF ID</th><th>Transcript ID</th><th>Family</th><th>Best BLASTx hit</th><th>Species</th><th>E-value</th><th>Identity %</th><th>Length</th></tr>
    <?php foreach ($rows as $r): ?><tr>
      <td class="mono"><?= h($r['tf_id']) ?></td>
      <td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td>
      <td><span class="badge"><?= h($r['family']) ?></span></td><td><?= h($r['best_hit']) ?></td><td><i><?= h($r['hit_species']) ?></i></td>
      <td class="mono"><?= h($r['evalue']) ?></td><td class="num"><?= h($r['identity']) ?></td><td class="num"><?= (int)$r['length'] ?></td>
    </tr><?php endforeach; ?>
  </table></div>
  <?= pager($total, $page) ?>
<?php else: ?>
  <div class="card"><div class="card-h light">TF family descriptions</div>
    <div class="tbl-wrap"><table class="data"><tr><th>Family</th><th>Members</th><th>Role</th><th>FASTA</th></tr>
      <?php foreach ($fams as $f): ?><tr><td><a href="?family=<?= urlencode($f['family']) ?>"><b><?= h($f['family']) ?></b></a></td><td class="num"><?= (int)$f['n'] ?></td><td><?= h($f['description']) ?></td>
        <td><a class="btn btn-outline btn-sm" href="export.php?type=tf_fasta&family=<?= urlencode($f['family']) ?>">Download</a></td></tr><?php endforeach; ?>
    </table></div></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
