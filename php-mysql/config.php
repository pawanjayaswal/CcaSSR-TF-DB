<?php
/* ============================================================
 *  CcaesiaDB configuration
 *  DB_DRIVER = 'mysql'  -> production (MySQL / MariaDB via XAMPP/WAMP/LAMP)
 *  DB_DRIVER = 'sqlite' -> zero-setup demo (file data/ccaesia.sqlite)
 * ============================================================ */
define('DB_DRIVER', getenv('CCA_DB_DRIVER') ?: 'mysql');

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'ccaesia_db');
define('DB_USER', 'root');          // change for production
define('DB_PASS', '');              // change for production

define('SQLITE_PATH', __DIR__ . '/../data/ccaesia.sqlite');

define('SITE_NAME',  'CcaesiaDB');
define('SITE_TITLE', 'Curcuma caesia Transcriptome SSR & Transcription Factor Database');
define('ADMIN_PASSWORD', 'admin@123');   // CHANGE before deployment
define('ROWS_PER_PAGE', 25);

/* Optional: path to NCBI BLAST+ binaries; leave empty to use built-in similarity search */
define('BLAST_BIN', '');            // e.g. '/usr/bin' or 'C:/blast/bin'
