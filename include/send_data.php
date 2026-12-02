<?php
session_start();

// ====== DEBUG SWITCH ======
// Testing ke waqt true, sab theek hone ke baad false kar dein.
define('DEBUG_MODE', true);

ini_set('display_errors', DEBUG_MODE ? 1 : 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/phpmailer/phpmailer/src/Exception.php';
require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require '../vendor/phpmailer/phpmailer/src/SMTP.php';

// config.php mein ye define hona chahiye:
// ADMIN_EMAIL, ADMIN_EMAIL_SENDER, ADMIN_APP_PASSWORD, WEBSITE_NAME,
// GOOGLE_RECAPTCHA_SECRET_KEY, CRM_API_TOKEN  (+ $conn mysqli connection)
include 'config.php';

/* =====================================================================
 * Helpers
 * ===================================================================== */

// POST value (array ho to comma separated string)
function post($key, $default = '')
{
    if (!isset($_POST[$key])) {
        return $default;
    }
    $v = $_POST[$key];
    if (is_array($v)) {
        return implode(', ', array_map('trim', array_map('strval', $v)));
    }
    return trim($v);
}

function esc($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// ['Label' => 'value'] se HTML body
function build_message(array $rows)
{
    $html = '';
    foreach ($rows as $label => $value) {
        $html .= '<strong>' . esc($label) . ':</strong> ' . nl2br(esc($value)) . '<br>' . "\n";
    }
    return $html;
}

function respond($data)
{
    // Debug mode mein mail ka error bhi response mein aa jata hai
    if (DEBUG_MODE && isset($GLOBALS['mail_error'])) {
        $data['mail_error'] = $GLOBALS['mail_error'];
    }
    echo json_encode($data);
    exit;
}

// Gmail SMTP mailer (From hamesha authenticated Gmail account hota hai)
function make_mailer()
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->SMTPDebug  = 0;
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = ADMIN_EMAIL_SENDER;
    $mail->Password   = ADMIN_APP_PASSWORD; // Gmail App Password (16 chars, bina spaces)

    // Option 1 (default): SSL 465
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    // Option 2: agar 465 block ho to upar ki 2 lines hata kar ye use karein
    // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    // $mail->Port       = 587;

    $mail->CharSet    = 'UTF-8';
    $mail->Timeout    = 20;
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];
    $mail->setFrom(ADMIN_EMAIL_SENDER, WEBSITE_NAME);
    return $mail;
}

// Mail bhejo, true/false return karo. Error $GLOBALS['mail_error'] mein
function send_mail(array $to, $subject, $body, $replyEmail = null, $replyName = '', $signature = null, $attachments = true)
{
    try {
        $mail = make_mailer();

        foreach ($to as $addr) {
            if (filter_var($addr, FILTER_VALIDATE_EMAIL)) {
                $mail->addAddress($addr, WEBSITE_NAME);
            }
        }
        if ($replyEmail && filter_var($replyEmail, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($replyEmail, $replyName);
        }

        if ($signature) {
            $mail->addStringAttachment($signature, 'esignature.png', 'base64', 'image/png');
        }

        if ($attachments && isset($_FILES['attachment']['name']) && is_array($_FILES['attachment']['name'])) {
            foreach ($_FILES['attachment']['name'] as $k => $name) {
                if (
                    $_FILES['attachment']['error'][$k] === UPLOAD_ERR_OK &&
                    is_uploaded_file($_FILES['attachment']['tmp_name'][$k])
                ) {
                    $mail->addAttachment($_FILES['attachment']['tmp_name'][$k], $name);
                }
            }
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>'], "\n", $body));
        $mail->send();
        return true;
    } catch (Exception $e) {
        $GLOBALS['mail_error'] = isset($mail) && $mail->ErrorInfo ? $mail->ErrorInfo : $e->getMessage();
        error_log('Mail error: ' . $GLOBALS['mail_error']);
        return false;
    }
}

// Base64 signature (data:image/png;base64,...) -> binary
function get_signature()
{
    $raw = isset($_POST['sign']) ? $_POST['sign'] : '';
    $parts = explode(',', $raw, 2);
    if (count($parts) === 2) {
        $bin = base64_decode($parts[1], true);
        if ($bin !== false && $bin !== '') {
            return $bin;
        }
    }
    return null;
}

// Brief forms ka common handler
function handle_brief($subject, array $fields)
{
    $rows = [];
    foreach ($fields as $label => $key) {
        $rows[$label] = post($key);
    }

    $ok = send_mail(
        ['info@paceonstudio.com', ADMIN_EMAIL, ADMIN_EMAIL_SENDER],
        $subject,
        build_message($rows),
        post('email'),
        post('contact'),
        get_signature(),
        true
    );

    respond(['response' => $ok, 'response_table' => $ok]);
}

function insert_into_table($f_name, $l_name, $email, $number, $url, $domain, $subject, $conn, $services, $message)
{
    $sql  = "INSERT INTO leads (f_name, l_name, email, phone, url, domain, subject, services, message)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log('DB prepare error: ' . $conn->error);
        return 0;
    }
    $stmt->bind_param('sssssssss', $f_name, $l_name, $email, $number, $url, $domain, $subject, $services, $message);

    if ($stmt->execute()) {
        $last_id = $conn->insert_id;
        $_SESSION['customer_email'] = $email;
        $_SESSION['customer_phone'] = $number;
        $_SESSION['customer_url']   = $url;
        $_SESSION['customer_id']    = $last_id;
        $stmt->close();
        return $last_id;
    }
    error_log('DB insert error: ' . $stmt->error);
    $stmt->close();
    return 0;
}

function push_to_crm($f_name, $l_name, $email, $number, $url, $domain, $services, $message, $optional)
{
    // Token na ho to form fail na ho, bas CRM skip ho jaye
    if (!defined('CRM_API_TOKEN') || CRM_API_TOKEN === '') {
        error_log('CRM_API_TOKEN is not defined');
        return;
    }

    if ($email == null || $email === '') {
        $email = 'noemail' . uniqid() . '@' . uniqid() . '.com';
    }

    $ch = curl_init('https://syncwavecrm.com/api/leads');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_POSTFIELDS     => [
            'name'     => $f_name,
            'l_name'   => $l_name,
            'email'    => $email,
            'contact'  => $number,
            'url'      => $url,
            'domain'   => $domain,
            'services' => $services,
            'message'  => $message,
            'optional' => $optional,
        ],
        CURLOPT_HTTPHEADER     => [
            'Accept: application/json',
            'Authorization: ' . CRM_API_TOKEN,
            'custom-auth: ' . CRM_API_TOKEN,
        ],
    ]);
    $output = curl_exec($ch);
    if ($output === false) {
        error_log('CRM error: ' . curl_error($ch));
    }
    curl_close($ch);

    $data = json_decode((string)$output, true);
    if (is_array($data) && isset($data['message'])) {
        $_SESSION['crm_cus_id'] = $data['message'];
    }
}

function send_mail_to_admin($f_name, $l_name, $email, $number, $url, $domain, $subject, $services, $param_message, $admin_email, $optional)
{
    $optionalJson = json_encode($optional);

    $body = build_message([
        'First Name' => $f_name,
        'Last Name'  => $l_name,
        'Email'      => $email,
        'Number'     => $number,
        'Url'        => $url,
        'Domain'     => $domain,
        'Service'    => $services,
        'Message'    => $param_message,
        'Optional'   => $optionalJson,
    ]);

    $mailOk = send_mail(
        [ADMIN_EMAIL],
        $subject ?: 'New Lead',
        $body,
        $email,
        trim($f_name . ' ' . $l_name),
        null,
        false
    );

    // Mail fail ho tab bhi lead CRM mein chali jaye
    push_to_crm($f_name, $l_name, $email, $number, $url, $domain, $services, $param_message, $optionalJson);

    return $mailOk;
}

function get_selected_services()
{
    $selected = [];
    if (!empty($_POST['app_service']) && is_array($_POST['app_service'])) {
        $selected = $_POST['app_service'];
        if (in_array('Other', $selected) && !empty($_POST['other_text'])) {
            $selected[] = 'Other: ' . trim($_POST['other_text']);
        }
    }
    return implode(', ', $selected);
}

/* =====================================================================
 * Router
 * ===================================================================== */

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {

    case 'order_form':
        $f_name  = post('f_name');
        $l_name  = post('l_name');
        $email   = post('email');
        $number  = post('number');
        $url     = post('url');
        $domain  = post('domain');
        $subject = post('subject');

        $return_table = insert_into_table($f_name, $l_name, $email, $number, $url, $domain, $subject, $conn, null, null);
        $return_param = send_mail_to_admin($f_name, $l_name, $email, $number, $url, $domain, $subject, null, null, ADMIN_EMAIL, null);
        respond(['response' => $return_param, 'response_table' => $return_table]);
        break;

    case 'form_submission':
        $return_param = send_mail_to_admin(
            post('name'), null, post('email'), post('phone'),
            post('url'), post('domain'), post('subject'),
            null, post('message'), ADMIN_EMAIL,
            isset($_POST['optional']) ? $_POST['optional'] : null
        );
        respond(['response' => $return_param]);
        break;

    case 'landing_page':
        $token = isset($_POST['recaptcha_token']) ? $_POST['recaptcha_token'] : '';

        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_POSTFIELDS     => http_build_query([
                'secret'   => GOOGLE_RECAPTCHA_SECRET_KEY,
                'response' => $token,
                'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
            ]),
        ]);
        $rawCaptcha = curl_exec($ch);
        $curlErr    = curl_error($ch);
        curl_close($ch);
        $captcha = json_decode((string)$rawCaptcha, true);

        $score  = isset($captcha['score']) ? $captcha['score'] : 0;
        $passed = !empty($captcha['success']) && !empty($captcha['action']) && $score >= 0.5;

        if ($passed) {
            $return_param = send_mail_to_admin(
                post('name'), null, post('email'), post('phone'),
                post('url'), post('domain'), post('subject'),
                null, post('message'), ADMIN_EMAIL,
                isset($_POST['optional']) ? $_POST['optional'] : null
            );

            respond([
                'response' => $return_param ? true : 'Mail could not be sent.',
                'status'   => (bool)$return_param,
            ]);
        }

        $out = ['response' => 'Invalid request.', 'status' => false];
        if (DEBUG_MODE) {
            $out['debug'] = [
                'curl_error'  => $curlErr,
                'success'     => isset($captcha['success']) ? $captcha['success'] : null,
                'score'       => isset($captcha['score']) ? $captcha['score'] : null,
                'action'      => isset($captcha['action']) ? $captcha['action'] : null,
                'hostname'    => isset($captcha['hostname']) ? $captcha['hostname'] : null,
                'error_codes' => isset($captcha['error-codes']) ? $captcha['error-codes'] : null,
            ];
        }
        respond($out);
        break;

    case 'newsletter':
        $email   = post('email', null);
        $url     = post('url');
        $domain  = post('domain');
        $subject = post('subject');

        $return_table = insert_into_table(null, null, $email, null, $url, $domain, $subject, $conn, null, null);
        $return_param = send_mail_to_admin(null, null, $email, null, $url, $domain, $subject, null, null, ADMIN_EMAIL, null);
        respond(['response' => $return_param, 'response_table' => $return_table]);
        break;

    case 'web_brief':
        handle_brief('Web Brief Form', [
            'Company'                          => 'company',
            'Contact'                          => 'contact',
            'Address'                          => 'address',
            'Email'                            => 'email',
            'City'                             => 'city',
            'Phone Numbers'                    => 'phone_numbers',
            'Website Address'                  => 'website_address',
            'Decision Makers'                  => 'decision_makers',
            'About Company'                    => 'about_company',
            'Purpose'                          => 'purpose',
            'Deadline'                         => 'deadline',
            'Potential Clients'                => 'potential_clients',
            'Competitor'                       => 'competitor',
            'User Perform'                     => 'user_perform',
            'Page'                             => 'page',
            'Content Notes'                    => 'content_notes',
            'Written Content'                  => 'written_content',
            'Copywriting Photography Services' => 'copywriting_photography_services',
            'Re Design'                        => 're_design',
            'Working Current Site'             => 'working_current_site',
            'Working Current Explain'          => 'working_current_explain',
            'Additional Features'              => 'additional_features',
            'Feel About Company'               => 'feel_about_company',
            'Incorporated'                     => 'incorporated',
            'Need Designed'                    => 'need_designed',
            'Specific Look'                    => 'specific_look',
            'Competition'                      => 'competition',
            'Websites Link'                    => 'websites_link',
            'People Find Business'             => 'people_find_business',
            'Market Site'                      => 'market_site',
            'Accounts Setup'                   => 'accounts_setup',
            'Links Accounts Setup'             => 'links_accounts_setup',
            'Service Account'                  => 'service_account',
            'Use Advertising'                  => 'use_advertising',
            'Printed Materials'                => 'printed_materials',
            'Domain Name'                      => 'domain_name',
            'Hosting Account'                  => 'hosting_account',
            'Login IP'                         => 'login_ip',
            'Domain Like Name'                 => 'domain_like_name',
            'Updating Yourself'                => 'updating_yourself',
            'Blog Written'                     => 'blog_written',
            'Regular Basis'                    => 'regular_basis',
            'Additional Information'           => 'additional_information',
        ]);
        break;

    case 'content_writing':
        handle_brief('Content Writing Form', [
            'Company'             => 'company',
            'Contact'             => 'contact',
            'Address'             => 'address',
            'Email'               => 'email',
            'City'                => 'city',
            'Phone Numbers'       => 'phone_numbers',
            'Future Plans'        => 'origin_company',
            'Industry'            => 'business_caters',
            'Reason'              => 'reason',
            'Product List'        => 'product_list',
            'Short Description'   => 'short_description',
            'Keywords'            => 'keywords',
            'Top Competitors'     => 'top_competitors',
            'Content'             => 'headers',
            'Strength'            => 'strengths',
            'Product/Services'    => 'customers',
            'Company Goal'        => 'company_competitors',
            'Mission'             => 'mission',
            'Taglines or Slogans' => 'slogan',
        ]);
        break;

    case 'video_animation':
        handle_brief('Video Animation Form', [
            'Company'                => 'company',
            'Contact'                => 'contact',
            'Address'                => 'address',
            'Email'                  => 'email',
            'City'                   => 'city',
            'Phone Numbers'          => 'phone_numbers',
            'Website'                => 'website',
            'Decision Maker'         => 'decision_maker',
            'Business'               => 'business_name',
            'Industry'               => 'industry',
            'Target'                 => 'target',
            'Website Address'        => 'website_address',
            'Style/Theme'            => 'style',
            'Storyboard'             => 'storyboard',
            'Script'                 => 'script',
            'Voice-Over'             => 'voiceover',
            'Accent'                 => 'accent',
            'Video Type'             => 'video_type',
            'Message'                => 'main_message',
            'Reasons'                => 'reasons',
            'Call To Action'         => 'action',
            'Tone'                   => 'tone',
            'Video Placement URL'    => 'video_url',
            'Size of the Clip/Video' => 'size',
            'Thoughts or Ideas'      => 'thoughts',
            'Similar Video'          => 'similar_video',
            'Additional Comments'    => 'additional_comments',
        ]);
        break;

    case 'app_brief':
        $_POST['app_service_joined'] = get_selected_services();
        handle_brief('Mobile Application Form', [
            'Company'                  => 'company',
            'Contact'                  => 'contact',
            'Address'                  => 'address',
            'Email'                    => 'email',
            'City'                     => 'city',
            'Phone Numbers'            => 'phone_numbers',
            'Website'                  => 'website',
            'Purpose'                  => 'purpose',
            'Goal'                     => 'goal',
            'Audience'                 => 'audience',
            'For Internal/External'    => 'what_use',
            'Features/Functionalities' => 'features',
            'Language'                 => 'language',
            'Membership'               => 'membership',
            'Ads'                      => 'ads',
            'For Which Device'         => 'device',
            'For Android or iOS'       => 'app_type',
            'Feelings'                 => 'feelings',
            'Logo'                     => 'logo',
            'Color'                    => 'color',
            'Inspire Apps'             => 'inspiring',
            'Timeframe'                => 'timeframe',
            'Visitors'                 => 'visitors',
            'App Services'             => 'app_service_joined',
        ]);
        break;

    case 'logo_brief':
        handle_brief('Logo Brief Form', [
            'Company'                => 'company',
            'Contact'                => 'contact',
            'Address'                => 'address',
            'Email'                  => 'email',
            'City'                   => 'city',
            'Phone Number'           => 'phone_numbers',
            'Logo Name'              => 'logo_name',
            'Slogan/Tagline'         => 'slogan',
            'Business'               => 'business',
            'Logo Color'             => 'logo_color',
            'Logo Categories'        => 'logo_categories',
            'Icon Based Logo'        => 'icon_based',
            'Color Requirements'     => 'color_req',
            'Font Style'             => 'font_style',
            'Additional Information' => 'info',
        ]);
        break;

    default:
        respond(['response' => false, 'message' => 'Invalid action.']);
}