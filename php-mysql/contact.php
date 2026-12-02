<?php
$page_title = 'Contact Us'; $active = 'contact';
require __DIR__ . '/includes/header.php';
?>
<div class="crumbs">Home › Contact Us</div>
<h1>Contact Us</h1>
<div class="grid g2">
  <div class="card"><div class="card-h">Corresponding address</div>
    <p><b>Dr. [Principal Investigator]</b><br>[Designation]<br>[Department / Division]<br>[Institute name]<br>[City, State – PIN]<br>India</p>
    <table class="kv">
      <tr><th>E-mail</th><td><a href="mailto:ccaesiadb@example.org">ccaesiadb@example.org</a></td></tr>
      <tr><th>Phone</th><td>+91-XXXX-XXXXXX</td></tr>
      <tr><th>Web</th><td><?= h(($_SERVER['HTTP_HOST'] ?? 'localhost') . dirname($_SERVER['SCRIPT_NAME'] ?? '/')) ?></td></tr>
    </table></div>
  <div class="card"><div class="card-h">Citation</div>
    <p>If you use <?= SITE_NAME ?>, please cite:</p>
    <p style="background:var(--ice);padding:12px;border-radius:8px;border:1px solid var(--line)">
      [Authors] (<?= date('Y') ?>). <?= SITE_NAME ?>: a transcriptome-derived SSR marker and transcription factor database of <i>Curcuma caesia</i> Roxb. <i>[Journal]</i>, [Volume]: [Pages]. DOI: [xx.xxxx/xxxxx]</p>
    <p>For questions, data submission or bug reports, you can also use the <a href="feedback.php">Feedback</a> form.</p></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
