</main>
<footer class="footer">
  <div class="wrap foot-grid">
    <div>
      <h4><?= SITE_NAME ?></h4>
      <p><?= h(SITE_TITLE) ?>. A web resource of genic SSR markers, primer pairs, transcription factors and functional annotation derived from the leaf/rhizome transcriptome of <i>Curcuma caesia</i>.</p>
    </div>
    <div>
      <h4>Database</h4>
      <a href="<?= $base ?? '' ?>ssr_search.php">SSR Search</a>
      <a href="<?= $base ?? '' ?>primer_search.php">Primer Search</a>
      <a href="<?= $base ?? '' ?>tf.php">Transcription Factors</a>
      <a href="<?= $base ?? '' ?>go_search.php">GO Search</a>
    </div>
    <div>
      <h4>Resources</h4>
      <a href="<?= $base ?? '' ?>downloads.php">Downloads</a>
      <a href="<?= $base ?? '' ?>blast.php">BLAST</a>
      <a href="<?= $base ?? '' ?>tutorial.php">Tutorial</a>
      <a href="<?= $base ?? '' ?>contact.php">Contact Us</a>
    </div>
  </div>
  <div class="copy">
    <div class="wrap">&copy; <?= date('Y') ?> <?= SITE_NAME ?> &middot; Best viewed in Chrome, Firefox or Edge at 1280&times;800 or above &middot; Powered by PHP &amp; <?= DB_DRIVER === 'sqlite' ? 'SQLite' : 'MySQL' ?></div>
  </div>
</footer>
<script src="<?= $base ?? '' ?>assets/js/main.js"></script>
</body>
</html>
