<?php
$page_title = 'SSR Search'; $active = 'ssr';
require __DIR__ . '/includes/header.php';

$tab = g('tab', 'id');
$tabs = ['id' => 'By SSR ID', 'type' => 'By SSR Type', 'motif' => 'By Motif', 'annot' => 'By Annotation', 'combo' => 'Motif + Repeat'];
if (!isset($tabs[$tab])) $tab = 'id';
$searched = g('go') !== '';
$page = max(1, (int) g('page', 1));
?>
<div class="crumbs">Home › Database › SSR Search</div>
<h1>SSR Marker Search</h1>
<p class="lead">Search genic SSR markers mined from the <i>Curcuma caesia</i> transcriptome. Click an SSR ID to see its primers, and a transcript ID to see its annotation and sequence.</p>

<div class="tabs">
  <?php foreach ($tabs as $k => $v): ?><a href="?tab=<?= $k ?>" class="<?= $k === $tab ? 'on' : '' ?>"><?= $v ?></a><?php endforeach; ?>
</div>
<div class="tabpanel">
  <form method="get" class="form-row">
    <input type="hidden" name="tab" value="<?= h($tab) ?>"><input type="hidden" name="go" value="1">
    <?php if ($tab === 'id'): ?>
      <div class="field"><label for="ssr_id">SSR ID</label><input id="ssr_id" type="text" name="ssr_id" value="<?= h(g('ssr_id')) ?>" placeholder="e.g. CcaSSR_000012"></div>
    <?php elseif ($tab === 'type'): ?>
      <div class="field"><label for="ssr_type">SSR type</label><select id="ssr_type" name="ssr_type">
        <?php foreach (SSR_TYPES as $t): ?><option <?= g('ssr_type') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></div>
    <?php elseif ($tab === 'motif'): ?>
      <div class="field"><label for="motif">Repeat motif</label><input id="motif" type="text" name="motif" value="<?= h(g('motif')) ?>" placeholder="e.g. AG, CCG, AAAT"></div>
    <?php elseif ($tab === 'annot'): ?>
      <div class="field"><label for="annotation">Annotation keyword</label><input id="annotation" type="text" name="annotation" value="<?= h(g('annotation')) ?>" placeholder="e.g. curcumin, synthase, MYB, P450"></div>
    <?php else: ?>
      <div class="field"><label for="ssr_type">SSR type</label><select id="ssr_type" name="ssr_type"><option value="">Any</option>
        <?php foreach (SSR_TYPES as $t): ?><option <?= g('ssr_type') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="motif">Motif</label><input id="motif" type="text" name="motif" value="<?= h(g('motif')) ?>" placeholder="e.g. AG"></div>
      <div class="field" style="max-width:150px"><label for="min_rep">Min repeats</label><input id="min_rep" type="number" min="1" name="min_rep" value="<?= h(g('min_rep')) ?>"></div>
      <div class="field" style="max-width:150px"><label for="max_rep">Max repeats</label><input id="max_rep" type="number" min="1" name="max_rep" value="<?= h(g('max_rep')) ?>"></div>
    <?php endif; ?>
    <button class="btn" type="submit">Search</button>
    <a class="btn btn-outline" href="?tab=<?= h($tab) ?>">Reset</a>
  </form>
  <p class="hint" style="margin-bottom:0">Leave fields blank and press Search to list all SSRs.</p>
</div>

<?php if ($searched):
  [$where, $params] = ssr_where($_GET);
  $from = ' FROM ssr s JOIN transcripts t ON t.transcript_id = s.transcript_id';
  [$rows, $total] = paginate('SELECT s.*, t.annotation' . $from . $where . ' ORDER BY s.ssr_id', 'SELECT COUNT(*)' . $from . $where, $params, $page);
?>
  <div class="resbar"><h2>Results <span class="badge"><?= number_format($total) ?> SSRs</span></h2><?= $total ? export_link('ssr') : '' ?></div>
  <?php if (!$rows): ?><div class="alert info">No SSR matched your query. Try a broader keyword or a different motif.</div><?php else: ?>
  <div class="tbl-wrap"><table class="data">
    <tr><th>#</th><th>SSR ID</th><th>Transcript ID</th><th>SSR Type</th><th>Motif (repeat)</th><th>Repeats</th><th>Length (bp)</th><th>Start–End</th><th>Perfect</th><th>Annotation</th><th>Primers</th></tr>
    <?php foreach ($rows as $i => $r): ?><tr>
      <td class="num"><?= ($page - 1) * ROWS_PER_PAGE + $i + 1 ?></td>
      <td class="mono"><a href="ssr.php?id=<?= urlencode($r['ssr_id']) ?>"><?= h($r['ssr_id']) ?></a></td>
      <td class="mono"><a href="transcript.php?id=<?= urlencode($r['transcript_id']) ?>"><?= h($r['transcript_id']) ?></a></td>
      <td><?= h($r['ssr_type']) ?></td><td class="mono"><?= h($r['motif_repeat']) ?></td>
      <td class="num"><?= (int)$r['repeat_count'] ?></td><td class="num"><?= (int)$r['ssr_length'] ?></td>
      <td class="mono"><?= (int)$r['start_pos'] ?>–<?= (int)$r['end_pos'] ?></td>
      <td><?= $r['is_perfect'] ? '<span class="badge ok">Yes</span>' : '<span class="badge">No</span>' ?></td>
      <td><?= h($r['annotation']) ?></td>
      <td><a class="btn btn-outline btn-sm" href="ssr.php?id=<?= urlencode($r['ssr_id']) ?>#primers">View</a></td>
    </tr><?php endforeach; ?>
  </table></div>
  <?= pager($total, $page) ?>
  <?php endif; endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
