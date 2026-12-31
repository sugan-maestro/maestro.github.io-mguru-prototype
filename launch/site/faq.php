<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'faq',
    'title' => 'Questions About the Industrial IoT Course | M-Guru FAQ',
    'desc' => 'Answers on who can join, the fee and discount, class timings, the certificate and placement help.',
    'path' => '/faq',
    'course' => false,
    'band' => true,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/class-review.webp?v=acf2e1bc') ?>" srcset="<?= url('assets/site/img/class-review-800.webp?v=207f38b0') ?> 800w, <?= url('assets/site/img/class-review.webp?v=acf2e1bc') ?> 1280w" sizes="54vw" width="1280" height="853" alt="" loading="lazy" style="object-position:50% 42%"></div><div class="wrap"><div>
<h1>Common questions</h1>
<p class="lead">If your question is not here, call <?= fact('PHONE') ?> or send us a WhatsApp message.</p>
</div></div></section>
<section class="sec"><div class="wrap split">
<div class="shead"><h2>Joining</h2></div>
<div class="faq">
<details><summary>Who can join?</summary><p>BE, BTech and diploma graduates can join, and so can final-semester students once their exams are over. EEE, ECE, EIE, Mechatronics, Mechanical, CSE and related branches are all suitable.</p></details>
<details><summary>Is there an age limit?</summary><p>No. You only need to meet the entry requirements.</p></details>
<details><summary>Do I need PLC or coding experience?</summary><p>No. You need basic maths, basic electrical concepts and everyday computer skills. We teach the rest from the beginning.</p></details>
<details><summary>How do I apply?</summary><p>Fill in the <a href="<?= url('enroll') ?>">application form</a>, call us or send a WhatsApp message. You then take a short written test and have an interview.</p></details>
<details><summary>How many seats are there?</summary><p>Each batch has <?= fact('SEATS') ?> seats. They go to qualified applicants in the order they complete the process.</p></details>
</div></div></section>
<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>Fees and timings</h2></div>
<div class="faq">
<details><summary>How much does the course cost?</summary><p>The standard fee is <?= fact('FEE') ?>. You can get up to <?= fact('DISCOUNT') ?> off, depending on your interview.</p></details>
<details><summary>When does the next batch start?</summary><p>It starts on <?= fact('BATCH_DAY') ?>.</p></details>
<details><summary>When are the classes?</summary><p>Classes run <?= fact('DAYS') ?>, <?= fact('HOURS') ?>. There are no classes on Sundays or public holidays.</p></details>
<details><summary>Can I work or attend college at the same time?</summary><p>No. The course is full-time and you need at least 90% attendance to pass.</p></details>
</div></div></section>
<section class="sec"><div class="wrap split">
<div class="shead"><h2>The course</h2></div>
<div class="faq">
<details><summary>Do I need my own laptop?</summary><p>Yes. Bring a Windows laptop. We recommend 8 GB of RAM.</p></details>
<details><summary>How much of the course is in the lab?</summary><p>300 of the 480 learning hours are supervised lab work.</p></details>
<details><summary>Will I be allowed to use AI?</summary><p>Yes, after you have learned the basics by hand. From week 4 you use AI and check everything it gives you. You cannot use it in the tests that decide your result.</p></details>
</div></div></section>
<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>After the course</h2></div>
<div class="faq">
<details><summary>What certificate do I get?</summary><p>You get a Maestro course completion certificate if you pass. The <a href="<?= url('certification') ?>">certification page</a> lists the marks and attendance you need.</p></details>
<details><summary>Will I get a job?</summary><p>We cannot guarantee one. We help with your CV, portfolio and mock interviews, introduce you to employers and refer you for interviews.</p></details>
<details><summary>What is Maestro Hire via M-Guru?</summary><p>It is how Maestro Technology Services can hire top students directly. It depends on your performance and on the openings at the time.</p></details>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php';
