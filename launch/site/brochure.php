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
<section class="bhead"><div class="wrap"><div>
<h1>Course brochure</h1>
<p class="lead">Drag a page or use the arrows to turn it, and use the plus button to read it larger. The fee is on the <a href="<?= url('admission') ?>">Admissions and fees</a> page.</p></div>
<div class="btns"><a class="btn btn-a" href="<?= url('assets/site/m-guru-brochure.pdf') ?>" download>Download the PDF</a></div>
</div></section>
<section class="bread"><div class="wrap flip" id="reader" tabindex="0" role="group" aria-label="Brochure reader. Use the left and right arrow keys to turn the page.">
<div class="fstage"><canvas hidden role="img"></canvas><div class="fpages"><img id="page-1" src="<?= url('assets/site/img/brochure-1.webp?v=53fe9d03') ?>" data-svg="<?= url('assets/site/img/brochure-1.svg?v=199ab77e') ?>" data-small="<?= url('assets/site/img/brochure-1-480.webp?v=6e627ca0') ?>" width="1240" height="1754" alt="Brochure page 1: the programme, next batch date, class timing and seats" loading="lazy"><img id="page-2" src="<?= url('assets/site/img/brochure-2.webp?v=4029ef3e') ?>" data-svg="<?= url('assets/site/img/brochure-2.svg?v=ba0a51a4') ?>" data-small="<?= url('assets/site/img/brochure-2-480.webp?v=756fb2ef') ?>" width="1240" height="1754" alt="Brochure page 2: learning hours, equipment, the daily plan and who can join" loading="lazy"><img id="page-3" src="<?= url('assets/site/img/brochure-3.webp?v=066e9b85') ?>" data-svg="<?= url('assets/site/img/brochure-3.svg?v=c5abfd6f') ?>" data-small="<?= url('assets/site/img/brochure-3-480.webp?v=40af999c') ?>" width="1240" height="1754" alt="Brochure page 3: the 12 weeks, the tools and the capstone project" loading="lazy"><img id="page-4" src="<?= url('assets/site/img/brochure-4.webp?v=c6b5a9c1') ?>" data-svg="<?= url('assets/site/img/brochure-4.svg?v=bfae44d3') ?>" data-small="<?= url('assets/site/img/brochure-4-480.webp?v=a78e0f98') ?>" width="1240" height="1754" alt="Brochure page 4: jobs, what you graduate with, how to join and contact details" loading="lazy"></div></div>
<div class="fbar"><button data-f="prev" aria-label="Previous page"><svg viewBox="0 0 16 16"><path d="M10 3L5 8l5 5"/></svg></button><span class="fno" aria-live="polite">Page 1 of 4</span><button data-f="next" aria-label="Next page"><svg viewBox="0 0 16 16"><path d="M6 3l5 5-5 5"/></svg></button><i></i><button data-f="out" aria-label="Zoom out"><svg viewBox="0 0 16 16"><path d="M3 8h10"/></svg></button><button data-f="in" aria-label="Zoom in"><svg viewBox="0 0 16 16"><path d="M3 8h10M8 3v10"/></svg></button><i></i><button data-f="full" aria-label="Full screen"><svg viewBox="0 0 16 16"><path d="M2 6V2h4M10 2h4v4M14 10v4h-4M6 14H2v-4"/></svg></button></div>
</div></section>
<section class="sec"><div class="wrap"><h2>What each page covers</h2>
<ul class="bcov"><li><a href="#page-1" data-page="1"><img src="<?= url('assets/site/img/brochure-1-480.webp?v=6e627ca0') ?>" width="480" height="678" alt="" loading="lazy"><span><strong>The course in short</strong><span>The next batch starts on <?= fact('BATCH') ?>. It is full-time for 12 weeks, <?= fact('DAYS') ?>, <span class="nw"><?= fact('HOURS') ?></span>, with <?= fact('SEATS') ?> seats.</span><b>Read page 1</b></span></a></li><li><a href="#page-2" data-page="2"><img src="<?= url('assets/site/img/brochure-2-480.webp?v=756fb2ef') ?>" width="480" height="678" alt="" loading="lazy"><span><strong>How you learn</strong><span>You get 480 learning hours, with 300 of them in the lab. Each day has a lesson, lab work and a review.</span><b>Read page 2</b></span></a></li><li><a href="#page-3" data-page="3"><img src="<?= url('assets/site/img/brochure-3-480.webp?v=40af999c') ?>" width="480" height="678" alt="" loading="lazy"><span><strong>The 12 weeks</strong><span>See what you learn and build each week, the tools you use and the capstone project.</span><b>Read page 3</b></span></a></li><li><a href="#page-4" data-page="4"><img src="<?= url('assets/site/img/brochure-4-480.webp?v=a78e0f98') ?>" width="480" height="678" alt="" loading="lazy"><span><strong>Jobs and how to join</strong><span>Read about the jobs you can prepare for, what you leave with and the five steps to join.</span><b>Read page 4</b></span></a></li></ul>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
