<?php
$page_title = 'Primer Search'; $active = 'primer';
require __DIR__ . '/includes/header.php';
$page = max(1, (int) g('page', 1));
$w = []; $p = [];
if (g('ssr_id') !== '')  { $w[] = 'pr.ssr_id LIKE ?'; $p[] = '%' . g('ssr_id') . '%'; }
if (g('primer') !== '')  { $w[] = '(pr.forward_primer LIKE ? OR pr.reverse_primer LIKE ?)'; $sq = '%' . strtoupper(preg_replace('/[^ACGTacgt]/', '', g('primer'))) . '%'; $p[] = $sq; $p[] = $sq; }
if (g('min_size') !== '') { $w[] = 'pr.product_size >= ?'; $p[] = (int) g('min_size'); }
if (g('max_size') !== '') { $w[] = 'pr.product_size <= ?'; $p[] = (int) g('max_size'); }
if (g('ssr_type') !== '' && in_array(g('ssr_type'), SSR_TYPES, true)) { $w[] = 's.ssr_type = ?'; $p[] = g('ssr_type'); }
if (g('pair') !== '')    { $w[] = 'pr.pair_no = ?'; $p[] = (int) g('pair'); }
$where = $w ? ' WHERE ' . implode(' AND ', $w) : '';
?>
<div class="crumbs">Home › Database › Primer Search</div>
<h1>SSR Primer Search</h1>
<p class="lead">Three primer pairs were designed for each SSR. Filter by SSR ID, primer sequence, expected amplicon size or repeat type.</p>
<div class="card">
  <form method="get" class="form-row">
    <input type="hidden" name="go" value="1">
    <div class="field"><label>SSR ID</label><input type="text" name="ssr_id" value="<?= h(g('ssr_id')) ?>" placeholder="CcaSSR_000001"></div>
    <div class="field"><label>Primer sequence contains</label><input type="text" name="primer" value="<?= h(g('primer')) ?>" placeholder="e.g. GCTAG"></div>
    <div class="field" style="max-width:130px"><label>Min product</label><input type="number" name="min_size" value="<?= h(g('min_size')) ?>" placeholder="100"></div>
    <div class="field" style="max-width:130px"><label>Max product</label><input type="number" name="max_size" value="<?= h(g('max_size')) ?>" placeholder="300"></div>
    <div class="field" style="max-width:150px"><label>SSR type</label><select name="ssr_type"><option value="">Any</option><?php foreach (SSR_TYPES as $t): ?><option <?= g('ssr_type') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></div>
    <div class="field" style="max-width:120px"><label>Pair</label><select name="pair"><option value="">All</option><?php for ($i = 1; $i <= 3; $i++): ?><option <?= g('pair') == $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
    <button class="btn">Search</button>
  </form>
</div>
<?php if (g('go') !== ''):
  $from = ' FROM primers pr JOIN ssr s ON s.ssr_id = pr.ssr_id';
  [$rows, $total] = paginate('SELECT pr.*, s.ssr_type, s.motif_repeat' . $from . $where . ' ORDER BY pr.ssr_id, pr.pair_no', 'SELECT COUNT(*)' . $from . $where, $p, $page); ?>
  <div class="resbar"><h2>Primers <span class="badge"><?= number_format($total) ?></span></h2><?= $total ? export_link('primers') : '' ?></div>
  <div class="tbl-wrap"><table class="data">
    <tr><th>SSR ID</th><th>Motif</th><th>Pair</th><th>Forward (5′→3′)</th><th>Tm</th><th>Reverse (5′→3′)</th><th>Tm</th><th>Product (bp)</th></tr>
    <?php foreach ($rows as $r): ?><tr>
      <td class="mono"><a href="ssr.php?id=<?= urlencode($r['ssr_id']) ?>"><?= h($r['ssr_id']) ?></a></td>
      <td class="mono"><?= h($r['motif_repeat']) ?></td><td class="num"><?= (int)$r['pair_no'] ?></td>
      <td class="mono"><?= h($r['forward_primer']) ?></td><td class="num"><?= h($r['fwd_tm']) ?></td>
      <td class="mono"><?= h($r['reverse_primer']) ?></td><td class="num"><?= h($r['rev_tm']) ?></td>
      <td class="num"><?= (int)$r['product_size'] ?></td></tr><?php endforeach; ?>
  </table></div>
  <?= pager($total, $page) ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
