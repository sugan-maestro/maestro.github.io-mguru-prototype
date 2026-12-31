<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'terms',
    'title' => 'Terms | M-Guru',
    'desc' => 'The terms for using this website and joining the M-Guru Industrial IoT programme.',
    'path' => '/terms',
    'course' => false,
    'band' => false,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="sec legalp"><div class="wrap"><h1>Terms</h1>
<?php if (!setting('legal_approved')): ?><p class="draft">This is draft wording. It is waiting for approval before the site goes live. Refund and sponsorship terms are not included yet.</p><?php endif ?>
<h2>Admission</h2><p>Sending an application does not reserve a seat. Seats go to qualified applicants in the order they complete the test, the interview and the joining steps.</p>
<h2>Fee and discount</h2><p>The standard fee is <?= fact('FEE') ?>. A discount of up to <?= fact('DISCOUNT') ?> depends on your interview. We confirm your fee before you join.</p>
<h2>Attendance and conduct</h2><p>The course is full-time and needs at least 90% attendance. Students must follow the lab safety rules and the course rules. Breaking them can end a student’s place on the course.</p>
<h2>Certificate</h2><p>The course completion certificate is given only to students who meet the requirements on the <a href="<?= url('certification') ?>">certification page</a>.</p>
<h2>Jobs</h2><p>Placement help includes employer introductions and interview referrals. Employment is not guaranteed.</p>
<h2>Changes</h2><p>We may need to change dates, timings or course content. If a change affects a batch you have joined, we will tell you.</p>
<h2>Names and trademarks</h2><p>Delta, Mitsubishi Electric, Siemens and other product names belong to their owners. We use them only to describe the course content.</p>
<h2>Questions</h2><p>Email <a href="mailto:<?= fact('EMAIL') ?>"><?= fact('EMAIL') ?></a> or call <a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a>.</p>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
