<?php
$page_title = 'Links'; $active = 'links';
require __DIR__ . '/includes/header.php';
$groups = [
  'Genomic resources & databases' => [
    ['NCBI', 'https://www.ncbi.nlm.nih.gov/', 'GenBank, SRA, BLAST and Taxonomy'],
    ['PlantTFDB', 'https://planttfdb.gao-lab.org/', 'Plant transcription factor database'],
    ['Pfam (InterPro)', 'https://www.ebi.ac.uk/interpro/', 'Protein families and domains'],
    ['Gene Ontology', 'http://geneontology.org/', 'GO terms and annotation'],
    ['KEGG', 'https://www.genome.jp/kegg/', 'Pathways and enzymes'],
    ['UniProt', 'https://www.uniprot.org/', 'Protein sequences and functions'],
  ],
  'Tools used' => [
    ['MISA', 'https://webblast.ipk-gatersleben.de/misa/', 'Microsatellite identification'],
    ['Primer3', 'https://primer3.ut.ee/', 'PCR primer design'],
    ['Trinity', 'https://github.com/trinityrnaseq/trinityrnaseq', 'De novo transcriptome assembly'],
    ['iTAK', 'http://itak.feilab.net/', 'Plant TF and kinase identification'],
    ['NCBI BLAST+', 'https://blast.ncbi.nlm.nih.gov/', 'Sequence similarity search'],
  ],
  'Institutions' => [
    ['ICAR', 'https://icar.org.in/', 'Indian Council of Agricultural Research'],
    ['ICAR-NBPGR', 'http://www.nbpgr.ernet.in/', 'National Bureau of Plant Genetic Resources'],
    ['ICAR-IISR, Kozhikode', 'https://spices.res.in/', 'Indian Institute of Spices Research'],
    ['ICAR Research Complex for NEH Region', 'https://kvkicarneh.org.in/', 'Umiam, Meghalaya'],
  ],
];
?>
<div class="crumbs">Home › Links</div>
<h1>Useful Links</h1>
<div class="grid g3">
<?php foreach ($groups as $g => $items): ?>
  <div class="card"><div class="card-h"><?= h($g) ?></div>
    <?php foreach ($items as [$n, $u, $d]): ?><p style="margin:0 0 12px"><a href="<?= h($u) ?>" target="_blank" rel="noopener"><b><?= h($n) ?></b> &#8599;</a><br><span class="hint"><?= h($d) ?></span></p><?php endforeach; ?>
  </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
