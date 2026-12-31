<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'admission',
    'title' => 'Admissions and Fees: Industrial IoT Course in Coimbatore | M-Guru',
    'desc' => 'The course fee is {{FEE}} with up to {{DISCOUNT}} off. The next batch starts {{BATCH}} with {{SEATS}} seats. See who can join and how to apply.',
    'path' => '/admission',
    'course' => true,
    'band' => true,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero"><div class="wrap"><div>
<h1>Admissions and fees</h1>
<p class="lead">The next batch of the Industrial IoT &amp; Industry 4.0 Engineer programme starts on <?= fact('BATCH_DAY') ?>. Send your application and our admissions team will call you to book your test.</p>
<div class="btns"><a class="btn btn-a" href="<?= url('enroll') ?>">Apply now</a><a class="btn btn-o" href="<?= fact('WA') ?>">Ask on WhatsApp</a></div>
</div>
<div class="ticket"><h2>Course fee</h2><p class="date"><?= fact('FEE') ?></p>
<dl class="facts"><div><dt>Discount</dt><dd>Up to <?= fact('DISCOUNT') ?></dd></div><div><dt>Batch starts</dt><dd><?= fact('BATCH') ?></dd></div><div><dt>Seats</dt><dd><?= fact('SEATS') ?></dd></div></dl></div>
</div></section>

<section class="sec"><div class="wrap">
<div class="shead"><h2>Next batch</h2></div>
<dl class="big card"><div><dt>Starts</dt><dd><?= fact('BATCH_DAY') ?></dd></div><div><dt>Classes</dt><dd><?= fact('DAYS') ?></dd></div><div><dt>Time</dt><dd><?= fact('HOURS') ?></dd></div><div><dt>Length</dt><dd>12 weeks, full-time</dd></div><div><dt>Batch size</dt><dd><?= fact('SEATS') ?> students</dd></div><div><dt>Place</dt><dd>Kaapikadai, Coimbatore</dd></div></dl>
<p class="note">There are no classes on Sundays or public holidays.</p>
</div></section>

<section class="sec alt" id="fees"><div class="wrap split">
<div class="shead"><h2>Your fee depends on your interview</h2><p>The standard fee is <?= fact('FEE') ?>. Do well in the interview and you can get up to <?= fact('DISCOUNT') ?> off.</p></div>
<div class="card"><p class="price"><?= fact('FEE_MIN') ?> to <?= fact('FEE') ?></p><div class="scale"><div class="track" role="img" aria-label="The fee ranges from <?= fact('FEE_MIN') ?> with the full discount to <?= fact('FEE') ?> with none"></div></div><p>The lowest fee is with the full <?= fact('DISCOUNT') ?> discount. The lighter part is what a strong interview can save you.</p></div>
</div></section>

<section class="sec"><div class="wrap grid2">
<div class="card"><h2 style="margin-bottom:20px">Who can join</h2><ul class="ticks"><li>BE and BTech graduates</li><li>Diploma graduates</li><li>Final-semester students, after their exams</li><li>EEE, ECE, EIE, Mechatronics, Mechanical, CSE and related branches</li><li>There is no age limit</li></ul></div>
<div class="card"><h2 style="margin-bottom:20px">What you need</h2><ul class="ticks"><li>Basic maths, electrical concepts and PC skills</li><li>Your own Windows laptop, 8 GB RAM recommended</li><li>Time to attend full-time for 12 weeks</li><li>You do not need PLC or coding experience</li></ul></div>
</div></section>

<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>How to join</h2><p>Seats go to qualified applicants in the order they complete the process, so apply early.</p></div>
<ol class="steps card rail">
<li><h3>Apply</h3><span>Fill in the online form, call <?= fact('PHONE') ?> or send a WhatsApp message.</span></li>
<li><h3>Take a short written test</h3><span>It checks your basic knowledge and reasoning.</span></li>
<li><h3>Meet us for an interview</h3><span>We talk about your interest and suitability. Your result decides your discount.</span></li>
<li><h3>Confirm your seat</h3><span>We go through the schedule and your fee.</span></li>
<li><h3>Prepare at home</h3><span>Finish the self-paced Python, Linux and number basics.</span></li>
<li><h3>Start in the lab</h3><span>Your first day is <?= fact('BATCH_DAY') ?>.</span></li>
</ol></div></section>

<section class="sec"><div class="wrap split">
<div class="shead"><h2>Maestro Hire via M-Guru</h2></div>
<div class="card"><p>Maestro Technology Services works with M-Guru and can hire top students directly after the course. Selection depends on your performance and on the openings available. It is not automatic.</p><p>For other employers, we help with your CV, portfolio, mock interviews and introductions. Employment is not guaranteed.</p></div>
</div></section>

<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>Admission questions</h2><p>Anything else? Call <a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a>, <?= fact('DAYS') ?>.</p></div>
<div class="faq">
<details><summary>How is the discount decided?</summary><p>It depends on your performance in the interview. The most you can get is <?= fact('DISCOUNT') ?> off the <?= fact('FEE') ?> fee.</p></details>
<details><summary>How many seats are there?</summary><p>Each batch has <?= fact('SEATS') ?> seats.</p></details>
<details><summary>Can I join in my final semester?</summary><p>Yes, once your exams are over. The course is full-time, so you cannot attend college classes alongside it.</p></details>
<details><summary>Do I need to know programming?</summary><p>No. You learn Python and embedded C from the beginning, by hand first and then with AI tools.</p></details>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php';
