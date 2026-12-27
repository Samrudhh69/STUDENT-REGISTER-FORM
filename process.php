<?php
function input_value($key) { return trim((string)($_POST[$key] ?? '')); }
function h($value) { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$labels = ['full_name'=>'Full name','dob'=>'Date of birth','gender'=>'Gender','email'=>'Email address','phone'=>'Mobile number','address'=>'Residential address','college'=>'College / Institution','course'=>'Course applied for','study_year'=>'Current year','qualification'=>'Previous qualification'];
$data=[]; $errors=[];
foreach ($labels as $key=>$label) { $data[$key]=input_value($key); if ($data[$key]==='') $errors[]="$label is required."; }
if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[]='Please enter a valid email address.';
if ($data['phone'] && !preg_match('/^[0-9]{10}$/',$data['phone'])) $errors[]='Mobile number must contain exactly 10 digits.';
if ($data['dob']) { $date=DateTime::createFromFormat('Y-m-d',$data['dob']); if (!$date || $date->format('Y-m-d')!==$data['dob'] || $date>new DateTime('today')) $errors[]='Please enter a valid date of birth.'; }
if (input_value('declaration')!=='yes') $errors[]='Please confirm the declaration.';
if ($errors) http_response_code(400);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Application Summary | CampusReg</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><div class="wrap nav"><a class="brand" href="index.php">CAMPUS<span>REG</span></a><small>APPLICATION PORTAL</small></div></header><main class="wrap result">
<section class="panel">
<?php if ($errors): ?>
<div class="success erroricon">!</div><p class="eyebrow">SUBMISSION NEEDS ATTENTION</p><h1>Please check your <span>details</span></h1><p class="muted">Correct the following items and submit again:</p><ul class="errors"><?php foreach($errors as $error): ?><li><?=h($error)?></li><?php endforeach; ?></ul><a class="btn primary" href="index.php">Back to registration form</a>
<?php else: ?>
<div class="success">✓</div><p class="eyebrow">FORM SUBMITTED SUCCESSFULLY</p><h1>Application <span>summary</span></h1><p class="muted">Thank you, <?=h($data['full_name'])?>. Your submitted information is displayed below.</p>
<div class="status"><div><small>APPLICATION STATUS</small><b>Submitted (Demo)</b></div><div><small>APPLICATION DATE</small><b><?=h(date('d M Y'))?></b></div></div>
<h2>Personal information</h2><div class="summary">
<?php foreach(['full_name'=>'Full name','dob'=>'Date of birth','gender'=>'Gender','email'=>'Email address','phone'=>'Mobile number','address'=>'Residential address'] as $key=>$label): ?><div class="<?= $key==='address'?'wide':'' ?>"><small><?=h($label)?></small><strong><?=nl2br(h($data[$key]))?></strong></div><?php endforeach; ?>
</div><h2>Academic information</h2><div class="summary">
<?php foreach(['college'=>'College / Institution','course'=>'Course applied for','study_year'=>'Current year','qualification'=>'Previous qualification'] as $key=>$label): ?><div class="<?= $key==='college'?'wide':'' ?>"><small><?=h($label)?></small><strong><?=h($data[$key])?></strong></div><?php endforeach; ?>
</div><p class="notice">Academic demonstration only: these details are not stored in a database and this is not an official admission confirmation.</p>
<div class="actions"><a class="btn secondary" href="index.php">Back to form</a><button class="btn primary" onclick="window.print()">Print application ↗</button></div>
<?php endif; ?></section></main><footer><div class="wrap foot"><span>© 2026 CampusReg</span><span>Student Registration Portal</span></div></footer></body></html>
