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
<section class="miss"><canvas class="hoop" tabindex="0" role="img" aria-label="Basketball game. Use the arrow keys to aim and Enter to shoot." hidden></canvas>
<div class="mtop"><h1>We could not find that page</h1><p class="hbar" hidden><span>Score <b class="hpts">0</b></span><span class="hlives" role="img" aria-label="3 balls left"><i></i><i></i><i></i></span><span>Best <b class="hbest">0</b></span></p></div>
<div class="mend"><p class="hsay" role="status">The address may have changed.</p><a class="btn btn-a" href="<?= url() ?>">Go to the home page</a></div></section>
<script src="<?= url('assets/site/miss.js?v=7b3da035') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php';
