<?php
require_once __DIR__ . '/db.php';

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function g(string $k, $d = '') { return isset($_GET[$k]) ? trim((string)$_GET[$k]) : $d; }
function p(string $k, $d = '') { return isset($_POST[$k]) ? trim((string)$_POST[$k]) : $d; }

const SSR_TYPES = ['Mono', 'Di', 'Tri', 'Tetra', 'Penta', 'Hexa', 'Compound'];

/** Wrap sequence for FASTA/display */
function wrap_seq(string $s, int $w = 60): string { return trim(chunk_split($s, $w, "\n")); }

/** Highlight [start,end] (1-based) region in a sequence for HTML display */
function highlight_seq(string $seq, int $start, int $end, int $w = 60): string {
    $out = '';
    $len = strlen($seq);
    for ($i = 0; $i < $len; $i += $w) {
        $line = '';
        for ($j = $i; $j < min($i + $w, $len); $j++) {
            $c = $seq[$j];
            $line .= ($j + 1 >= $start && $j + 1 <= $end) ? '<mark>' . $c . '</mark>' : $c;
        }
        $line = str_replace('</mark><mark>', '', $line);
        $out .= sprintf('<span class="ln">%6d</span> %s' . "\n", $i + 1, $line);
    }
    return $out;
}

/** Paginated query: returns [rows, total] */
function paginate(string $baseSql, string $countSql, array $params, int $page): array {
    $total = (int) q_val($countSql, $params);
    $off = max(0, ($page - 1) * ROWS_PER_PAGE);
    $rows = q_all($baseSql . ' LIMIT ' . ROWS_PER_PAGE . ' OFFSET ' . $off, $params);
    return [$rows, $total];
}

function pager(int $total, int $page): string {
    $pages = (int) ceil($total / ROWS_PER_PAGE);
    if ($pages <= 1) return '';
    $qs = $_GET; $html = '<nav class="pager">';
    $mk = function ($n, $lbl, $cls = '') use (&$qs) {
        $qs['page'] = $n;
        return '<a class="' . $cls . '" href="?' . h(http_build_query($qs)) . '">' . $lbl . '</a>';
    };
    if ($page > 1) $html .= $mk($page - 1, '&laquo; Prev');
    for ($i = max(1, $page - 3); $i <= min($pages, $page + 3); $i++)
        $html .= $mk($i, (string)$i, $i === $page ? 'active' : '');
    if ($page < $pages) $html .= $mk($page + 1, 'Next &raquo;');
    return $html . '<span class="pinfo">Page ' . $page . ' of ' . $pages . ' &middot; ' . number_format($total) . ' records</span></nav>';
}

function export_link(string $what): string {
    $qs = $_GET; unset($qs['page']); $qs['type'] = $what;
    return '<a class="btn btn-outline btn-sm" href="export.php?' . h(http_build_query($qs)) . '">&#8681; Export results (CSV)</a>';
}

/** Shared SSR search WHERE builder, used by search page and export */
function ssr_where(array $in): array {
    $w = []; $p = [];
    if (!empty($in['ssr_id']))   { $w[] = 's.ssr_id LIKE ?';  $p[] = '%' . $in['ssr_id'] . '%'; }
    if (!empty($in['ssr_type']) && in_array($in['ssr_type'], SSR_TYPES, true)) { $w[] = 's.ssr_type = ?'; $p[] = $in['ssr_type']; }
    if (!empty($in['motif']))    { $w[] = 's.motif = ?';     $p[] = strtoupper(preg_replace('/[^ACGTacgt]/', '', $in['motif'])); }
    if (!empty($in['annotation'])) { $w[] = 't.annotation LIKE ?'; $p[] = '%' . $in['annotation'] . '%'; }
    if (isset($in['min_rep']) && $in['min_rep'] !== '') { $w[] = 's.repeat_count >= ?'; $p[] = (int)$in['min_rep']; }
    if (isset($in['max_rep']) && $in['max_rep'] !== '') { $w[] = 's.repeat_count <= ?'; $p[] = (int)$in['max_rep']; }
    if (!empty($in['perfect']))  { $w[] = 's.is_perfect = 1'; }
    return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $p];
}

function stats(): array {
    static $s = null;
    if ($s) return $s;
    return $s = [
        'transcripts' => (int) q_val('SELECT COUNT(*) FROM transcripts'),
        'ssr'         => (int) q_val('SELECT COUNT(*) FROM ssr'),
        'perfect'     => (int) q_val('SELECT COUNT(*) FROM ssr WHERE is_perfect = 1'),
        'primers'     => (int) q_val('SELECT COUNT(*) FROM primers'),
        'tf'          => (int) q_val('SELECT COUNT(*) FROM tf'),
        'families'    => (int) q_val('SELECT COUNT(DISTINCT family) FROM tf'),
        'go'          => (int) q_val('SELECT COUNT(DISTINCT go_id) FROM go_terms'),
    ];
}
