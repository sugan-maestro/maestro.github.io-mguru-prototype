<?php
require __DIR__ . '/includes/site.php';
$page = [
    'name' => 'certification',
    'title' => 'Course Certificate and Pass Marks | M-Guru Coimbatore',
    'desc' => 'How you earn the Maestro course completion certificate: 90% attendance, 60% overall, and what each assessment is worth.',
    'path' => '/certification',
    'course' => true,
    'band' => true,
    'hidden' => false,
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero slim"><div class="hside" aria-hidden="true"><img src="<?= url('assets/site/img/class-practice.webp?v=4e74fce3') ?>" width="800" height="800" alt="" loading="lazy" style="object-position:50% 62%"></div><div class="wrap"><div>
<h1>A certificate you earn by building</h1>
<p class="lead">You receive a Maestro course completion certificate when you meet the attendance, safety and practical requirements. Attending the classes alone is not enough.</p>
</div></div></section>
<section class="sec"><div class="wrap">
<div class="shead"><h2>95% of your score is practical work</h2><p>Theory checks make up the other 5%.</p></div>
<div class="card"><div class="wbar" aria-hidden="true"><i style="flex:25">25</i><i style="flex:25">25</i><i style="flex:20">20</i><i style="flex:15">15</i><i style="flex:10">10</i><i style="flex:5">5</i></div>
<dl class="wlist"><div><dt>Weekly practical labs</dt><dd>25%</dd></div><div><dt>Final capstone</dt><dd>25%</dd></div><div><dt>Eight mini-projects</dt><dd>20%</dd></div><div><dt>Fault-finding and code-review tests, without AI</dt><dd>15%</dd></div><div><dt>Final practical and technical interview</dt><dd>10%</dd></div><div><dt>Theory checks</dt><dd>5%</dd></div></dl></div>
</div></section>
<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>What you need to pass</h2><p>You must meet every one of these.</p></div>
<ul class="ticks card"><li>At least 90% attendance</li><li>Every critical lab signed off</li><li>At least 60% overall</li><li>At least 50% in the fault-finding tests, in the capstone and in your final individual practical</li><li>A pass in the safe wiring and equipment check</li><li>Your capstone handover pack submitted</li></ul>
</div></section>
<section class="sec"><div class="wrap split">
<div class="shead"><h2>Grades</h2></div>
<dl class="grades"><div class="card s1"><dt>Pass</dt><dd>60 to 69%</dd></div><div class="card s3"><dt>Merit</dt><dd>70 to 79%</dd></div><div class="card s4"><dt>Distinction</dt><dd>80% and above</dd></div></dl>
</div></section>
<section class="sec alt"><div class="wrap split">
<div class="shead"><h2>What the certificate is, and is not</h2></div>
<div class="card"><p>It shows that you completed this course and passed its practical assessments. It is issued as a Maestro course completion certificate.</p><p>It is not a Delta, Mitsubishi or Siemens certificate, and it is not an ISA or IEC certification. It does not guarantee a job.</p><p>Employers can also see your work directly, in your GitHub portfolio, lab workbook and capstone handover pack.</p></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
