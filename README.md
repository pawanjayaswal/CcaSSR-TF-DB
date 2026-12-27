<p align="center"><img src="assets/img/logo.png" alt="CcaSSR-TF-DB logo" width="420"></p>

# CcaSSR-TF-DB

## SSR & Transcription Factor Database of Black Turmeric (*Curcuma caesia*)

[![Website](https://img.shields.io/badge/Website-GitHub%20Pages-0b4fa8)](https://pawanjayaswal.github.io/CcaSSR-TF-DB/)
[![Data](https://img.shields.io/badge/Data-CSV-1565c0)](data/)

**Live database:** https://pawanjayaswal.github.io/CcaSSR-TF-DB/

A web resource of transcriptome-derived **simple sequence repeat (SSR) markers**, **primer pairs**,
**transcription factors (TFs)** and **Gene Ontology** annotation of *Curcuma caesia* Roxb. (black turmeric).


---

### Website pages

| Page | Link |
|---|---|
| About (home) | [index.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/) |
| SSR Search | [ssr_search.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/ssr_search.html) |
| Perfect SSR Search | [perfect_ssr.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/perfect_ssr.html) |
| Primer Search | [primer_search.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/primer_search.html) |
| Transcription Factors | [tf.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/tf.html) |
| GO Search | [go_search.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/go_search.html) |
| Browse Transcripts | [browse.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/browse.html) |
| Statistics | [statistics.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/statistics.html) |
| BLAST | [blast.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/blast.html) |
| Tutorial | [tutorial.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/tutorial.html) |
| Download | [downloads.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/downloads.html) |
| Feedback | [feedback.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/feedback.html) |
| Links · Team · Contact Us | [links.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/links.html) · [team.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/team.html) · [contact.html](https://pawanjayaswal.github.io/CcaSSR-TF-DB/contact.html) |

Record pages use stable, shareable addresses, for example
`ssr.html?id=NODE_484_length_451_cov_24.251323_SSR3`, `transcript.html?id=NODE_484_length_451_cov_24.251323`, `tf.html?family=MYB`.

---

### Repository structure

```
CcaSSR-TF-DB/
├── index.html … contact.html   Static website pages (served by GitHub Pages)
├── 404.html                     Not-found page; redirects old *.php links to *.html
├── assets/
│   ├── css/style.css            Blue & white theme (shared by both versions)
│   ├── js/core.js               Data loading, search, tables, export (runs in the browser)
│   └── img/                     Curcuma caesia photo, favicon
├── data/                        ★ Single source of truth (CSV)
│   ├── transcripts.csv          transcript_id, length, gc_content, annotation, pfam, ec_number, sequence
│   ├── ssr.csv                  ssr_id, transcript_id, ssr_type, motif_repeat, motif, repeat_count, ssr_length, start_pos, end_pos, is_perfect
│   ├── primers.csv              ssr_id, pair_no, forward_primer, reverse_primer, fwd_tm, rev_tm, fwd_gc, rev_gc, product_size
│   ├── go_terms.csv             transcript_id, go_id, go_term, go_class (BP/MF/CC)
│   ├── tf_family.csv            family, description
│   └── tf.csv                   tf_id, transcript_id, family, best_hit, hit_species, evalue, identity, length
└── php-mysql/                   Server version: PHP + MySQL (XAMPP / LAMP), reads ../data/
    ├── install.php              Creates the MySQL database and loads ../data/*.csv
    ├── config.php               Database settings
    ├── admin/                   Password-protected CSV upload + feedback viewer
    └── sql/                     schema_mysql.sql, sample_data_mysql.sql
```

Both versions read the **same `data/` folder**, so updating the CSV files updates the website.

---

### Publishing on GitHub Pages (one-time)

1. Repository **Settings → Pages**.
2. **Source:** *Deploy from a branch* → Branch **`main`**, folder **`/ (root)`** → **Save**.
3. After about a minute the site is live at
   **https://pawanjayaswal.github.io/CcaSSR-TF-DB/**
4. Optional: on the repository home page, click the ⚙ next to **About** and tick
   *Use your GitHub Pages website* so the link appears at the top of the repository.

The file `.nojekyll` makes GitHub serve the files exactly as they are.

---

### Updating the data

1. Put the raw result files in one folder: `transcripts.csv`, `ssr.csv`, `primers.csv`, `goterms.csv`, `tf.csv`, `tf_family.csv`.
2. Run `python3 tools/build_data.py <that folder>`. It checks the IDs and rebuilds everything in `data/`,
   including `transcripts_index.csv` and `data/seq/`, which the web pages read.
3. Commit and push with git (`transcripts.csv` is over GitHub's 25 MB browser-upload limit).

Tool mapping: MISA `.misa` → `ssr.csv` · Primer3 → `primers.csv` · iTAK / PlantTFDB → `tf.csv`
· Blast2GO → `go_terms.csv` · BLASTx / Pfam / EC → `transcripts.csv`.

---

### Running locally

**Static site** (browsers block CSV loading from `file://`, so use a small web server):
```bash
cd CcaSSR-TF-DB
python -m http.server 8000
# open http://localhost:8000
```

**PHP + MySQL version** (XAMPP / LAMP, PHP 7.4+ with pdo_mysql):
1. Copy the whole repository folder into `htdocs/` (keep `data/` next to `php-mysql/`).
2. Edit `php-mysql/config.php` (DB user / password, **change `ADMIN_PASSWORD`**).
3. Open `http://localhost/CcaSSR-TF-DB/php-mysql/install.php` and click *Install now*.
4. Open `http://localhost/CcaSSR-TF-DB/php-mysql/`; then delete `install.php`.

Zero-setup PHP demo without MySQL:
`cd php-mysql && CCA_DB_DRIVER=sqlite php install.php && CCA_DB_DRIVER=sqlite php -S localhost:8080`

---

### Static site vs. PHP version

| Feature | GitHub Pages (static) | php-mysql |
|---|---|---|
| All searches, record pages, statistics | ✓ (in browser) | ✓ (SQL queries) |
| CSV / FASTA downloads | ✓ | ✓ |
| BLAST | built-in 11-mer search | built-in, or NCBI BLAST+ if installed |
| Feedback | opens a GitHub issue or e-mail | stored in the MySQL `feedback` table |
| Admin CSV upload | edit `data/` on GitHub | `php-mysql/admin/` |
| Hosting | free, GitHub Pages | any PHP + MySQL server |

---

### Customise
* Team, contact and citation: `team.html`, `contact.html` (and `php-mysql/team.php`, `php-mysql/contact.php`).
* Contact e-mail used by the Feedback page: `SITE.email` at the top of `assets/js/core.js`.
* Colours: CSS variables at the top of `assets/css/style.css`.

### Citation
[Authors] (2026). CcaSSR-TF-DB: a transcriptome-derived SSR marker and transcription factor database of
*Curcuma caesia* Roxb. *[Journal]*, [Volume]: [Pages]. DOI: [xx.xxxx/xxxxx]

Home-page photo © thinkinglaymen.org.in.
