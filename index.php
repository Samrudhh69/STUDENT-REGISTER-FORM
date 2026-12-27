<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Student Registration | CampusReg</title><link rel="stylesheet" href="css/style.css"><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script defer src="js/script.js"></script></head>
<body><header><div class="wrap nav"><a class="brand" href="index.php">CAMPUS<span>REG</span></a><small>ONLINE APPLICATION PORTAL</small></div></header>
<main class="wrap main"><section class="intro"><p class="eyebrow">STUDENT APPLICATION 2026–27</p><h1>Student <span>Registration</span></h1><p>Complete the form below and review your information before submitting.</p></section>
<form class="panel" id="registrationForm" action="process.php" method="post" novalidate>
<div class="formhead"><div><p class="eyebrow">APPLICATION FORM</p><h2>Personal information</h2></div><small>* Required fields</small></div>
<div class="grid">
<div class="field full"><label for="full_name">Full name *</label><input id="full_name" name="full_name" maxlength="80" placeholder="Enter your full name"><small class="error"></small></div>
<div class="field"><label for="dob">Date of birth *</label><input type="date" id="dob" name="dob"><small class="error"></small></div>
<div class="field"><label for="gender">Gender *</label><select id="gender" name="gender"><option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option><option>Prefer not to say</option></select><small class="error"></small></div>
<div class="field"><label for="email">Email address *</label><input type="email" id="email" name="email" placeholder="name@example.com"><small class="error"></small></div>
<div class="field"><label for="phone">Mobile number *</label><input type="tel" id="phone" name="phone" maxlength="10" placeholder="10-digit mobile number"><small class="error"></small></div>
<div class="field full"><label for="address">Residential address *</label><textarea id="address" name="address" rows="3" placeholder="Enter your address"></textarea><small class="error"></small></div>
<div class="field full section"><h3>Academic information</h3><p>Provide your current education details.</p></div>
<div class="field full"><label for="college">College / Institution name *</label><input id="college" name="college" placeholder="Enter institution name"><small class="error"></small></div>
<div class="field"><label for="course">Course applied for *</label><select id="course" name="course"><option value="">Select course</option><option>Computer Science and Engineering</option><option>Information Science and Engineering</option><option>Electronics and Communication Engineering</option><option>Mechanical Engineering</option><option>Civil Engineering</option><option>Other</option></select><small class="error"></small></div>
<div class="field"><label for="study_year">Current year *</label><select id="study_year" name="study_year"><option value="">Select year</option><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option></select><small class="error"></small></div>
<div class="field full"><label for="qualification">Previous qualification *</label><select id="qualification" name="qualification"><option value="">Select qualification</option><option>SSLC / 10th</option><option>PUC / 12th</option><option>Diploma</option><option>Other</option></select><small class="error"></small></div>
</div>
<label class="check"><input type="checkbox" id="declaration" name="declaration" value="yes"><span>I confirm that the information provided above is correct. *</span></label><small class="error declaration-error"></small>
<div class="actions"><button class="btn secondary" type="reset">Clear form</button><button class="btn primary" type="submit">Submit application →</button></div>
<p class="privacy">Demo project: submitted information is displayed in the browser and is not saved to a database.</p></form></main>
<footer><div class="wrap foot"><span>© 2026 CampusReg</span><span>HTML · CSS · JavaScript · jQuery · PHP</span></div></footer></body></html>
