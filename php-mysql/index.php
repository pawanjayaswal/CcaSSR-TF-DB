<?php
$page_title = 'About'; $active = 'about';
require __DIR__ . '/includes/header.php';
$s = stats();
$types = q_all("SELECT ssr_type, COUNT(*) n FROM ssr GROUP BY ssr_type ORDER BY n DESC");
$maxT = max(array_column($types, 'n') ?: [1]);
?>
<section class="hero">
  <figure class="hero-fig">
    <img src="assets/img/curcuma_caesia.jpg" alt="Curcuma caesia (black turmeric) in bloom: pink coma bracts with yellow flowers above leaves with a dark purple midrib">
    <figcaption><i>Curcuma caesia</i> Roxb. in flower: pink coma bracts, yellow labellum and the characteristic purple-banded leaf midrib. Photo &copy; thinkinglaymen.org.in</figcaption>
  </figure>
  <div class="hero-text">
    <div class="card">
      <div class="card-h">Welcome to <?= SITE_NAME ?></div>
      <p class="lead"><b><?= SITE_NAME ?></b> is a relational web database of <b>transcriptome-derived simple sequence repeat (SSR) markers</b>,
        validated-design <b>primer pairs</b>, and <b>transcription factors (TFs)</b> of <i>Curcuma caesia</i> (black turmeric),
        a threatened medicinal and aromatic rhizomatous herb of the Zingiberaceae.</p>
      <p>The resource supports genetic diversity analysis, germplasm characterisation, linkage mapping and marker-assisted
        selection, and offers candidate regulators of the curcuminoid and terpenoid pathways.</p>
      <table class="taxon">
        <tr><td>Kingdom</td><td>Plantae</td></tr>
        <tr><td>Order / Family</td><td>Zingiberales / Zingiberaceae</td></tr>
        <tr><td>Genus / Species</td><td><i>Curcuma caesia</i> Roxb.</td></tr>
        <tr><td>Common names</td><td>Black turmeric, Kali haldi, Kala haldi</td></tr>
        <tr><td>Distribution (India)</td><td>NE India, West Bengal, Odisha, Bihar, Madhya Pradesh, Kerala</td></tr>
      </table>
    </div>
  </div>
</section>

<section class="grid g4" style="margin-bottom:24px">
  <div class="stat"><b><?= number_format($s['transcripts']) ?></b><span>SSR / TF-bearing transcripts</span></div>
  <div class="stat"><b><?= number_format($s['ssr']) ?></b><span>SSR markers (<?= number_format($s['perfect']) ?> perfect)</span></div>
  <div class="stat"><b><?= number_format($s['primers']) ?></b><span>Primer pairs (3 per SSR)</span></div>
  <div class="stat"><b><?= number_format($s['tf']) ?></b><span>Transcription factors in <?= $s['families'] ?> families</span></div>
</section>

<section class="grid g3" style="margin-bottom:24px">
  <a class="tile" href="ssr_search.php"><div class="ic">SSR</div><h3>SSR Search</h3><p>Search by SSR ID, repeat type, motif, annotation keyword, or motif + repeat number.</p></a>
  <a class="tile" href="primer_search.php"><div class="ic">5′3′</div><h3>Primer Search</h3><p>Three Primer3-designed pairs per marker with Tm, GC% and expected product size.</p></a>
  <a class="tile" href="tf.php"><div class="ic">TF</div><h3>Transcription Factors</h3><p>Browse MYB, bHLH, WRKY, NAC, AP2/ERF, bZIP and more, with best BLAST hit.</p></a>
  <a class="tile" href="go_search.php"><div class="ic">GO</div><h3>GO Search</h3><p>Find transcripts by GO ID or keyword across BP, MF and CC classes.</p></a>
  <a class="tile" href="blast.php"><div class="ic">≈</div><h3>BLAST</h3><p>Compare your nucleotide sequence against <i>C. caesia</i> transcripts.</p></a>
  <a class="tile" href="downloads.php"><div class="ic">⇩</div><h3>Downloads</h3><p>SSR tables, primer lists, TF FASTA by family and GO annotations.</p></a>
</section>

<section class="grid g2">
  <div class="card">
    <div class="card-h light">About the plant</div>
    <p><i>Curcuma caesia</i> is a perennial herb with a bluish-black rhizome that carries a strong camphoraceous aroma.
      Its rhizome is used in traditional medicine for asthma, bronchitis, wounds, inflammation, and gastric complaints,
      and its essential oil is rich in camphor, ar-turmerone, ar-curcumene and 1,8-cineole.</p>
    <p>The species is listed as threatened owing to over-harvesting and habitat loss. Molecular markers are needed
      to characterise and conserve its germplasm. Genic (EST/transcript) SSRs are co-dominant, reproducible and
      transferable across related <i>Curcuma</i> species.</p>
  </div>
  <div class="card">
    <div class="card-h light">SSR repeat-type distribution</div>
    <?php foreach ($types as $t): ?>
      <div class="hbar"><span><?= h($t['ssr_type']) ?>-nucleotide</span>
        <div class="track"><div class="fill" style="width:<?= round(100 * $t['n'] / $maxT) ?>%"></div></div>
        <span class="v"><?= number_format($t['n']) ?></span></div>
    <?php endforeach; ?>
    <p class="hint">More charts on the <a href="statistics.php">Statistics</a> page.</p>
  </div>
</section>

<div class="card">
  <div class="card-h light">Pipeline used to build the database</div>
  <ol class="steps">
    <li><b>RNA-Seq &amp; assembly</b>: Illumina paired-end reads, quality-filtered (Trimmomatic) and <i>de novo</i> assembled (Trinity); redundancy removed (CD-HIT-EST).</li>
    <li><b>SSR mining</b>: MISA with thresholds mono ≥10, di ≥6, tri–hexa ≥5 repeats; compound SSRs defined by ≤100 bp interruption.</li>
    <li><b>Primer design</b>: Primer3 (18–24 nt, Tm 55–65 °C, GC 40–60%, product 100–300 bp); three pairs per SSR.</li>
    <li><b>Transcription factors</b>: iTAK / PlantTFDB family assignment with BLASTx confirmation.</li>
    <li><b>Annotation</b>: BLASTx (NR, Swiss-Prot), Pfam domains, EC numbers, and Gene Ontology (Blast2GO).</li>
    <li><b>Database</b>: three-tier architecture: HTML/CSS/JS client, PHP server layer, MySQL relational store.</li>
  </ol>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
