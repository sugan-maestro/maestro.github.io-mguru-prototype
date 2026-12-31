<?php
require __DIR__ . '/includes/site.php';
require __DIR__ . '/includes/form.php';
form_handle('question');
$page = [
    'name' => 'contact',
    'title' => 'Contact M-Guru, Coimbatore: Phone, WhatsApp and Address',
    'desc' => 'Call or WhatsApp {{PHONE}}, or visit us at Kaapikadai, Sathy Road, Coimbatore.',
    'path' => '/contact',
    'course' => false,
    'band' => false,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?>" srcset="<?= url('assets/site/img/hero-assembly-800.webp?v=cff19144') ?> 800w, <?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?> 1500w" sizes="54vw" width="1500" height="844" alt="" loading="lazy" style="object-position:60% 38%"></div><div class="wrap"><div>
<h1>Contact us</h1>
<p class="lead">Calling or sending a WhatsApp message is the fastest way to reach our admissions team.</p>
<div class="btns"><a class="btn btn-a" href="tel:<?= fact('TEL') ?>">Call <?= fact('PHONE') ?></a><a class="btn btn-o" href="<?= fact('WA') ?>">WhatsApp us</a></div>
</div></div></section>
<section class="sec"><div class="wrap split fsplit">
<div><h2 style="margin-bottom:20px">Visit or write</h2>
<dl class="tech cdl"><div><dt>Address</dt><dd>Velava Foundation, <?= fact('ADDRESS') ?><br><a href="<?= fact('MAP') ?>">Open in Google Maps</a></dd></div><div><dt>Office hours</dt><dd><?= fact('OFFICE') ?></dd></div><div><dt>Phone and WhatsApp</dt><dd><a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a></dd></div><div><dt>Email</dt><dd><a href="mailto:<?= fact('EMAIL') ?>"><?= fact('EMAIL') ?></a></dd></div></dl></div>
<form class="form" method="post" action="<?= url('contact') ?>#ft" novalidate aria-labelledby="ft">
<h2 id="ft">Send a question</h2><?= form_notice() ?>
<div class="hp" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
<div class="f"><label for="name">Name</label><input id="name" name="name" autocomplete="name" required data-msg="Enter your name." maxlength="100" value="<?= old('name') ?>"<?= bad('name') ?>><?= error_for('name') ?></div>
<div class="f"><label for="number">Phone or WhatsApp number</label><input id="number" name="number" type="tel" autocomplete="tel" required data-msg="Enter a 10-digit mobile number." maxlength="20" value="<?= old('number') ?>"<?= bad('number') ?>><?= error_for('number') ?></div>
<div class="f"><label for="email">Email address <span>(optional)</span></label><input id="email" name="email" type="email" autocomplete="email" data-msg="Enter an email address like name@example.com." maxlength="150" value="<?= old('email') ?>"<?= bad('email') ?>><?= error_for('email') ?></div>
<div class="f"><label for="message">Your question</label><textarea id="message" name="message" rows="4" required data-msg="Write your question." maxlength="3000"<?= bad('message') ?>><?= old('message') ?></textarea><?= error_for('message') ?></div>
<fieldset class="f"><legend>How should we reply?</legend><label class="r"><input type="radio" name="callchoice" value="Phone"<?= chosen('callchoice', 'Phone', 'checked', true) ?>> Phone or WhatsApp</label><label class="r"><input type="radio" name="callchoice" value="Email"<?= chosen('callchoice', 'Email', 'checked', false) ?>> Email</label></fieldset>
<button class="btn btn-k2" type="submit"><span>Send question</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 3.5l20 8.5-20 8.5 4.5-8.5z"/><path class="pf" d="M6.5 12H22L2 20.5z"/></svg></button>
<p class="note">We use these details only to answer you. See our <a href="<?= url('privacy-policy') ?>">privacy policy</a>.</p>
</form></div></section>
<script src="<?= url('assets/site/send.js?v=002f1771') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php';
