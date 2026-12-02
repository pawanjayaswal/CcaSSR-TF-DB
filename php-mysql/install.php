<?php
/* =====================================================================
 *  One-click installer: creates database + tables and loads data/*.csv
 *  Works for MySQL/MariaDB (default) and SQLite (demo).
 *  CLI:  php install.php            Browser: /install.php (admin password)
 * ===================================================================== */
require_once __DIR__ . '/config.php';
$cli = PHP_SAPI === 'cli';

function ddl(string $drv): array {
    $ai   = $drv === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
    $text = $drv === 'sqlite' ? 'TEXT' : 'MEDIUMTEXT';
    $eng  = $drv === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
    $ts   = $drv === 'sqlite' ? "TEXT DEFAULT (datetime('now'))" : 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP';
    return [
        'DROP TABLE IF EXISTS primers', 'DROP TABLE IF EXISTS go_terms', 'DROP TABLE IF EXISTS tf',
        'DROP TABLE IF EXISTS ssr', 'DROP TABLE IF EXISTS transcripts', 'DROP TABLE IF EXISTS tf_family',
        'DROP TABLE IF EXISTS feedback',
        "CREATE TABLE transcripts (transcript_id VARCHAR(40) NOT NULL PRIMARY KEY, length INT NOT NULL,
            gc_content DECIMAL(5,2) NOT NULL, annotation VARCHAR(255), pfam VARCHAR(120), ec_number VARCHAR(40),
            sequence $text NOT NULL)$eng",
        "CREATE TABLE ssr (ssr_id VARCHAR(40) NOT NULL PRIMARY KEY, transcript_id VARCHAR(40) NOT NULL,
            ssr_type VARCHAR(10) NOT NULL, motif_repeat VARCHAR(80) NOT NULL, motif VARCHAR(12) NOT NULL,
            repeat_count INT NOT NULL, ssr_length INT NOT NULL, start_pos INT NOT NULL, end_pos INT NOT NULL,
            is_perfect SMALLINT NOT NULL DEFAULT 1,
            FOREIGN KEY (transcript_id) REFERENCES transcripts(transcript_id) ON DELETE CASCADE)$eng",
        "CREATE TABLE primers (id $ai, ssr_id VARCHAR(40) NOT NULL, pair_no SMALLINT NOT NULL,
            forward_primer VARCHAR(40) NOT NULL, reverse_primer VARCHAR(40) NOT NULL,
            fwd_tm DECIMAL(4,1), rev_tm DECIMAL(4,1), fwd_gc DECIMAL(5,2), rev_gc DECIMAL(5,2), product_size INT,
            FOREIGN KEY (ssr_id) REFERENCES ssr(ssr_id) ON DELETE CASCADE)$eng",
        "CREATE TABLE go_terms (id $ai, transcript_id VARCHAR(40) NOT NULL, go_id VARCHAR(12) NOT NULL,
            go_term VARCHAR(200) NOT NULL, go_class VARCHAR(2) NOT NULL,
            FOREIGN KEY (transcript_id) REFERENCES transcripts(transcript_id) ON DELETE CASCADE)$eng",
        "CREATE TABLE tf_family (family VARCHAR(30) NOT NULL PRIMARY KEY, description VARCHAR(255))$eng",
        "CREATE TABLE tf (tf_id VARCHAR(40) NOT NULL PRIMARY KEY, transcript_id VARCHAR(40) NOT NULL,
            family VARCHAR(30) NOT NULL, best_hit VARCHAR(200), hit_species VARCHAR(100), evalue VARCHAR(20),
            identity DECIMAL(5,2), length INT,
            FOREIGN KEY (transcript_id) REFERENCES transcripts(transcript_id) ON DELETE CASCADE,
            FOREIGN KEY (family) REFERENCES tf_family(family))$eng",
        "CREATE TABLE feedback (id $ai, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL,
            institution VARCHAR(200), subject VARCHAR(200), message TEXT NOT NULL, created_at $ts)$eng",
        'CREATE INDEX idx_ssr_type ON ssr(ssr_type)', 'CREATE INDEX idx_ssr_motif ON ssr(motif)',
        'CREATE INDEX idx_ssr_tr ON ssr(transcript_id)', 'CREATE INDEX idx_pr_ssr ON primers(ssr_id)',
        'CREATE INDEX idx_go_id ON go_terms(go_id)', 'CREATE INDEX idx_go_tr ON go_terms(transcript_id)',
        'CREATE INDEX idx_tf_fam ON tf(family)',
    ];
}

function load_csv(PDO $pdo, string $table, string $file): int {
    $fh = fopen($file, 'r');
    $cols = fgetcsv($fh, 0, ',', '"', '\\');
    $sql = "INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')';
    $st = $pdo->prepare($sql); $n = 0;
    $pdo->beginTransaction();
    while (($r = fgetcsv($fh, 0, ',', '"', '\\')) !== false) { if (count($r) === count($cols)) { $st->execute($r); $n++; } }
    $pdo->commit(); fclose($fh);
    return $n;
}

function run_install(): array {
    $log = [];
    if (DB_DRIVER === 'sqlite') {
        if (file_exists(SQLITE_PATH)) unlink(SQLITE_PATH);
        $pdo = new PDO('sqlite:' . SQLITE_PATH);
    } else {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
        $pdo->exec('USE `' . DB_NAME . '`');
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    foreach (ddl(DB_DRIVER) as $s) $pdo->exec($s);
    $log[] = 'Tables created (' . DB_DRIVER . ').';
    if (DB_DRIVER !== 'sqlite') $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    foreach (['tf_family', 'transcripts', 'ssr', 'primers', 'go_terms', 'tf'] as $t) {
        $f = __DIR__ . "/../data/$t.csv";
        if (is_file($f)) $log[] = sprintf('%-12s %6d rows loaded', $t, load_csv($pdo, $t, $f));
        else $log[] = "$t: data/$t.csv not found (skipped)";
    }
    return $log;
}

if ($cli) {
    try { foreach (run_install() as $l) echo $l, PHP_EOL; echo "Done.\n"; }
    catch (Throwable $e) { fwrite(STDERR, 'ERROR: ' . $e->getMessage() . PHP_EOL); exit(1); }
    exit;
}

$msg = []; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['pw'] ?? '') !== ADMIN_PASSWORD) $err = 'Wrong admin password.';
    else { try { $msg = run_install(); } catch (Throwable $e) { $err = $e->getMessage(); } }
}
?><!doctype html><html><head><meta charset="utf-8"><title>Install CcaesiaDB</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<main class="wrap main" style="max-width:720px">
<div class="card"><div class="card-h">CcaesiaDB Installer</div>
<p>This will <b>(re)create all tables</b> in <code><?= DB_DRIVER === 'sqlite' ? 'SQLite: data/ccaesia.sqlite' : 'MySQL: ' . DB_NAME . '@' . DB_HOST ?></code>
and load the CSV files from <code>../data/</code>. Existing data will be replaced.</p>
<?php if ($err): ?><div class="alert err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if ($msg): ?><div class="alert ok"><pre style="margin:0"><?= htmlspecialchars(implode("\n", $msg)) ?></pre></div>
<p><a class="btn" href="index.php">Open the database &rarr;</a></p>
<p class="hint">For security, delete or rename <code>install.php</code> after installation.</p><?php else: ?>
<form method="post"><div class="form-row"><div class="field"><label>Admin password (config.php)</label>
<input type="password" name="pw" required></div><button class="btn">Install now</button></div></form><?php endif; ?>
</div></main></body></html>
