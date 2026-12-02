<?php
$page_title = 'Tutorial'; $active = 'tutorial';
require __DIR__ . '/includes/header.php';
$ex = q_one('SELECT ssr_id, transcript_id, motif FROM ssr ORDER BY ssr_id LIMIT 1') ?: ['ssr_id' => 'CcaSSR_000001', 'transcript_id' => 'CcaTr_000001', 'motif' => 'AG'];
?>
<div class="crumbs">Home › Tutorial</div>
<h1>How to use <?= SITE_NAME ?></h1>
<div class="grid g2">
  <div class="card"><div class="card-h">1. Search SSR markers</div>
    <ol class="steps">
      <li>Open <a href="ssr_search.php">Database › SSR Search</a>.</li>
      <li>Choose a tab: <b>SSR ID</b> (e.g. <code><?= h($ex['ssr_id']) ?></code>), <b>SSR type</b> (Mono–Hexa, Compound), <b>Motif</b> (e.g. <code><?= h($ex['motif']) ?></code>), <b>Annotation</b> keyword, or <b>Motif + Repeat</b> range.</li>
      <li>Press <b>Search</b>. Results show SSR ID, transcript, motif, repeat number, length and annotation.</li>
      <li>Click the SSR ID to view <b>three primer pairs</b> and the transcript with the repeat highlighted.</li>
      <li>Use <b>Export results (CSV)</b> to download exactly what you searched.</li>
    </ol></div>
  <div class="card"><div class="card-h">2. Perfect SSRs and primers</div>
    <ol class="steps">
      <li><a href="perfect_ssr.php">Perfect SSR Search</a> lists uninterrupted di- to hexa-nucleotide repeats, longest first.</li>
      <li><a href="primer_search.php">Primer Search</a> filters primers by amplicon size, SSR type, pair number, or a primer sub-sequence.</li>
      <li>Pick primers with product 100–300 bp and Tm within 2 °C of each other for multiplexing.</li>
    </ol></div>
  <div class="card"><div class="card-h">3. Transcription factors</div>
    <ol class="steps">
      <li>Open <a href="tf.php">Transcription Factors</a>. Each family tile shows its member count.</li>
      <li>Click a family (e.g. MYB, bHLH, WRKY) to list members with the best BLASTx hit, E-value and identity.</li>
      <li>Download the family as <b>FASTA</b> for phylogeny or expression work.</li>
    </ol></div>
  <div class="card"><div class="card-h">4. GO, BLAST and downloads</div>
    <ol class="steps">
      <li><a href="go_search.php">GO Search</a>: enter a GO ID (e.g. <code>GO:0016114</code>) or keyword (e.g. <i>terpenoid</i>).</li>
      <li><a href="blast.php">BLAST</a>: paste a nucleotide sequence, or click <b>Load example</b>, then <b>Run BLAST</b>.</li>
      <li><a href="downloads.php">Download</a>: full SSR, primer, TF, GO tables and FASTA files.</li>
    </ol></div>
</div>
<div class="card"><div class="card-h light">Glossary</div>
  <table class="kv">
    <tr><th>SSR</th><td>Simple Sequence Repeat (microsatellite): tandem repeats of 1–6 bp motifs.</td></tr>
    <tr><th>Perfect / imperfect</th><td>Perfect = uninterrupted repeat; imperfect = repeat interrupted by a base substitution.</td></tr>
    <tr><th>Compound SSR</th><td>Two or more SSRs separated by ≤100 bp, e.g. <code>(AG)8-(CCG)5</code>.</td></tr>
    <tr><th>Tm</th><td>Primer melting temperature (°C).</td></tr>
    <tr><th>Transcription factor</th><td>Protein that binds DNA and regulates gene transcription.</td></tr>
    <tr><th>GO</th><td>Gene Ontology: BP (Biological Process), MF (Molecular Function), CC (Cellular Component).</td></tr>
  </table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
