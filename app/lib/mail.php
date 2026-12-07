<?php
/*
 * Notification emails via PHP mail() - works on Hostinger once the "from" address exists on your
 * domain (hPanel → Emails). Failures are logged, never shown to visitors: the lead is already saved.
 */
function notification_recipients(): string
{
    $recipients = ['hello@morphoraspaces.com'];
    $seen = ['hello@morphoraspaces.com' => true];
    foreach (explode(',', setting('notify_email')) as $email) {
        $email = trim($email);
        if ($email === '') continue;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            error_log('Morphora: ignoring invalid notification email address.');
            continue;
        }
        $key = strtolower($email);
        if (!isset($seen[$key])) {
            $recipients[] = $email;
            $seen[$key] = true;
        }
    }
    return implode(', ', $recipients);
}

function send_mail(string $to, string $subject, string $text, ?string $replyTo = null): bool
{
    $recipients = array_values(array_unique(array_map('trim', explode(',', $to))));
    if (!$recipients) {
        error_log('Morphora: could not send mail: no recipients configured.');
        return false;
    }
    foreach ($recipients as $recipient) {
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            error_log('Morphora: could not send mail: invalid recipient address.');
            return false;
        }
    }
    $to = implode(', ', $recipients);
    $from = (string)cfg('mail_from', 'no-reply@' . (parse_url((string)cfg('base_url'), PHP_URL_HOST) ?: 'localhost'));
    $name = setting('site_name', 'Morphora Spaces');
    $headers = [
        'From: ' . mb_encode_mimeheader($name . ' Website') . " <{$from}>",
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: Morphora',
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers[] = "Reply-To: {$replyTo}";
    $ok = @mail($to, mb_encode_mimeheader($subject), $text, implode("\r\n", $headers), '-f' . $from);
    if (!$ok) error_log("Morphora: could not send mail to {$to}: {$subject}");
    return $ok;
}

function notify_enquiry(array $d, int $id): void
{
    $lines = [];
    foreach (['Contact Name' => 'name', 'Company Name' => 'company', 'Phone' => 'phone', 'Email' => 'email', 'City' => 'city', 'When do you want to start' => 'start', 'Project Size' => 'size', 'Remarks' => 'message', 'From page' => 'page', 'Campaign' => 'utm'] as $label => $k) {
        if (!empty($d[$k])) $lines[] = str_pad($label . ':', 13) . $d[$k];
    }
    $src = $d['source'] === 'chat' ? 'chat assistant' : 'enquiry form';
    $text = "New enquiry from the website {$src}.\n\n" . implode("\n", $lines) .
        "\n\nOpen in admin: " . abs_url('/admin/?r=enquiries&id=' . $id) . "\n";
    send_mail(notification_recipients(), 'New enquiry: ' . $d['name'] . ($d['city'] ? ' (' . $d['city'] . ')' : ''), $text, $d['email'] ?: null);
}
