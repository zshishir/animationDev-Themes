<?php

if ( ! defined('ABSPATH') ) {
    exit;
}

// SMTP settings (override in wp-config.php or before this file loads)
if ( ! defined('ANIMATIONDEV_SMTP_HOST') ) {
    define('ANIMATIONDEV_SMTP_HOST', getenv('SMTP_HOST') ?: 'in-v3.mailjet.com');
}
if ( ! defined('ANIMATIONDEV_SMTP_PORT') ) {
    $smtpPort = getenv('SMTP_PORT');
    define('ANIMATIONDEV_SMTP_PORT', $smtpPort !== false && $smtpPort !== '' ? (int) $smtpPort : 587);
}
if ( ! defined('ANIMATIONDEV_SMTP_USER') ) {
    define('ANIMATIONDEV_SMTP_USER', getenv('SMTP_USERNAME') ?: '45ba014822e4f2e8287588fabd614225');
}
if ( ! defined('ANIMATIONDEV_SMTP_PASS') ) {
    define('ANIMATIONDEV_SMTP_PASS', getenv('SMTP_PASSWORD') ?: 'b1d0d070d6f588c5ae9dc8ed899a2df9');
}
// 'tls' (STARTTLS), 'ssl' (SMTPS), or 'none'
if ( ! defined('ANIMATIONDEV_SMTP_ENC') ) {
    $smtpSecure = getenv('SMTP_SECURE');
    define('ANIMATIONDEV_SMTP_ENC', $smtpSecure !== false && $smtpSecure !== '' ? $smtpSecure : 'tls');
}
if ( ! defined('ANIMATIONDEV_SMTP_FROM_EMAIL') ) {
    define('ANIMATIONDEV_SMTP_FROM_EMAIL', getenv('FROM_EMAIL') ?: 'ataul@buft.edu.bd');
}
if ( ! defined('ANIMATIONDEV_SMTP_FROM_NAME') ) {
    define('ANIMATIONDEV_SMTP_FROM_NAME', getenv('FROM_NAME') ?: 'Animation Dev RFQ');
}
if ( ! defined('ANIMATIONDEV_SMTP_TIMEOUT') ) {
    define('ANIMATIONDEV_SMTP_TIMEOUT', 15);
}

function animationdev_quote_get_redirect_url() {
    $page = get_page_by_path('get-a-quote');
    if ( $page && 'publish' === get_post_status($page) ) {
        return get_permalink($page);
    }
    $page = get_page_by_path('get-a-quote', OBJECT, 'page');
    if ( $page ) {
        return get_permalink($page);
    }
    $fallback = home_url('/?page_id=58');
    return $fallback;
}

function animationdev_smtp_read_response($fp) {
    $data = '';
    while ( $str = fgets($fp, 515) ) {
        $data .= $str;
        if ( isset($str[3]) && $str[3] === ' ' ) {
            break;
        }
    }
    return $data;
}

function animationdev_smtp_expect($fp, array $codes) {
    $resp = animationdev_smtp_read_response($fp);
    $code = (int) substr($resp, 0, 3);
    if ( ! in_array($code, $codes, true) ) {
        throw new Exception('SMTP error: ' . trim($resp));
    }
    return $resp;
}

function animationdev_smtp_send_cmd($fp, $cmd, array $expectCodes) {
    fwrite($fp, $cmd . "\r\n");
    return animationdev_smtp_expect($fp, $expectCodes);
}

function animationdev_smtp_send_mail($to, $subject, $body, $htmlBody, $headers = array(), $attachments = array()) {
    $host = ANIMATIONDEV_SMTP_HOST;
    $port = (int) ANIMATIONDEV_SMTP_PORT;
    $user = ANIMATIONDEV_SMTP_USER;
    $pass = ANIMATIONDEV_SMTP_PASS;
    $enc  = strtolower(trim((string) ANIMATIONDEV_SMTP_ENC));
    $timeout = (int) ANIMATIONDEV_SMTP_TIMEOUT;

    $fromEmail = ANIMATIONDEV_SMTP_FROM_EMAIL;
    $fromName  = ANIMATIONDEV_SMTP_FROM_NAME;

    $remote = $host;
    if ( $enc === 'ssl' ) {
        $remote = 'ssl://' . $host;
    }

    $fp = @stream_socket_client($remote . ':' . $port, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT);
    if ( ! $fp ) {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev SMTP connect failed: ' . $errstr . ' (' . $errno . ')');
        }
        return false;
    }

    stream_set_timeout($fp, $timeout);

    try {
        animationdev_smtp_expect($fp, array(220));

        $ehloHost = isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] ? $_SERVER['SERVER_NAME'] : 'localhost';
        animationdev_smtp_send_cmd($fp, 'EHLO ' . $ehloHost, array(250));

        if ( $enc === 'tls' ) {
            animationdev_smtp_send_cmd($fp, 'STARTTLS', array(220));
            if ( ! stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) ) {
                throw new Exception('SMTP STARTTLS encryption failed.');
            }
            animationdev_smtp_send_cmd($fp, 'EHLO ' . $ehloHost, array(250));
        }

        if ( $user !== '' ) {
            animationdev_smtp_send_cmd($fp, 'AUTH LOGIN', array(334));
            animationdev_smtp_send_cmd($fp, base64_encode($user), array(334));
            animationdev_smtp_send_cmd($fp, base64_encode($pass), array(235));
        }

        animationdev_smtp_send_cmd($fp, 'MAIL FROM:<' . $fromEmail . '>', array(250));

        $recipients = array();
        if ( is_array($to) ) {
            $recipients = $to;
        } else {
            $recipients = preg_split('/[,;]+/', (string) $to);
        }
        foreach ( $recipients as $rcpt ) {
            $rcpt = trim($rcpt);
            if ( $rcpt === '' ) continue;
            animationdev_smtp_send_cmd($fp, 'RCPT TO:<' . $rcpt . '>', array(250, 251));
        }

        animationdev_smtp_send_cmd($fp, 'DATA', array(354));

        $headerLines = array();
        $headerLines[] = 'Date: ' . date('r');
        $headerLines[] = 'To: ' . (is_array($to) ? implode(', ', $to) : $to);
        $headerLines[] = 'From: ' . '=?UTF-8?B?' . base64_encode($fromName) . '?= <' . $fromEmail . '>';
        $headerLines[] = 'Subject: ' . '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headerLines[] = 'MIME-Version: 1.0';

        $replyTo = '';
        $extraHeaders = array();
        if ( ! empty($headers) && is_array($headers) ) {
            foreach ( $headers as $h ) {
                if ( stripos($h, 'Reply-To:') === 0 ) {
                    $replyTo = trim(substr($h, strlen('Reply-To:')));
                } else {
                    $extraHeaders[] = $h;
                }
            }
        }
        if ( $replyTo !== '' ) {
            $headerLines[] = 'Reply-To: ' . $replyTo;
        }

        $boundaryMixed = '----=_Mixed_' . md5(uniqid((string) mt_rand(), true));
        $boundaryAlt  = '----=_Alt_' . md5(uniqid((string) mt_rand(), true));
        $hasAttachments = ! empty($attachments);

        if ( $hasAttachments ) {
            $headerLines[] = 'Content-Type: multipart/mixed; boundary="' . $boundaryMixed . '"';
        } else {
            $headerLines[] = 'Content-Type: multipart/alternative; boundary="' . $boundaryAlt . '"';
        }

        foreach ( $extraHeaders as $eh ) {
            $headerLines[] = $eh;
        }

        $message = implode("\r\n", $headerLines) . "\r\n\r\n";

        if ( $hasAttachments ) {
            $message .= "--" . $boundaryMixed . "\r\n";
            $message .= "Content-Type: multipart/alternative; boundary=\"" . $boundaryAlt . "\"\r\n\r\n";
        }

        $altBody = "--" . $boundaryAlt . "\r\n";
        $altBody .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $altBody .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $altBody .= $body . "\r\n\r\n";
        $altBody .= "--" . $boundaryAlt . "\r\n";
        $altBody .= "Content-Type: text/html; charset=UTF-8\r\n";
        $altBody .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $altBody .= $htmlBody . "\r\n\r\n";
        $altBody .= "--" . $boundaryAlt . "--\r\n";

        if ( $hasAttachments ) {
            $message .= $altBody;
            foreach ( $attachments as $filePath ) {
                if ( ! $filePath || ! file_exists($filePath) || ! is_readable($filePath) ) {
                    continue;
                }
                $fileName = basename($filePath);
                $fileContent = file_get_contents($filePath);
                if ( $fileContent === false ) continue;
                $mime = 'application/octet-stream';
                if ( function_exists('wp_check_filetype') ) {
                    $ft = wp_check_filetype($fileName);
                    if ( ! empty($ft['type'] ) ) $mime = $ft['type'];
                }
                $message .= "--" . $boundaryMixed . "\r\n";
                $message .= "Content-Type: " . $mime . "; name=\"" . $fileName . "\"\r\n";
                $message .= "Content-Transfer-Encoding: base64\r\n";
                $message .= "Content-Disposition: attachment; filename=\"" . $fileName . "\"\r\n\r\n";
                $message .= chunk_split(base64_encode($fileContent)) . "\r\n";
            }
            $message .= "--" . $boundaryMixed . "--\r\n";
        } else {
            $message .= $altBody;
        }

        $message = str_replace("\n.", "\n..", $message);
        if ( substr($message, 0, 1) === '.' ) {
            $message = '.' . $message;
        }

        fwrite($fp, $message . "\r\n.\r\n");
        animationdev_smtp_expect($fp, array(250));

        animationdev_smtp_send_cmd($fp, 'QUIT', array(221));
        fclose($fp);
        return true;
    } catch (Exception $e) {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev SMTP send error: ' . $e->getMessage());
        }
        @fclose($fp);
        return false;
    }
}

function animationdev_handle_quote_request() {
    if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
        error_log('AnimationDev quote: handler reached. method=' . (isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'n/a') . ' action=' . (isset($_POST['action']) ? $_POST['action'] : 'n/a'));
    }
    if ( empty($_POST['recaptcha_response']) ) {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev quote: missing recaptcha_response');
        }
        return;
    }

    $redirect_url = add_query_arg('quote_status', 'error', animationdev_quote_get_redirect_url());

    $token = sanitize_text_field(wp_unslash($_POST['recaptcha_response']));
    $secret_key = '6LetdmgtAAAAAOePymCPqES4N3q91I-MO_sscuJE';

    $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
        'body' => array(
            'secret' => $secret_key,
            'response' => $token,
        ),
        'timeout' => 15,
    ));

    if ( is_wp_error($response) ) {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev quote: reCAPTCHA verify WP_Error: ' . $response->get_error_message());
        }
        wp_safe_redirect($redirect_url);
        exit;
    }

    $result = json_decode(wp_remote_retrieve_body($response), true);
    if ( empty($result['success']) ) {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev quote: reCAPTCHA failed: ' . wp_json_encode($result));
        }
        wp_safe_redirect(add_query_arg('quote_status', 'captcha', animationdev_quote_get_redirect_url()));
        exit;
    }

    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $company = isset($_POST['company']) ? sanitize_text_field(wp_unslash($_POST['company'])) : '';
    $website = isset($_POST['website']) ? esc_url_raw(wp_unslash($_POST['website'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $service = isset($_POST['service']) ? sanitize_text_field(wp_unslash($_POST['service'])) : '';
    $budget = isset($_POST['budget']) ? sanitize_text_field(wp_unslash($_POST['budget'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if ( empty($name) || ! is_email($email) ) {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev quote: invalid name/email. name=' . $name . ' email=' . $email);
        }
        wp_safe_redirect($redirect_url);
        exit;
    }

    $to = 'zkshishir@gmail.com';
    $subject = 'New Quote Request - ' . $name;

    $textBody  = "New quote request from Get A Quote page\n\n";
    $textBody .= 'Name: ' . $name . "\n";
    $textBody .= 'Email: ' . $email . "\n";
    $textBody .= 'Company: ' . ($company ? $company : '-') . "\n";
    $textBody .= 'Website: ' . ($website ? $website : '-') . "\n";
    $textBody .= 'Phone / WhatsApp: ' . ($phone ? $phone : '-') . "\n";
    $textBody .= 'Service: ' . ($service ? $service : '-') . "\n";
    $textBody .= 'Budget: ' . ($budget ? $budget : '-') . "\n\n";
    $textBody .= "Project details:\n" . ($message ? $message : '-') . "\n";

    $safe = function($v){ return esc_html((string)$v); };
    $htmlBody = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>'
      . '<body style="margin:0;padding:0;background-color:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">'
      . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f8;padding:24px 12px;">'
      . '<tr><td align="center">'
      . '<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06);">'
      . '<tr><td style="background:#111827;padding:20px 24px;">'
      . '<div style="font-size:20px;line-height:1.3;font-weight:700;color:#ffffff;">New Quote Request</div>'
      . '<div style="font-size:13px;line-height:1.5;color:#d1d5db;margin-top:6px;">Submitted from Get A Quote page</div>'
      . '</td></tr>'
      . '<tr><td style="padding:24px;">'
      . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">'
      . '<tr><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Name</td><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:15px;color:#111827;text-align:right;">' . $safe($name) . '</td></tr>'
      . '<tr><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Email</td><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:15px;color:#111827;text-align:right;"><a href="mailto:' . $safe($email) . '" style="color:#2563eb;text-decoration:none;">' . $safe($email) . '</a></td></tr>'
      . '<tr><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Company</td><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:15px;color:#111827;text-align:right;">' . $safe($company ?: '-') . '</td></tr>'
      . '<tr><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Website</td><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:15px;color:#111827;text-align:right;">' . ($website ? '<a href="' . $safe($website) . '" style="color:#2563eb;text-decoration:none;">' . $safe($website) . '</a>' : '-') . '</td></tr>'
      . '<tr><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Phone / WhatsApp</td><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:15px;color:#111827;text-align:right;">' . $safe($phone ?: '-') . '</td></tr>'
      . '<tr><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Service</td><td style="padding:10px 0;border-bottom:1px solid #e5e7eb;font-size:15px;color:#111827;text-align:right;">' . $safe($service ?: '-') . '</td></tr>'
      . '<tr><td style="padding:10px 0;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;">Budget</td><td style="padding:10px 0;font-size:15px;color:#111827;text-align:right;">' . $safe($budget ?: '-') . '</td></tr>'
      . '</table>'
      . '<div style="margin-top:20px;padding:16px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;">'
      . '<div style="font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px;">Project details</div>'
      . '<div style="font-size:15px;line-height:1.7;color:#111827;white-space:pre-wrap;">' . $safe($message ?: '-') . '</div>'
      . '</div>'
      . '</td></tr>'
      . '<tr><td style="padding:16px 24px;background:#f9fafb;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;">This email was sent from the Animation Dev website quote form.</td></tr>'
      . '</table>'
      . '</td></tr>'
      . '</table>'
      . '</body></html>';

    $headers = array();
    if ( is_email($email) ) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    $attachments = array();
    if ( ! empty($_FILES['attachment']['name']) && ! empty($_FILES['attachment']['tmp_name']) && is_uploaded_file($_FILES['attachment']['tmp_name']) ) {
        $upload = wp_handle_upload($_FILES['attachment'], array('test_form' => false));
        if ( ! empty($upload['file']) && empty($upload['error']) ) {
            $attachments[] = $upload['file'];
        } elseif ( ! empty($upload['error']) && defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev quote: upload error: ' . $upload['error']);
        }
    }

    $sent = animationdev_smtp_send_mail($to, $subject, $textBody, $htmlBody, $headers, $attachments);

    if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
        error_log('AnimationDev quote: smtp sent=' . ($sent ? 'true' : 'false') . ' to=' . $to);
    }

    foreach ( $attachments as $att ) {
        if ( $att && file_exists($att) ) {
            wp_delete_file($att);
        }
    }

    if ( $sent ) {
        wp_safe_redirect(add_query_arg('quote_status', 'sent', animationdev_quote_get_redirect_url()));
    } else {
        if ( defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ) {
            error_log('AnimationDev quote: SMTP send returned false for to=' . $to);
        }
        wp_safe_redirect(add_query_arg('quote_status', 'error', animationdev_quote_get_redirect_url()));
    }
    exit;
}
add_action('admin_post_animationdev_quote_request', 'animationdev_handle_quote_request');
add_action('admin_post_nopriv_animationdev_quote_request', 'animationdev_handle_quote_request');
