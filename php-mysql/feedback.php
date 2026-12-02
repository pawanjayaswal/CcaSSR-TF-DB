<?php
$page_title = 'Feedback'; $active = 'feedback';
require __DIR__ . '/includes/header.php';
$ok = false; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (p('website') !== '') { $ok = true; }                     // honeypot: silently drop bots
    elseif (p('name') === '' || p('message') === '' || !filter_var(p('email'), FILTER_VALIDATE_EMAIL)) $err = 'Please enter your name, a valid e-mail and a message.';
    elseif ((int)p('cap') !== (int)p('cap_a') + (int)p('cap_b')) $err = 'The answer to the arithmetic check is incorrect.';
    else {
        q('INSERT INTO feedback (name, email, institution, subject, message) VALUES (?,?,?,?,?)',
          [mb_substr(p('name'), 0, 100), mb_substr(p('email'), 0, 150), mb_substr(p('institution'), 0, 200), mb_substr(p('subject'), 0, 200), mb_substr(p('message'), 0, 5000)]);
        $ok = true;
    }
}
$a = random_int(1, 9); $b = random_int(1, 9);
?>
<div class="crumbs">Home › Feedback</div>
<h1>Feedback</h1>
<p class="lead">Suggestions, bug reports and data-validation results (e.g. polymorphic SSRs you have tested) are welcome.</p>
<?php if ($ok): ?><div class="alert ok">Thank you. Your feedback has been saved.</div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<div class="card" style="max-width:820px">
  <form method="post">
    <div class="form-row">
      <div class="field"><label>Name *</label><input type="text" name="name" required value="<?= $ok ? '' : h(p('name')) ?>"></div>
      <div class="field"><label>E-mail *</label><input type="email" name="email" required value="<?= $ok ? '' : h(p('email')) ?>"></div>
    </div>
    <div class="form-row" style="margin-top:12px">
      <div class="field"><label>Institution</label><input type="text" name="institution" value="<?= $ok ? '' : h(p('institution')) ?>"></div>
      <div class="field"><label>Subject</label><select name="subject">
        <?php foreach (['General feedback', 'Bug report', 'Data / marker validation', 'Collaboration', 'Other'] as $o): ?><option><?= $o ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="field" style="margin-top:12px"><label>Message *</label><textarea name="message" rows="6" required><?= $ok ? '' : h(p('message')) ?></textarea></div>
    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
    <div class="form-row" style="margin-top:12px">
      <div class="field" style="max-width:220px"><label>What is <?= $a ?> + <?= $b ?>? *</label><input type="number" name="cap" required></div>
      <input type="hidden" name="cap_a" value="<?= $a ?>"><input type="hidden" name="cap_b" value="<?= $b ?>">
      <button class="btn">Submit feedback</button>
    </div>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
