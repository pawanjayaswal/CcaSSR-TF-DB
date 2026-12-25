#!/usr/bin/env python3
"""Build the website tables in data/ from the raw result CSVs.

Usage:  python3 tools/build_data.py <raw_folder>
Raw folder: transcripts.csv ssr.csv primers.csv goterms.csv tf.csv tf_family.csv
Raw files are only read. No SSR motif, position or primer sequence is altered.
"""
import csv, os, re, shutil, sys
from collections import defaultdict

raw = sys.argv[1]
out = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'data')
CHUNK = 2000                     # transcripts per sequence file
csv.field_size_limit(10**9)

def read(name):
    with open(os.path.join(raw, name + '.csv'), encoding='utf-8-sig', newline='') as f:
        return list(csv.DictReader(f))

def write(name, cols, rows):
    with open(os.path.join(out, name + '.csv'), 'w', encoding='utf-8', newline='') as f:
        w = csv.writer(f, lineterminator='\n'); w.writerow(cols); w.writerows(rows)
    print(f'{name}: {len(rows)} rows')

gc = lambda s: round(100 * (s.count('G') + s.count('C')) / len(s), 2)
rc = lambda s: s.translate(str.maketrans('ACGT', 'TGCA'))[::-1]
blank = lambda v: (v or '').strip() in ('', '-')

# transcripts: full table copied as is; light index + sequence chunks for the pages
tr = read('transcripts'); seq = {t['transcript_id']: t['sequence'].upper() for t in tr}
assert len(seq) == len(tr), 'duplicate transcript_id'
shutil.copyfile(os.path.join(raw, 'transcripts.csv'), os.path.join(out, 'transcripts.csv'))
rows = []
for i, t in enumerate(tr):
    name, acc = t['pfam'].strip(), t['annotation'].strip()   # 'pfam' holds protein names, 'annotation' accessions
    ann = '-' if blank(name) and blank(acc) else acc if blank(name) else name if blank(acc) else f'{name} [{acc}]'
    rows.append([t['transcript_id'], t['length'], gc(seq[t['transcript_id']]), ann, t['ec_number'], i // CHUNK])
write('transcripts_index', ['transcript_id', 'length', 'gc_content', 'annotation', 'ec_number', 'chunk'], rows)
sd = os.path.join(out, 'seq'); shutil.rmtree(sd, ignore_errors=True); os.makedirs(sd)
for c in range(0, len(tr), CHUNK):
    with open(os.path.join(sd, f'{c // CHUNK}.tsv'), 'w') as f:
        f.writelines(f"{t['transcript_id']}\t{seq[t['transcript_id']]}\n" for t in tr[c:c + CHUNK])

# ssr: one row per marker (raw has one per primer pair)
ssr_raw = read('ssr'); cols = list(ssr_raw[0]); ssr = {}
for s in ssr_raw:
    s['ssr_type'] = s['ssr_type'].replace('Comound', 'Compound').rstrip('*')
    assert ssr.setdefault(s['ssr_id'], s) == s, s['ssr_id']
    assert s['transcript_id'] in seq
write('ssr', cols, [[s[c] for c in cols] for s in ssr.values()])

# primers: raw rows run parallel to raw ssr rows; raw product_size repeats the SSR length
pr = read('primers'); assert len(pr) == len(ssr_raw)
rows = []
for s, p in zip(ssr_raw, pr):
    assert p['ssr_id'] == s['transcript_id']
    q, F, R = seq[s['transcript_id']], p['forward_primer'], rc(p['reverse_primer'])
    ends = [m.start() + len(R) for m in re.finditer(f'(?={R})', q)]
    sizes = [e - m.start() for m in re.finditer(f'(?={F})', q) for e in ends if e - m.start() >= 100]
    assert sizes, (s['ssr_id'], p['pair_no'])
    rows.append([s['ssr_id'], p['pair_no'], F, p['reverse_primer'], p['fwd_tm'], p['rev_tm'], gc(F), gc(p['reverse_primer']), min(sizes)])
write('primers', ['ssr_id', 'pair_no', 'forward_primer', 'reverse_primer', 'fwd_tm', 'rev_tm', 'fwd_gc', 'rev_gc', 'product_size'], rows)

# go_terms: one row per transcript-term, unannotated transcripts dropped
rows = []
for g in read('goterms'):
    if blank(g['go_id']): continue
    cls = {}
    for k, c in (('biological process', 'BP'), ('cellular component', 'CC'), ('molecular function', 'MF')):
        for x in re.findall(r'\[(GO:\d+)\]', g[f'Gene Ontology ({k})']): cls[x] = c
    names = {i: n.strip() for n, i in re.findall(r'(.*?)\s*\[(GO:\d+)\](?:;\s*|$)', g['go term'])}
    for x in dict.fromkeys(re.findall(r'GO:\d+', g['go_id'])):
        rows.append([g['transcript_id'], x, names[x], cls[x]])
write('go_terms', ['transcript_id', 'go_id', 'go_term', 'go_class'], rows)

tf = read('tf'); cols = list(tf[0])
fam = read('tf_family'); known = {f['family'].strip() for f in fam}
for t in tf: assert t['family'].strip() in known and t['transcript_id'] in seq, t
write('tf', cols, [[t[c].strip() for c in cols] for t in tf])
write('tf_family', ['family', 'description'], [[f['family'].strip(), f['description'].strip()] for f in fam])
