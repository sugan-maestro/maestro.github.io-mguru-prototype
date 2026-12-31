<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'brochure',
    'title' => 'Course Brochure (PDF) | M-Guru Industrial IoT Programme',
    'desc' => 'Read or download the four-page brochure for the Industrial IoT & Industry 4.0 Engineer programme starting {{BATCH}}.',
    'path' => '/brochure',
    'course' => true,
    'band' => true,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/hero-robot.webp?v=71b87df1') ?>" srcset="<?= url('assets/site/img/hero-robot-800.webp?v=a9620583') ?> 800w, <?= url('assets/site/img/hero-robot.webp?v=71b87df1') ?> 1400w" sizes="54vw" width="1400" height="847" alt="" loading="lazy" style="object-position:50% 25%"></div><div class="wrap"><div>
<h1>Course brochure</h1>
<p class="lead">Four pages with the 12 weeks, the tools you will use, the jobs it prepares you for and how to join. The fee is on the <a href="<?= url('admission') ?>">Admissions and fees</a> page.</p>
<div class="btns"><a class="btn btn-a" href="<?= url('assets/site/m-guru-brochure.pdf') ?>" download>Download the PDF</a><a class="btn btn-o" href="<?= url('assets/site/m-guru-brochure.pdf') ?>">Open it here</a></div>
</div></div></section>
<section class="sec alt"><div class="wrap flip" tabindex="0" role="group" aria-label="Brochure reader. Use the left and right arrow keys to turn the page.">
<div class="fstage"><canvas hidden aria-hidden="true"></canvas><div class="fpages"><img src="<?= url('assets/site/img/brochure-1.webp?v=9cf2f717') ?>" width="1240" height="1754" alt="Brochure page 1: the programme, next batch date, class timing and seats" loading="lazy"><img src="<?= url('assets/site/img/brochure-2.webp?v=039b53f2') ?>" width="1240" height="1754" alt="Brochure page 2: learning hours, equipment, the daily plan and who can join" loading="lazy"><img src="<?= url('assets/site/img/brochure-3.webp?v=bbe2bf58') ?>" width="1240" height="1754" alt="Brochure page 3: the 12 weeks, the tools and the capstone project" loading="lazy"><img src="<?= url('assets/site/img/brochure-4.webp?v=0d0c5785') ?>" width="1240" height="1754" alt="Brochure page 4: jobs, what you graduate with, how to join and contact details" loading="lazy"></div></div>
<div class="fbar"><button data-f="prev" aria-label="Previous page"><svg viewBox="0 0 16 16"><path d="M10 3L5 8l5 5"/></svg></button><span class="fno" aria-live="polite">Page 1 of 4</span><button data-f="next" aria-label="Next page"><svg viewBox="0 0 16 16"><path d="M6 3l5 5-5 5"/></svg></button><i></i><button data-f="zoom" aria-pressed="false">Zoom in</button><button data-f="full">Full screen</button><a href="<?= url('assets/site/m-guru-brochure.pdf') ?>" download>Download</a></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
