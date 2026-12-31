</main>
<?php if ($page['band']): ?>
<section class="band" aria-label="Apply"><div class="wrap"><div class="bandc"><div><h2>Apply for the <?= fact('BATCH') ?> batch</h2><p>There are <?= fact('SEATS') ?> seats. Our admissions team will call you to book your test.</p></div><div class="btns"><a class="btn btn-k" href="<?= url('enroll') ?>">Apply now</a><a class="btn btn-n" href="tel:<?= fact('TEL') ?>">Call <?= fact('PHONE') ?></a></div></div></div></section>
<?php endif ?>
<footer><div class="wrap cols">
<div><a class="logo" href="<?= url() ?>"><img src="<?= url('assets/site/img/logo.webp?v=d964ae49') ?>" width="340" height="84" alt="M-Guru home"></a><p>An initiative of Velava Foundation with Maestro Technology Services, Coimbatore.</p></div>
<div><h2>Programme</h2><ul><li><a href="<?= url('courses') ?>">Overview</a></li><li><a href="<?= url('course-details') ?>">Full syllabus</a></li><li><a href="<?= url('certification') ?>">Certification</a></li><li><a href="<?= url('brochure') ?>">Brochure</a></li></ul></div>
<div><h2>Joining</h2><ul><li><a href="<?= url('admission') ?>">Admissions &amp; fees</a></li><li><a href="<?= url('enroll') ?>">Apply now</a></li><li><a href="<?= url('placements') ?>">Placements</a></li><li><a href="<?= url('faq') ?>">FAQ</a></li></ul></div>
<div><h2>Contact</h2><ul><li><a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a></li><li><a href="mailto:<?= fact('EMAIL') ?>"><?= fact('EMAIL') ?></a></li><li><a href="<?= fact('MAP') ?>"><?= fact('ADDRESS') ?></a></li></ul></div>
<a class="qr" href="<?= fact('WA') ?>"><img src="<?= url('assets/site/img/qr-whatsapp.svg?v=4e639de8') ?>" width="132" height="132" alt="QR code that opens a WhatsApp chat with M-Guru" loading="lazy"><span><strong>Scan to chat on WhatsApp</strong><?= fact('PHONE') ?></span></a>
</div><div class="wrap legal"><p>Placement assistance includes employer introductions and interview referrals. Employment is not guaranteed. Delta, Mitsubishi Electric, Siemens and other product names belong to their owners and only describe course content.</p><p>© <?= max(2027, (int) date('Y')) ?> Velava Foundation. <a href="<?= url('privacy-policy') ?>">Privacy</a>, <a href="<?= url('terms') ?>">Terms</a></p></div></footer>
<nav class="mbar" aria-label="Quick contact"><a href="tel:<?= fact('TEL') ?>">Call</a><a href="<?= fact('WA') ?>">WhatsApp</a><a href="<?= url('enroll') ?>">Apply now</a></nav>
<script src="<?= url('assets/site/lenis.min.js?v=5c9c67ad') ?>" defer></script>
<script src="<?= url('assets/site/motion.min.js?v=4573ebed') ?>" defer></script>
<script src="<?= url('assets/site/site.js?v=d571a8cd') ?>" defer></script>
</body></html>
