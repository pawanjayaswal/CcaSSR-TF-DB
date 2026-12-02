-- =====================================================================
--  CcaesiaDB : Curcuma caesia Transcriptome SSR & Transcription Factor DB
--  MySQL / MariaDB schema  (import in phpMyAdmin or: mysql -u root -p < schema_mysql.sql)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS ccaesia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ccaesia_db;

DROP TABLE IF EXISTS primers, go_terms, tf, ssr, transcripts, tf_family, feedback;

CREATE TABLE transcripts (
  transcript_id VARCHAR(40)  NOT NULL PRIMARY KEY,
  length        INT          NOT NULL,
  gc_content    DECIMAL(5,2) NOT NULL,
  annotation    VARCHAR(255) DEFAULT NULL,
  pfam          VARCHAR(120) DEFAULT NULL,
  ec_number     VARCHAR(40)  DEFAULT NULL,
  sequence      MEDIUMTEXT   NOT NULL,
  FULLTEXT KEY ft_annotation (annotation)
) ENGINE=InnoDB;

CREATE TABLE ssr (
  ssr_id        VARCHAR(40)  NOT NULL PRIMARY KEY,
  transcript_id VARCHAR(40)  NOT NULL,
  ssr_type      ENUM('Mono','Di','Tri','Tetra','Penta','Hexa','Compound') NOT NULL,
  motif_repeat  VARCHAR(80)  NOT NULL,          -- e.g. (AG)8
  motif         VARCHAR(12)  NOT NULL,          -- e.g. AG
  repeat_count  INT          NOT NULL,
  ssr_length    INT          NOT NULL,
  start_pos     INT          NOT NULL,
  end_pos       INT          NOT NULL,
  is_perfect    TINYINT(1)   NOT NULL DEFAULT 1,
  KEY idx_type (ssr_type), KEY idx_motif (motif), KEY idx_tr (transcript_id),
  CONSTRAINT fk_ssr_tr FOREIGN KEY (transcript_id) REFERENCES transcripts(transcript_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE primers (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  ssr_id         VARCHAR(40) NOT NULL,
  pair_no        TINYINT     NOT NULL,
  forward_primer VARCHAR(40) NOT NULL,
  reverse_primer VARCHAR(40) NOT NULL,
  fwd_tm         DECIMAL(4,1), rev_tm DECIMAL(4,1),
  fwd_gc         DECIMAL(5,2), rev_gc DECIMAL(5,2),
  product_size   INT,
  KEY idx_ssr (ssr_id),
  CONSTRAINT fk_pr_ssr FOREIGN KEY (ssr_id) REFERENCES ssr(ssr_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE go_terms (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  transcript_id VARCHAR(40) NOT NULL,
  go_id         VARCHAR(12) NOT NULL,
  go_term       VARCHAR(200) NOT NULL,
  go_class      ENUM('BP','MF','CC') NOT NULL,
  KEY idx_go (go_id), KEY idx_tr (transcript_id),
  CONSTRAINT fk_go_tr FOREIGN KEY (transcript_id) REFERENCES transcripts(transcript_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tf_family (
  family      VARCHAR(30)  NOT NULL PRIMARY KEY,
  description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE tf (
  tf_id         VARCHAR(40) NOT NULL PRIMARY KEY,
  transcript_id VARCHAR(40) NOT NULL,
  family        VARCHAR(30) NOT NULL,
  best_hit      VARCHAR(200),
  hit_species   VARCHAR(100),
  evalue        VARCHAR(20),
  identity      DECIMAL(5,2),
  length        INT,
  KEY idx_fam (family),
  CONSTRAINT fk_tf_tr  FOREIGN KEY (transcript_id) REFERENCES transcripts(transcript_id) ON DELETE CASCADE,
  CONSTRAINT fk_tf_fam FOREIGN KEY (family) REFERENCES tf_family(family)
) ENGINE=InnoDB;

CREATE TABLE feedback (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  institution VARCHAR(200),
  subject     VARCHAR(200),
  message     TEXT NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Read-only web user (recommended)
-- CREATE USER 'ccaesia_web'@'localhost' IDENTIFIED BY 'change_me';
-- GRANT SELECT ON ccaesia_db.* TO 'ccaesia_web'@'localhost';
-- GRANT INSERT ON ccaesia_db.feedback TO 'ccaesia_web'@'localhost';
