<?php
$page_title = 'SSR Details'; $active = 'ssr';
require __DIR__ . '/includes/header.php';
$id = g('id');
$s = q_one('SELECT s.*, t.annotation, t.length tlen, t.gc_content, t.sequence FROM ssr s JOIN transcripts t ON t.transcript_id = s.transcript_id WHERE s.ssr_id = ?', [$id]);
?>
<div class="crumbs">Home › Database › <a href="ssr_search.php">SSR Search</a> › <?= h($id) ?></div>
<?php if (!$s): ?>
  <h1>SSR not found</h1><div class="alert err">No SSR with ID <b><?= h($id) ?></b>. <a href="ssr_search.php">Back to search</a>.</div>
<?php else:
  $primers = q_all('SELECT * FROM primers WHERE ssr_id = ? ORDER BY pair_no', [$id]); ?>
  <h1>SSR marker <span class="mono"><?= h($s['ssr_id']) ?></span></h1>
  <div class="grid g2">
    <div class="card"><div class="card-h">SSR information</div>
      <table class="kv">
        <tr><th>SSR ID</th><td class="mono"><?= h($s['ssr_id']) ?></td></tr>
        <tr><th>Transcript ID</th><td class="mono"><a href="transcript.php?id=<?= urlencode($s['transcript_id']) ?>"><?= h($s['transcript_id']) ?></a></td></tr>
        <tr><th>SSR type</th><td><?= h($s['ssr_type']) ?></td></tr>
        <tr><th>Motif / repeat</th><td class="mono"><?= h($s['motif_repeat']) ?></td></tr>
        <tr><th>Repeat number</th><td><?= (int)$s['repeat_count'] ?></td></tr>
        <tr><th>SSR length</th><td><?= (int)$s['ssr_length'] ?> bp</td></tr>
        <tr><th>Position in transcript</th><td><?= (int)$s['start_pos'] ?> – <?= (int)$s['end_pos'] ?></td></tr>
        <tr><th>Perfect repeat</th><td><?= $s['is_perfect'] ? '<span class="badge ok">Yes</span>' : '<span class="badge">No (imperfect/compound)</span>' ?></td></tr>
      </table>
    </div>
    <div class="card"><div class="card-h">Source transcript</div>
      <table class="kv">
        <tr><th>Annotation</th><td><?= h($s['annotation']) ?></td></tr>
        <tr><th>Transcript length</th><td><?= number_format($s['tlen']) ?> bp</td></tr>
        <tr><th>GC content</th><td><?= h($s['gc_content']) ?> %</td></tr>
      </table>
      <p style="margin-top:14px"><a class="btn btn-outline btn-sm" href="transcript.php?id=<?= urlencode($s['transcript_id']) ?>">Full annotation, GO &amp; Pfam &rarr;</a></p>
    </div>
  </div>

  <div class="card" id="primers"><div class="card-h">Primer details (3 pairs)</div>
    <div class="tbl-wrap"><table class="data">
      <tr><th>Pair</th><th>Forward primer (5′→3′)</th><th>Tm °C</th><th>GC %</th><th>Reverse primer (5′→3′)</th><th>Tm °C</th><th>GC %</th><th>Product (bp)</th></tr>
      <?php foreach ($primers as $p): ?><tr>
        <td class="num"><?= (int)$p['pair_no'] ?></td>
        <td class="mono"><?= h($p['forward_primer']) ?></td><td class="num"><?= h($p['fwd_tm']) ?></td><td class="num"><?= h($p['fwd_gc']) ?></td>
        <td class="mono"><?= h($p['reverse_primer']) ?></td><td class="num"><?= h($p['rev_tm']) ?></td><td class="num"><?= h($p['rev_gc']) ?></td>
        <td class="num"><?= (int)$p['product_size'] ?></td>
      </tr><?php endforeach; ?>
    </table></div>
  </div>

  <div class="card"><div class="card-h">Transcript sequence (SSR highlighted)</div>
    <p><button class="btn btn-outline btn-sm" data-copy="#seq">Copy sequence</button>
       <a class="btn btn-outline btn-sm" href="export.php?type=fasta&id=<?= urlencode($s['transcript_id']) ?>">Download FASTA</a></p>
    <pre class="seq" id="seq"><?= highlight_seq($s['sequence'], (int)$s['start_pos'], (int)$s['end_pos']) ?></pre>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
