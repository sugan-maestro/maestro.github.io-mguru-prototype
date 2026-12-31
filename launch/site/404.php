<?php
require __DIR__ . '/includes/site.php';
http_response_code(404);
$page = [
    'name' => '404',
    'title' => 'Page not found | M-Guru',
    'desc' => 'This page does not exist.',
    'path' => '/404',
    'course' => false,
    'band' => false,
    'hidden' => true,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim miss"><div class="wrap"><div class="mtx"><h1>We could not find that page</h1>
<p class="lead">The address may have changed. Go to the home page, or call us and we will help.</p>
<div class="btns"><a class="btn btn-a" href="<?= url() ?>">Go to the home page</a><a class="btn btn-o" href="<?= url('courses') ?>">See the programme</a></div></div>
<div class="hoop" hidden><canvas tabindex="0" role="img" aria-label="Basketball game. Use the arrow keys to aim and Enter to shoot."></canvas>
<p class="hhelp">Or take a shot. Pull the ball down, aim along the dots and let go.</p>
<div class="hbar"><p class="hleft">Shots left <b>5</b></p><p class="hsay" role="status">Make 3 of 5 to win.</p><p class="hmade">Made <b>0</b></p></div><button class="btn btn-o" type="button" hidden>Play again</button></div></div></section>
<script src="<?= url('assets/site/miss.js?v=6cba76e8') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php';
