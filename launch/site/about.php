<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'about',
    'title' => 'About M-Guru: Velava Foundation and Maestro, Coimbatore',
    'desc' => 'M-Guru is an initiative of Velava Foundation with Maestro Technology Services, the company behind M-Connect.',
    'path' => '/about',
    'course' => false,
    'band' => true,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/class-review.webp?v=acf2e1bc') ?>" srcset="<?= url('assets/site/img/class-review-800.webp?v=207f38b0') ?> 800w, <?= url('assets/site/img/class-review.webp?v=acf2e1bc') ?> 1280w" sizes="54vw" width="1280" height="853" alt="" loading="lazy" style="object-position:50% 30%"></div><div class="wrap"><div>
<h1>Training from a team that connects factories</h1>
<p class="lead">M-Guru is an initiative of Velava Foundation with Maestro Technology Services in Coimbatore. We started it to close the gap between what colleges teach and what industry needs.</p>
</div></div></section>
<section class="sec"><div class="wrap">
<div class="shead"><h2>Who does what</h2></div>
<dl class="grid3 org">
<div class="card"><dt>Velava Foundation</dt><dd>The foundation runs M-Guru. It is registered with the Ministry of Corporate Affairs, and works through education, research and community development.</dd></div>
<div class="card"><dt>Maestro Technology Services</dt><dd>Maestro is the technology company that works with M-Guru. It issues the course completion certificate and can hire top students.</dd></div>
<div class="card"><dt>M-Connect</dt><dd><a href="https://mconnecti4.com/">M-Connect</a> is Maestro’s product for connecting factory machines to live dashboards. The course is built around how that team works.</dd></div>
</dl></div></section>
<section class="sec dark"><div class="wrap split">
<div><h2>Why that matters to you</h2></div>
<div class="lit"><p>In factories, the Maestro team connects older PLCs, energy meters, gateways, MQTT and dashboards. Your capstone follows the same steps, from the first tag list to the final acceptance test.</p><p>You practise on Delta, Mitsubishi and Siemens PLCs in Coimbatore, with no more than <?= fact('SEATS') ?> students in a batch.</p></div>
</div></section>
<section class="sec"><div class="wrap grid2">
<div class="card"><h2 style="margin-bottom:16px">Our vision</h2><p>We want a society where education gives people the power to move forward, and where that progress is shared through service.</p></div>
<div class="card"><h2 style="margin-bottom:16px">Our values</h2><p>Our work is guided by Lord Murugan’s values of kindness, courage and strength. We bring them to how we teach and how we treat each student.</p></div>
</div></section>
<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>Visit us</h2><p>You are welcome to visit before you apply. Please call first so that someone is free to show you around.</p></div>
<div class="card"><p><strong><?= fact('ADDRESS') ?></strong></p><p><?= fact('OFFICE') ?></p><div class="btns"><a class="btn btn-n" href="tel:<?= fact('TEL') ?>">Call <?= fact('PHONE') ?></a><a class="btn btn-n" href="<?= fact('MAP') ?>">Open in Google Maps</a></div></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
