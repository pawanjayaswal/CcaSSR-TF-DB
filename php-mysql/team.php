<?php
$page_title = 'Team'; $active = 'team';
require __DIR__ . '/includes/header.php';
/* Edit this list with the real team members */
$team = [
  ['Principal Investigator', 'Dr. [Name]', 'Designation, Department', 'Institute name'],
  ['Co-Principal Investigator', 'Dr. [Name]', 'Designation, Department', 'Institute name'],
  ['Bioinformatics & Database', '[Name]', 'Research Scholar / Scientist', 'Institute name'],
  ['Transcriptome Analysis', '[Name]', 'Research Associate', 'Institute name'],
  ['Germplasm & Field Collection', '[Name]', 'Scientist', 'Collaborating centre'],
  ['Wet-lab Validation', '[Name]', 'Senior Research Fellow', 'Institute name'],
];
$centres = [
  ['Pasighat, East Siang', 'Arunachal Pradesh', '28.0667 N, 95.3300 E', 155],
  ['Kanurghat, Gorakhpur', 'Uttar Pradesh', '26.7659 N, 83.3650 E', 75],
  ['Kangra', 'Himachal Pradesh', '32.0914 N, 76.2627 E', 733],
  ['Khurda', 'Odisha', '20.1942 N, 85.6257 E', 57],
  ['KVK Ri-Bhoi, ICAR-RC NEH, Umiam', 'Meghalaya', '25.7847 N, 91.4644 E', 659],
  ['Thakurganj, Kishanganj', 'Bihar', '26.4279 N, 88.1294 E', 77],
  ['Siliguri', 'West Bengal', '26.7083 N, 88.4308 E', 122],
  ['ICAR-IISR, Marikkunnu, Kozhikode', 'Kerala', '11.2996 N, 75.8418 E', 35],
];
?>
<div class="crumbs">Home › Team</div>
<h1>Team</h1>
<div class="grid g3">
<?php foreach ($team as [$role, $name, $des, $inst]):
  $ini = strtoupper(substr(preg_replace('/^(Dr\.\s*|\[)/', '', $name), 0, 1)); ?>
  <div class="card person"><div class="avatar"><?= h($ini ?: 'C') ?></div>
    <span class="badge"><?= h($role) ?></span><h3><?= h($name) ?></h3><p><?= h($des) ?></p><p><?= h($inst) ?></p></div>
<?php endforeach; ?>
</div>
<div class="card"><div class="card-h">Germplasm collection sites</div>
  <div class="tbl-wrap"><table class="data"><tr><th>#</th><th>Site</th><th>State</th><th>Coordinates</th><th>Elevation (m)</th></tr>
    <?php foreach ($centres as $i => $c): ?><tr><td class="num"><?= $i + 1 ?></td><td><?= h($c[0]) ?></td><td><?= h($c[1]) ?></td><td class="mono"><?= h($c[2]) ?></td><td class="num"><?= $c[3] ?></td></tr><?php endforeach; ?>
  </table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
