<?php
// Settings for the website. Safe to edit.
return [
    // Applications and questions are emailed to this address.
    'mail_to' => 'info@mguru.org',

    // Google Analytics. It only runs on the real address below, never on a test copy. Leave empty to turn it off.
    'analytics' => 'G-FEVW21QQHW',

    // The real address. On any other address the pages ask Google not to list them.
    'live_host' => 'mguru.org',

    // Change to true once the Privacy and Terms wording is approved. This removes the "draft wording" note.
    'legal_approved' => false,

    // How many times one internet connection can send a form in an hour. A college shares one connection, so keep this generous.
    'max_per_hour' => 20,
];
