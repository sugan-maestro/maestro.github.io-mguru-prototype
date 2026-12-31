<?php
require __DIR__ . '/includes/site.php';
require __DIR__ . '/includes/form.php';
form_handle('application');
$page = [
    'name' => 'enroll',
    'title' => 'Apply for the Industrial IoT Course, {{BATCH}} Batch | M-Guru',
    'desc' => 'Apply for the 12-week Industrial IoT & Industry 4.0 Engineer programme in Coimbatore. {{SEATS}} seats, starting {{BATCH}}.',
    'path' => '/enroll',
    'course' => true,
    'band' => false,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="sec apply"><div class="wrap split fsplit">
<div class="aside ah"><h1>Apply for the <?= fact('BATCH') ?> batch</h1>
<p class="lead">Industrial IoT &amp; Industry 4.0 Engineer, 12 weeks full-time in Coimbatore. The fee is <?= fact('FEE') ?>, with up to <?= fact('DISCOUNT') ?> off.</p></div>
<form class="form" method="post" action="<?= url('enroll') ?>#ft" novalidate aria-labelledby="ft">
<h2 id="ft">Your details</h2><?= form_notice() ?>
<div class="hp" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
<div class="f"><label for="name">Full name</label><input id="name" name="name" autocomplete="name" required data-msg="Enter your full name." maxlength="100" value="<?= old('name') ?>"<?= bad('name') ?>><?= error_for('name') ?></div>
<div class="f"><label for="number">Phone or WhatsApp number</label><input id="number" name="number" type="tel" autocomplete="tel" required data-msg="Enter a 10-digit mobile number." maxlength="20" value="<?= old('number') ?>"<?= bad('number') ?>><?= error_for('number') ?></div>
<div class="f"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required data-msg="Enter an email address like name@example.com." maxlength="150" value="<?= old('email') ?>"<?= bad('email') ?>><?= error_for('email') ?></div>
<div class="f2"><div class="f"><label for="qualification">Qualification</label><select id="qualification" name="qualification" required data-msg="Choose your qualification."<?= bad('qualification') ?>><option value="">Choose one</option><option<?= chosen('qualification', 'BE / BTech graduate', 'selected') ?>>BE / BTech graduate</option><option<?= chosen('qualification', 'Diploma graduate', 'selected') ?>>Diploma graduate</option><option<?= chosen('qualification', 'Final-semester BE / BTech student', 'selected') ?>>Final-semester BE / BTech student</option><option<?= chosen('qualification', 'Final-semester diploma student', 'selected') ?>>Final-semester diploma student</option><option<?= chosen('qualification', 'Other', 'selected') ?>>Other</option></select><?= error_for('qualification') ?></div>
<div class="f"><label for="branch">Branch</label><select id="branch" name="branch" required data-msg="Choose your branch."<?= bad('branch') ?>><option value="">Choose one</option><option<?= chosen('branch', 'EEE', 'selected') ?>>EEE</option><option<?= chosen('branch', 'ECE', 'selected') ?>>ECE</option><option<?= chosen('branch', 'EIE', 'selected') ?>>EIE</option><option<?= chosen('branch', 'Mechatronics', 'selected') ?>>Mechatronics</option><option<?= chosen('branch', 'Mechanical', 'selected') ?>>Mechanical</option><option<?= chosen('branch', 'CSE / IT', 'selected') ?>>CSE / IT</option><option<?= chosen('branch', 'Other', 'selected') ?>>Other</option></select><?= error_for('branch') ?></div>
<div class="f"><label for="passing_year">Year of passing <span>(optional)</span></label><select id="passing_year" name="passing_year"<?= bad('passing_year') ?>><option value="">Choose one</option><option<?= chosen('passing_year', '2027', 'selected') ?>>2027</option><option<?= chosen('passing_year', '2026', 'selected') ?>>2026</option><option<?= chosen('passing_year', '2025', 'selected') ?>>2025</option><option<?= chosen('passing_year', '2024', 'selected') ?>>2024</option><option<?= chosen('passing_year', '2023 or earlier', 'selected') ?>>2023 or earlier</option></select><?= error_for('passing_year') ?></div>
<div class="f"><label for="city">City <span>(optional)</span></label><input id="city" name="city" autocomplete="address-level2" maxlength="80" value="<?= old('city') ?>"<?= bad('city') ?>><?= error_for('city') ?></div></div>
<div class="f"><label for="message">Anything you want to tell us? <span>(optional)</span></label><textarea id="message" name="message" rows="3" maxlength="3000"<?= bad('message') ?>><?= old('message') ?></textarea><?= error_for('message') ?></div>
<button class="btn btn-k2" type="submit"><span>Send application</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 3.5l20 8.5-20 8.5 4.5-8.5z"/><path class="pf" d="M6.5 12H22L2 20.5z"/></svg></button>
<p class="note">We use these details only for your application. See our <a href="<?= url('privacy-policy') ?>">privacy policy</a>.</p>
</form>
<div class="aside an"><h2>What happens next</h2>
<ol class="steps"><li><h3>We call you</h3><span>We answer your questions and book your test.</span></li><li><h3>You take a short written test</h3><span>It checks basic knowledge and reasoning.</span></li><li><h3>You meet us for an interview</h3><span>Your result decides your discount.</span></li><li><h3>You confirm your seat</h3><span>There are <?= fact('SEATS') ?> seats in the batch.</span></li></ol>
<p>Would you rather talk first? Call <a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a> or <a href="<?= fact('WA') ?>">send a WhatsApp message</a>.</p></div>
</div></section>
<script src="<?= url('assets/site/send.js?v=002f1771') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php';
