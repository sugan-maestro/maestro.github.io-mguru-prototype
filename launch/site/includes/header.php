<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= facts_in($page['title']) ?></title>
<meta name="description" content="<?= facts_in($page['desc']) ?>">
<?php if (!$page['hidden']): ?><link rel="canonical" href="https://mguru.org<?= e($page['path']) ?>">
<?php endif ?>
<?php if ($page['hidden'] || !is_live()): ?><meta name="robots" content="noindex">
<?php endif ?>
<meta property="og:type" content="website"><meta property="og:site_name" content="M-Guru">
<meta property="og:title" content="<?= facts_in($page['title']) ?>"><meta property="og:description" content="<?= facts_in($page['desc']) ?>"><meta property="og:url" content="https://mguru.org<?= e($page['path']) ?>">
<meta property="og:image" content="https://mguru.org/assets/site/img/share.jpg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="M-Guru, 12-week Industrial IoT and Industry 4.0 course in Coimbatore"><meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="<?= url('assets/site/img/favicon.png?v=e35c93e1') ?>" type="image/png"><link rel="apple-touch-icon" href="<?= url('assets/site/img/apple-touch-icon.png?v=52a20a68') ?>">
<script nonce="<?= NONCE ?>">document.documentElement.className='js';setTimeout(function(){if(!window.mguru)document.documentElement.className=''},3000)</script>
<link rel="preload" href="<?= url('assets/site/fonts/poppins-latin-700-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= url('assets/site/fonts/inter-latin-wght-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= url('assets/site/fonts/poppins-latin-600-normal.woff2') ?>" as="font" type="font/woff2" crossorigin><?php if ($page['name'] === 'home'): ?>
<link rel="preload" as="image" href="<?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?>" imagesrcset="<?= url('assets/site/img/hero-assembly-800.webp?v=cff19144') ?> 800w, <?= url('assets/site/img/hero-assembly.webp?v=0fbb843f') ?> 1500w" imagesizes="(max-width:820px) 100vw, 61vw" fetchpriority="high">
<?php endif ?>
<link rel="stylesheet" href="<?= url('assets/site/style.css?v=d6991d1b') ?>">
<?php if ($page['course']): ?><script type="application/ld+json">{"@context": "https://schema.org", "@type": "Course", "name": "Industrial IoT & Industry 4.0 Engineer", "description": "A 12-week, full-time, hands-on course for engineering and diploma graduates.", "provider": {"@type": "EducationalOrganization", "name": "M-Guru", "url": "https://mguru.org/", "telephone": "<?= fact('TEL') ?>", "email": "<?= fact('EMAIL') ?>", "address": {"@type": "PostalAddress", "streetAddress": "Site No 4, Maestro Building, SP Garden, Sathy Road, Kaapikadai", "addressLocality": "Coimbatore", "addressRegion": "Tamil Nadu", "postalCode": "641035", "addressCountry": "IN"}}, "offers": {"@type": "Offer", "price": "<?= fact('FEE_NUM') ?>", "priceCurrency": "INR", "category": "Paid"}, "hasCourseInstance": {"@type": "CourseInstance", "courseMode": "Onsite", "startDate": "<?= fact('BATCH_ISO') ?>", "location": "Coimbatore", "courseWorkload": "PT480H"}}</script>
<?php endif ?>
<?php if (is_live() && setting('analytics')): ?>
<script nonce="<?= NONCE ?>" async src="https://www.googletagmanager.com/gtag/js?id=<?= e(setting('analytics')) ?>"></script>
<script nonce="<?= NONCE ?>">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= e(setting('analytics')) ?>')</script>
<?php endif ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="strip" role="region" aria-label="Next batch" data-until="<?= fact('BATCH_ISO') ?>"><div class="wrap"><span>Next batch starts <?= fact('BATCH_DAY') ?></span><span>Only <?= fact('SEATS') ?> seats</span><span class="togo" hidden></span></div></div>
<header class="top"><div class="wrap bar">
<a class="logo" href="<?= url() ?>"><img src="<?= url('assets/site/img/logo.webp?v=d964ae49') ?>" width="340" height="84" alt="M-Guru home"></a>
<nav class="nav" id="nav" aria-label="Main">
<a href="<?= url('courses') ?>"<?= current_page('courses') ?>>Programme</a>
<a href="<?= url('course-details') ?>"<?= current_page('course-details') ?>>Full syllabus</a>
<a href="<?= url('admission') ?>"<?= current_page('admission') ?>>Admissions &amp; fees</a>
<a href="<?= url('placements') ?>"<?= current_page('placements') ?>>Placements</a>
<a class="tel" href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a>
<a class="btn btn-a" href="<?= url('enroll') ?>"<?= current_page('enroll') ?>>Apply now</a>
</nav>
<button class="burger" aria-haspopup="dialog" aria-controls="om"><span>Menu</span><svg width="20" height="12" viewBox="0 0 20 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M1 2h18"/><path d="M1 10h18"/></svg></button>
</div></header>
<dialog class="om" id="om" aria-label="Menu" data-lenis-prevent><button class="omx" autofocus><span><i aria-hidden="true">Menu</i><b>Close</b></span><svg width="20" height="12" viewBox="0 0 20 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M1 2h18"/><path d="M1 10h18"/></svg></button><div class="omc"><div class="omi"><div class="omt"><a class="logo" href="<?= url() ?>"><img src="<?= url('assets/site/img/logo.webp?v=d964ae49') ?>" width="340" height="84" alt="M-Guru home"></a></div>
<div class="omb"><nav aria-label="All pages"><ul><li style="--i:0"><a href="<?= url() ?>"<?= current_page('home') ?>>Home</a></li><li style="--i:1"><a href="<?= url('courses') ?>"<?= current_page('courses') ?>>Programme</a></li><li style="--i:2"><a href="<?= url('course-details') ?>"<?= current_page('course-details') ?>>Full syllabus</a></li><li style="--i:3"><a href="<?= url('admission') ?>"<?= current_page('admission') ?>>Admissions &amp; fees</a></li><li style="--i:4"><a href="<?= url('certification') ?>"<?= current_page('certification') ?>>Certification</a></li><li style="--i:5"><a href="<?= url('placements') ?>"<?= current_page('placements') ?>>Placements</a></li><li style="--i:6"><a href="<?= url('about') ?>"<?= current_page('about') ?>>About</a></li><li style="--i:7"><a href="<?= url('faq') ?>"<?= current_page('faq') ?>>FAQ</a></li><li style="--i:8"><a href="<?= url('contact') ?>"<?= current_page('contact') ?>>Contact</a></li></ul></nav>
<div class="oms" style="--i:6"><p><strong>Next batch</strong><?= fact('BATCH_DAY') ?></p><p><strong>Call</strong><a href="tel:<?= fact('TEL') ?>"><?= fact('PHONE') ?></a></p><p class="btns"><a class="btn btn-a" href="<?= url('enroll') ?>"<?= current_page('enroll') ?>>Apply now</a><a class="btn btn-n" href="<?= url('brochure') ?>">Read the brochure</a></p><p><strong>Visit</strong><a href="<?= fact('MAP') ?>"><?= fact('ADDRESS') ?></a></p></div></div></div></div></dialog>
<main id="main">
