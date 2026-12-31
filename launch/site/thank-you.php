<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'thank-you',
    'title' => 'Thank You | M-Guru',
    'desc' => 'What happens after you contact M-Guru.',
    'path' => '/enroll/thank-you',
    'course' => false,
    'band' => false,
    'hidden' => true,
];
require __DIR__ . '/includes/header.php';
?>
<?php if (isset($_GET['for']) && $_GET['for'] === 'question'): ?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?>" srcset="<?= url('assets/site/img/hero-assembly-800.webp?v=cff19144') ?> 800w, <?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?> 1500w" sizes="54vw" width="1500" height="844" alt="" loading="lazy" style="object-position:60% 38%"></div><div class="wrap"><div><h1>Thank you</h1>
<p class="lead">We have your question. We will reply during office hours: <?= fact('OFFICE') ?>.</p>
<div class="btns"><a class="btn btn-a" href="<?= url('courses') ?>">See the programme</a><a class="btn btn-o" href="<?= fact('WA') ?>">WhatsApp us</a></div></div></div></section>
<?php else: ?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?>" srcset="<?= url('assets/site/img/hero-assembly-800.webp?v=cff19144') ?> 800w, <?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?> 1500w" sizes="54vw" width="1500" height="844" alt="" loading="lazy" style="object-position:60% 38%"></div><div class="wrap"><div><h1>Thank you</h1>
<p class="lead">We have your application. Our admissions team will call you to book your test. To reach us sooner, call or send a WhatsApp message.</p>
<div class="btns"><a class="btn btn-a" href="tel:<?= fact('TEL') ?>">Call <?= fact('PHONE') ?></a><a class="btn btn-o" href="<?= fact('WA') ?>">WhatsApp us</a></div></div></div></section>
<section class="sec"><div class="wrap split"><div class="shead"><h2>What happens next</h2></div>
<ol class="steps card"><li><h3>We call you</h3><span>Keep your phone nearby during office hours: <?= fact('OFFICE') ?>.</span></li><li><h3>Get ready for the test</h3><span>Refresh your basic maths and electrical concepts.</span></li><li><h3>Look through the syllabus</h3><span><a href="<?= url('course-details') ?>">See all 60 days</a> and note anything you want to ask.</span></li></ol></div></section>
<?php endif ?>
<?php require __DIR__ . '/includes/footer.php';
