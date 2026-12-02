<?php
/* Streams CSV / FASTA files generated live from the SQL database. */
require_once __DIR__ . '/includes/functions.php';
$type = g('type');

function send_csv(string $fn, array $head, iterable $rows): void {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $fn . '"');
    $o = fopen('php://output', 'w'); fputcsv($o, $head, ',', '"', '\\');
    foreach ($rows as $r) fputcsv($o, array_values($r), ',', '"', '\\');
    fclose($o); exit;
}
function send_fasta(string $fn, iterable $rows): void {
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $fn . '"');
    foreach ($rows as $r) echo '>', $r['hdr'], "\n", wrap_seq($r['sequence']), "\n";
    exit;
}

switch ($type) {
  case 'ssr':
    [$where, $p] = ssr_where($_GET);
    send_csv('Ccaesia_SSR.csv', ['SSR_ID', 'Transcript_ID', 'SSR_Type', 'Motif_Repeat', 'Motif', 'Repeat_No', 'SSR_Length', 'Start', 'End', 'Perfect', 'Annotation'],
      q('SELECT s.ssr_id, s.transcript_id, s.ssr_type, s.motif_repeat, s.motif, s.repeat_count, s.ssr_length, s.start_pos, s.end_pos, s.is_perfect, t.annotation
         FROM ssr s JOIN transcripts t ON t.transcript_id = s.transcript_id' . $where . ' ORDER BY s.ssr_id', $p));
  case 'primers':
    $w = []; $p = [];
    if (g('ssr_id') !== '') { $w[] = 'pr.ssr_id LIKE ?'; $p[] = '%' . g('ssr_id') . '%'; }
    if (g('ssr_type') !== '' && in_array(g('ssr_type'), SSR_TYPES, true)) { $w[] = 's.ssr_type = ?'; $p[] = g('ssr_type'); }
    if (g('min_size') !== '') { $w[] = 'pr.product_size >= ?'; $p[] = (int) g('min_size'); }
    if (g('max_size') !== '') { $w[] = 'pr.product_size <= ?'; $p[] = (int) g('max_size'); }
    send_csv('Ccaesia_SSR_Primers.csv', ['SSR_ID', 'SSR_Type', 'Motif_Repeat', 'Pair', 'Forward_Primer', 'Fwd_Tm', 'Fwd_GC', 'Reverse_Primer', 'Rev_Tm', 'Rev_GC', 'Product_Size'],
      q('SELECT pr.ssr_id, s.ssr_type, s.motif_repeat, pr.pair_no, pr.forward_primer, pr.fwd_tm, pr.fwd_gc, pr.reverse_primer, pr.rev_tm, pr.rev_gc, pr.product_size
         FROM primers pr JOIN ssr s ON s.ssr_id = pr.ssr_id' . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY pr.ssr_id, pr.pair_no', $p));
  case 'tf':
    $w = []; $p = [];
    if (g('family') !== '') { $w[] = 'family = ?'; $p[] = g('family'); }
    if (g('kw') !== '') { $w[] = '(tf_id LIKE ? OR transcript_id LIKE ? OR best_hit LIKE ? OR hit_species LIKE ?)'; $k = '%' . g('kw') . '%'; array_push($p, $k, $k, $k, $k); }
    send_csv('Ccaesia_TF.csv', ['TF_ID', 'Transcript_ID', 'Family', 'Best_Hit', 'Species', 'Evalue', 'Identity', 'Length'],
      q('SELECT tf_id, transcript_id, family, best_hit, hit_species, evalue, identity, length FROM tf' . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY family, tf_id', $p));
  case 'tf_fasta':
    $fam = g('family');
    $sql = "SELECT t.tf_id || '|' || t.transcript_id || '|' || t.family || '|' || t.best_hit AS hdr, tr.sequence FROM tf t JOIN transcripts tr ON tr.transcript_id = t.transcript_id";
    if (DB_DRIVER !== 'sqlite') $sql = "SELECT CONCAT_WS('|', t.tf_id, t.transcript_id, t.family, t.best_hit) AS hdr, tr.sequence FROM tf t JOIN transcripts tr ON tr.transcript_id = t.transcript_id";
    $rows = $fam !== '' ? q($sql . ' WHERE t.family = ? ORDER BY t.tf_id', [$fam]) : q($sql . ' ORDER BY t.family, t.tf_id');
    send_fasta('Ccaesia_TF_' . ($fam !== '' ? preg_replace('/[^A-Za-z0-9]/', '_', $fam) : 'All') . '.fasta', $rows);
  case 'go':
    $w = []; $p = [];
    if (g('go_id') !== '') { $w[] = 'go_id = ?'; $p[] = strtoupper(g('go_id')); }
    if (g('term') !== '')  { $w[] = 'go_term LIKE ?'; $p[] = '%' . g('term') . '%'; }
    if (in_array(g('cls'), ['BP', 'MF', 'CC'], true)) { $w[] = 'go_class = ?'; $p[] = g('cls'); }
    send_csv('Ccaesia_GO.csv', ['Transcript_ID', 'GO_ID', 'GO_Term', 'GO_Class'],
      q('SELECT transcript_id, go_id, go_term, go_class FROM go_terms' . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY transcript_id, go_id', $p));
  case 'annotation':
    send_csv('Ccaesia_Transcript_Annotation.csv', ['Transcript_ID', 'Length', 'GC', 'Annotation', 'Pfam', 'EC'],
      q('SELECT transcript_id, length, gc_content, annotation, pfam, ec_number FROM transcripts ORDER BY transcript_id'));
  case 'fasta':
    $id = g('id');
    $sql = 'SELECT transcript_id, annotation, sequence FROM transcripts';
    $rows = $id !== '' ? q_all($sql . ' WHERE transcript_id = ?', [$id]) : q($sql . ' ORDER BY transcript_id');
    $out = (function ($rs) { foreach ($rs as $r) yield ['hdr' => $r['transcript_id'] . ' ' . $r['annotation'], 'sequence' => $r['sequence']]; })($rows);
    send_fasta(($id !== '' ? $id : 'Ccaesia_SSR_Transcripts') . '.fasta', $out);
  case 'ssr_flank':
    // SSR with 100 bp flanks, useful for re-designing primers
    $rows = q('SELECT s.ssr_id, s.motif_repeat, s.start_pos, s.end_pos, t.sequence FROM ssr s JOIN transcripts t ON t.transcript_id = s.transcript_id ORDER BY s.ssr_id');
    $out = (function ($rs) { foreach ($rs as $r) { $a = max(0, $r['start_pos'] - 101);
        yield ['hdr' => $r['ssr_id'] . ' ' . $r['motif_repeat'] . ' flank100', 'sequence' => substr($r['sequence'], $a, $r['end_pos'] + 100 - $a)]; } })($rows);
    send_fasta('Ccaesia_SSR_flanking_100bp.fasta', $out);
  default:
    http_response_code(400); echo 'Unknown export type.';
}
