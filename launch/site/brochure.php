<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'brochure',
    'title' => 'Course Brochure (PDF) | M-Guru Industrial IoT Programme',
    'desc' => 'Download the two-page brochure for the Industrial IoT & Industry 4.0 Engineer programme starting {{BATCH}}.',
    'path' => '/brochure',
    'course' => true,
    'band' => true,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/hero-robot.webp?v=71b87df1') ?>" srcset="<?= url('assets/site/img/hero-robot-800.webp?v=a9620583') ?> 800w, <?= url('assets/site/img/hero-robot.webp?v=71b87df1') ?> 1400w" sizes="54vw" width="1400" height="847" alt="" loading="lazy" style="object-position:50% 25%"></div><div class="wrap"><div>
<h1>Course brochure</h1>
<p class="lead">Two pages with the 12 weeks, the fee, the batch date and how to join. It is easy to print or to share with your family.</p>
<div class="btns"><a class="btn btn-a" href="<?= url('assets/site/m-guru-brochure.pdf') ?>" download>Download the PDF</a><a class="btn btn-o" href="<?= url('assets/site/m-guru-brochure.pdf') ?>">Open it here</a></div>
</div></div></section>
<section class="sec alt"><div class="wrap flip" tabindex="0" role="group" aria-label="Brochure reader. Use the left and right arrow keys to turn the page.">
<div class="fstage"><div class="fbook"><div class="leaf"><img class="p1" src="<?= url('assets/site/img/brochure-1.webp?v=5c01be1b') ?>" width="1240" height="1754" alt="Brochure page 1: the programme, batch date, fee and capstone" draggable="false"><img class="p2" src="<?= url('assets/site/img/brochure-2.webp?v=b1009f86') ?>" width="1240" height="1754" alt="Brochure page 2: the 12 weeks, jobs, how to join and contact details" draggable="false"></div></div></div>
<div class="fbar"><button data-f="prev" aria-label="Previous page"><svg viewBox="0 0 16 16"><path d="M10 3L5 8l5 5"/></svg></button><span class="fno" aria-live="polite">Page 1 of 2</span><button data-f="next" aria-label="Next page"><svg viewBox="0 0 16 16"><path d="M6 3l5 5-5 5"/></svg></button><i></i><button data-f="zoom" aria-pressed="false">Zoom in</button><button data-f="full">Full screen</button><a href="<?= url('assets/site/m-guru-brochure.pdf') ?>" download>Download</a></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
