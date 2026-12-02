<?php
$page_title = 'BLAST'; $active = 'blast';
require __DIR__ . '/includes/header.php';

$query = p('query'); $evalue = p('evalue', '1e-5'); $results = []; $err = ''; $engine = '';
$example = q_one("SELECT transcript_id, sequence FROM transcripts ORDER BY transcript_id LIMIT 1");
$exSeq = $example ? substr($example['sequence'], 50, 300) : '';

function parse_fasta(string $in): string {
    $lines = preg_split('/\r?\n/', trim($in));
    $seq = '';
    foreach ($lines as $l) if ($l !== '' && $l[0] !== '>') $seq .= $l;
    return strtoupper(preg_replace('/[^ACGTNacgtn]/', '', $seq));
}
function revcomp(string $s): string { return strrev(strtr($s, 'ACGTN', 'TGCAN')); }

/** NCBI BLAST+ (if configured) */
function run_blastplus(string $seq, string $ev): array {
    $bin = rtrim(BLAST_BIN, '/\\');
    $dbdir = __DIR__ . '/../data/blastdb'; @mkdir($dbdir, 0775, true);
    $db = "$dbdir/ccaesia";
    if (!file_exists("$db.nsq") && !file_exists("$db.00.nsq")) {
        $fh = fopen("$dbdir/ccaesia.fa", 'w');
        foreach (q('SELECT transcript_id, annotation, sequence FROM transcripts') as $r) fwrite($fh, ">{$r['transcript_id']} {$r['annotation']}\n" . wrap_seq($r['sequence']) . "\n");
        fclose($fh);
        exec(escapeshellarg("$bin/makeblastdb") . ' -in ' . escapeshellarg("$dbdir/ccaesia.fa") . ' -dbtype nucl -out ' . escapeshellarg($db) . ' 2>&1');
    }
    $qf = tempnam(sys_get_temp_dir(), 'bq'); file_put_contents($qf, ">query\n$seq\n");
    $cmd = escapeshellarg("$bin/blastn") . ' -query ' . escapeshellarg($qf) . ' -db ' . escapeshellarg($db)
         . ' -evalue ' . escapeshellarg($ev) . ' -max_target_seqs 25 -outfmt "6 sseqid pident length qstart qend sstart send evalue bitscore"';
    exec($cmd . ' 2>&1', $out); unlink($qf);
    $res = [];
    foreach ($out as $l) { $c = explode("\t", $l); if (count($c) < 9) continue;
        $res[] = ['id' => $c[0], 'ident' => (float)$c[1], 'alen' => (int)$c[2], 'q' => "$c[3]–$c[4]", 's' => "$c[5]–$c[6]", 'strand' => $c[5] <= $c[6] ? 'Plus' : 'Minus', 'evalue' => $c[7], 'score' => $c[8]]; }
    return $res;
}

/** Built-in seed-and-extend (k-mer diagonal) search — no external software needed */
function run_builtin(string $seq): array {
    $k = 11; $res = [];
    $qk = [];
    foreach (['Plus' => $seq, 'Minus' => revcomp($seq)] as $strand => $qs)
        for ($i = 0; $i + $k <= strlen($qs); $i++) $qk[$strand][substr($qs, $i, $k)][] = $i;
    foreach (q('SELECT transcript_id, annotation, sequence FROM transcripts') as $t) {
        $s = $t['sequence']; $best = null;
        foreach ($qk as $strand => $idx) {
            $diag = [];
            for ($j = 0; $j + $k <= strlen($s); $j++) {
                $w = substr($s, $j, $k);
                if (isset($idx[$w])) foreach ($idx[$w] as $i) { $d = $j - $i; $diag[$d] = ($diag[$d] ?? 0) + 1; }
            }
            if (!$diag) continue;
            arsort($diag); $d = array_key_first($diag); $hits = $diag[$d];
            if ($hits < 3) continue;
            $qs = $strand === 'Plus' ? $seq : revcomp($seq);
            $qa = max(0, -$d); $sa = max(0, $d); $len = min(strlen($qs) - $qa, strlen($s) - $sa);
            $m = 0; for ($x = 0; $x < $len; $x++) if ($qs[$qa + $x] === $s[$sa + $x]) $m++;
            $score = $m * 2 - ($len - $m) * 3;
            if (!$best || $score > $best['score'])
                $best = ['id' => $t['transcript_id'], 'annot' => $t['annotation'], 'ident' => round(100 * $m / max(1, $len), 2), 'alen' => $len,
                         'q' => ($strand === 'Plus' ? $qa + 1 : strlen($qs) - $qa - $len + 1) . '–' . ($strand === 'Plus' ? $qa + $len : strlen($qs) - $qa),
                         's' => ($sa + 1) . '–' . ($sa + $len), 'strand' => $strand, 'seeds' => $hits, 'score' => $score];
        }
        if ($best && $best['score'] > 0) $res[] = $best;
    }
    usort($res, fn($a, $b) => $b['score'] <=> $a['score']);
    return array_slice($res, 0, 25);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seq = parse_fasta($query);
    if (strlen($seq) < 30) $err = 'Please paste a nucleotide sequence of at least 30 bases.';
    elseif (strlen($seq) > 20000) $err = 'Query too long (max 20,000 bases).';
    else {
        if (BLAST_BIN !== '' && is_file(rtrim(BLAST_BIN, '/\\') . '/blastn' . (PHP_OS_FAMILY === 'Windows' ? '.exe' : ''))) {
            $engine = 'NCBI BLAST+ blastn'; $results = run_blastplus($seq, $evalue);
            $ann = [];
            foreach ($results as &$r) { $r['annot'] = $ann[$r['id']] ??= (string) q_val('SELECT annotation FROM transcripts WHERE transcript_id = ?', [$r['id']]); }
        } else { $engine = 'built-in k-mer seed &amp; extend (11-mer, ungapped)'; $results = run_builtin($seq); }
    }
}
?>
<div class="crumbs">Home › BLAST</div>
<h1>Sequence Similarity Search (BLASTN)</h1>
<p class="lead">Compare a nucleotide sequence (raw or FASTA) against the <i>Curcuma caesia</i> SSR/TF transcript set.</p>
<div class="card">
  <form method="post">
    <div class="field"><label for="query">Query sequence</label>
      <textarea class="seq" id="query" name="query" placeholder=">my_sequence&#10;ATGGCTAGCTAGG..."><?= h($query) ?></textarea></div>
    <div class="form-row" style="margin-top:12px">
      <div class="field" style="max-width:200px"><label>E-value (BLAST+ only)</label>
        <select name="evalue"><?php foreach (['10', '1', '1e-3', '1e-5', '1e-10', '1e-20'] as $e): ?><option <?= $evalue === $e ? 'selected' : '' ?>><?= $e ?></option><?php endforeach; ?></select></div>
      <button class="btn" type="submit">Run BLAST</button>
      <button class="btn btn-outline" type="button" onclick="loadExample('ex')">Load example</button>
      <button class="btn btn-outline" type="reset">Clear</button>
    </div>
    <pre id="ex" hidden>&gt;example_from_<?= h($example['transcript_id'] ?? '') ?>&#10;<?= h(wrap_seq($exSeq)) ?></pre>
  </form>
</div>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$err): ?>
  <div class="resbar"><h2>Hits <span class="badge"><?= count($results) ?></span></h2><span class="hint">Engine: <?= $engine ?></span></div>
  <?php if (!$results): ?><div class="alert info">No significant similarity found.</div><?php else: ?>
  <div class="tbl-wrap"><table class="data">
    <tr><th>#</th><th>Subject (transcript)</th><th>Annotation</th><th>Identity %</th><th>Align. length</th><th>Query</th><th>Subject</th><th>Strand</th><th><?= isset($results[0]['evalue']) ? 'E-value' : 'Seed hits' ?></th><th>Score</th></tr>
    <?php foreach ($results as $i => $r): ?><tr><td class="num"><?= $i + 1 ?></td>
      <td class="mono"><a href="transcript.php?id=<?= urlencode($r['id']) ?>"><?= h($r['id']) ?></a></td><td><?= h($r['annot'] ?? '') ?></td>
      <td class="num"><?= h($r['ident']) ?></td><td class="num"><?= (int)$r['alen'] ?></td><td class="mono"><?= h($r['q']) ?></td><td class="mono"><?= h($r['s']) ?></td>
      <td><?= h($r['strand']) ?></td><td class="mono"><?= h($r['evalue'] ?? $r['seeds']) ?></td><td class="num"><?= h($r['score']) ?></td></tr><?php endforeach; ?>
  </table></div><?php endif; ?>
<?php endif; ?>
<div class="alert info">To use NCBI BLAST+ instead of the built-in search, install BLAST+ on the server and set <code>BLAST_BIN</code> in <code>config.php</code>. The BLAST database is built automatically on first use.</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
