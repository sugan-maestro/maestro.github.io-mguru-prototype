<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'privacy-policy',
    'title' => 'Privacy Policy | M-Guru',
    'desc' => 'What details M-Guru collects through this website, why, and how to ask us to correct or delete them.',
    'path' => '/privacy-policy',
    'course' => false,
    'band' => false,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="sec legalp"><div class="wrap"><h1>Privacy policy</h1>
<?php if (!setting('legal_approved')): ?><p class="draft">This is draft wording. It is waiting for approval before the site goes live.</p><?php endif ?>
<h2>Who we are</h2><p>This website is run by Velava Foundation, <?= fact('ADDRESS') ?>. M-Guru is its training initiative with Maestro Technology Services.</p>
<h2>What we collect</h2><p>When you apply, we ask for your name, phone number, email address, qualification and branch. You can also give your year of passing, city and a message.</p><p>When you send a question, we ask for your name, phone number and question. Your email address is optional.</p>
<h2>Why we collect it</h2><p>We use your application details to contact you, arrange your test and interview, and manage your admission. We use the details in a question only to answer it.</p>
<h2>Who sees it</h2><p>The admissions team sees your details. Maestro Technology Services works with us on this course and may also see them for admissions. We do not sell your details.</p>
<h2>Website visits</h2><p>We may use Google Analytics to count visits and see which pages people use. It uses cookies to do this. You can block cookies in your browser and still use this website.</p>
<h2>Links to other services</h2><p>Our WhatsApp and Google Maps links open services run by other companies. Their own privacy policies apply there.</p>
<h2>Your choices</h2><p>You can ask us what details we hold about you, and ask us to correct or delete them. Email <a href="mailto:<?= fact('EMAIL') ?>"><?= fact('EMAIL') ?></a> or call <a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a>.</p>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
