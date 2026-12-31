<?php
// Checks and emails the application form (enroll.php) and the question form (contact.php).
// The fields, their rules and their messages are in fields.php.
// The email account is in mail-config.php, in the main website folder. That file must never be shared or put on GitHub.

$FORM = ['old' => [], 'errors' => [], 'notice' => ''];

function form_text($name, $max, $lines)
{
    $v = isset($_POST[$name]) && is_string($_POST[$name]) ? $_POST[$name] : '';
    if (!preg_match('//u', $v)) $v = '';                                       // not valid text
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    if (!$lines) $v = preg_replace('/\s+/u', ' ', $v);                         // one line only, so it cannot add email headers
    $v = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v));
    return preg_match('/^.{0,' . (int) $max . '}/us', $v, $m) ? $m[0] : '';
}

// True when this connection has already sent too many forms this hour. Keeps only a scrambled address and times.
function form_too_many()
{
    $ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : $_SERVER['REMOTE_ADDR'];
    $file = sys_get_temp_dir() . '/mguru-form-' . hash('sha256', SITE . $ip);
    if (is_link($file)) return false;                                          // never write through a link someone else placed
    $h = @fopen($file, 'c+');
    if (!$h) return false;
    flock($h, LOCK_EX);
    $times = array_filter(explode(',', (string) stream_get_contents($h)), function ($t) { return (int) $t > time() - 3600; });
    $full = count($times) >= setting('max_per_hour');
    if (!$full) $times[] = time();
    ftruncate($h, 0);
    rewind($h);
    fwrite($h, implode(',', $times));
    fclose($h);
    return $full;
}

function form_email($subject, $body, $reply, $name)
{
    $file = SITE . '/mail-config.php';
    if (!is_file($file) || !is_file(SITE . '/lib/phpmailer/PHPMailer.php')) {
        error_log('M-Guru form: mail-config.php or lib/phpmailer is missing');
        return false;
    }
    foreach (['Exception', 'PHPMailer', 'SMTP'] as $c) require_once SITE . "/lib/phpmailer/$c.php";
    $c = require $file;
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $c['host'];
        $mail->Port = $c['port'];
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = $c['secure'] === 'ssl' ? 'ssl' : 'tls';
        $mail->Username = $c['username'];
        $mail->Password = $c['password'];
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 20;
        $mail->setFrom($c['from_email'], $c['from_name']);
        $mail->addAddress(setting('mail_to'));
        if ($reply !== '') $mail->addReplyTo($reply, $name);
        $mail->Subject = $subject;
        $mail->Body = $body;
        return $mail->send();
    } catch (\Throwable $e) {
        error_log('M-Guru form: the email was not sent. ' . $mail->ErrorInfo);
        return false;
    }
}

// Runs at the top of a form page. After a good send it opens the thank-you page, so a refresh cannot send twice.
function form_handle($form)
{
    global $FORM;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $fields = (require __DIR__ . '/fields.php')[$form];
    $next = 'Location: ' . html_entity_decode(url('enroll/thank-you')) . ($form === 'question' ? '?for=question' : '');

    foreach ($fields as $n => $f) $FORM['old'][$n] = form_text($n, $f['max'], $f['type'] === 'textarea');
    $v = $FORM['old'];

    // Only programs fill the hidden box. They see the normal result and nothing is sent.
    if (form_text('website', 200, false) !== '') { header($next, true, 303); exit; }

    foreach ($fields as $n => $f) {
        $need = $f['required'] || ($n === 'email' && isset($v['callchoice']) && $v['callchoice'] === 'Email');
        if ($v[$n] === '') { $ok = !$need; }
        elseif ($f['type'] === 'tel') { $ok = (bool) preg_match('/^(91|0)?[6-9]\d{9}$/', preg_replace('/\D/', '', $v[$n])); }
        elseif ($f['type'] === 'email') { $ok = (bool) filter_var($v[$n], FILTER_VALIDATE_EMAIL); }
        elseif ($f['options']) { $ok = in_array($v[$n], $f['options'], true); }
        else { $ok = true; }
        if (!$ok) $FORM['errors'][$n] = $f['msg'];
    }
    if ($FORM['errors']) {
        http_response_code(422);
        $FORM['notice'] = 'Nothing was sent yet. Please correct the marked fields.';
        return;
    }

    $call = 'Please call or WhatsApp us on ' . html_entity_decode(fact('PHONE')) . '.';
    $from = isset($_SERVER['HTTP_ORIGIN']) ? parse_url($_SERVER['HTTP_ORIGIN']) : null;
    if ($from && isset($from['host'])) {
        $origin = $from['host'] . (isset($from['port']) ? ':' . $from['port'] : '');
        if (strcasecmp($origin, $_SERVER['HTTP_HOST']) !== 0) {
            http_response_code(403);
            $FORM['notice'] = 'This form can only be sent from our own website. ' . $call;
            return;
        }
    }
    if (form_too_many()) {
        http_response_code(429);
        $FORM['notice'] = 'Too many forms were sent from this connection, so we could not send yours. ' . $call;
        return;
    }

    $body = ($form === 'question' ? 'New question' : 'New application') . " from the M-Guru website\n\n";
    foreach ($fields as $n => $f) {
        $body .= $f['label'] . (substr($f['label'], -1) === '?' ? '' : ':') . ($f['type'] === 'textarea' ? "\n" : ' ') . ($v[$n] === '' ? 'Not given' : $v[$n]) . "\n";
    }
    $when = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    $body .= "\n" . ($form === 'question' ? '' : 'Batch on the website: ' . html_entity_decode(fact('BATCH')) . "\n") . 'Sent: ' . $when->format('d M Y, h:i A') . "\n";
    $subject = ($form === 'question' ? 'New question: ' : 'New application: ') . $v['name'];

    if (!form_email($subject, $body, $v['email'], $v['name'])) {
        http_response_code(500);
        $FORM['notice'] = 'Sorry, we could not send your details just now. ' . $call;
        return;
    }
    header($next, true, 303);
    exit;
}

// Used inside the form: what the visitor typed, and what needs correcting.
function old($n) { global $FORM; return e(isset($FORM['old'][$n]) ? $FORM['old'][$n] : ''); }
function chosen($n, $option, $word, $default = false)
{
    global $FORM;
    return (isset($FORM['old'][$n]) ? $FORM['old'][$n] === $option : $default) ? " $word" : '';
}
function bad($n) { global $FORM; return isset($FORM['errors'][$n]) ? " aria-invalid=\"true\" aria-describedby=\"$n-err\"" : ''; }
function error_for($n) { global $FORM; return isset($FORM['errors'][$n]) ? "<p class=\"err\" id=\"$n-err\">" . e($FORM['errors'][$n]) . '</p>' : ''; }
function form_notice() { global $FORM; return $FORM['notice'] === '' ? '' : '<p class="err" role="alert">' . e($FORM['notice']) . '</p>'; }
