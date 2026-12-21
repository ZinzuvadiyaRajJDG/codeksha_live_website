<?php
/**
 * Handles the public contact + "become an instructor" form posts.
 * Route:  POST /submit  ->  inc/form-handler.php   (see root .htaccess)
 */

require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/mailer.php';

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
    || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

function ck_form_respond(bool $ok, string $msg, bool $json, array $extra = []): void
{
    if ($json) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => $ok, 'message' => $msg] + $extra, JSON_UNESCAPED_UNICODE);
        exit;
    }
    $back = $_SERVER['HTTP_REFERER'] ?? (ck_config()['site_url'] . '/');
    $back = strtok($back, '#') . ($ok ? '#sent' : '#error');
    header('Location: ' . $back, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ck_form_respond(false, 'Method not allowed.', $wantsJson);
}

$cfg = ck_config();
$type = in_array($_POST['form_type'] ?? '', ['instructor', 'demo', 'popup', 'enquiry', 'walkin', 'internship'], true) ? $_POST['form_type'] : 'contact';

// ---- anti-spam -----------------------------------------------------------
$ip = ck_client_ip();

// 1) honeypot
if (trim($_POST['website'] ?? '') !== '') {
    ck_form_respond(true, 'Thanks — we\'ll be in touch.', $wantsJson); // silently drop
}

// 2) signed timing token (rendered by inc/form-fields.php)
$ts  = (int) ($_POST['ts'] ?? 0);
$tok = (string) ($_POST['tok'] ?? '');
$expected = hash_hmac('sha256', $type . '|' . $ts, $cfg['app_key']);
$age = time() - $ts;
if (!hash_equals($expected, $tok) || $age < 2 || $age > 7200) {
    ck_form_respond(false, 'Your session expired. Please reload the page and try again.', $wantsJson);
}

// 3) per-IP rate limit — max 5 submissions / 10 min
try {
    $db = ck_db();
    $rl = $db->prepare('SELECT COUNT(*) FROM form_submissions WHERE ip=? AND created_at > (NOW() - INTERVAL 10 MINUTE)');
    $rl->execute([$ip]);
    if ((int) $rl->fetchColumn() >= 5) {
        ck_form_respond(false, 'Too many submissions. Please try again later.', $wantsJson);
    }
} catch (\Throwable $e) {
    $db = null;
}

// ---- validate ----------------------------------------------------------
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$errors = [];
$fieldErrors = [];

if ($type === 'enquiry') {
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100)            $errors[] = 'name';
    if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190)) $errors[] = 'email';
} elseif ($type !== 'popup') {
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100)            $errors[] = 'name';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'email';
}

[$phoneOk, $phone, $phoneErr] = ck_check_phone($_POST['phone'] ?? '');
if (!$phoneOk) { $errors[] = 'phone'; $fieldErrors[] = $phoneErr; }

// Walk-in form: the name must be letters (any language) with spaces, dots, apostrophes or hyphens, so "123" is rejected.
if ($name !== '' && !preg_match('/^[\p{L}\p{M}]+(?:[\s.\'\x{2019}-]+[\p{L}\p{M}]+)*\.?$/u', $name)) {
    $errors[] = 'name';
    $fieldErrors[] = 'Please enter your name using letters only.';
}

// Walk-in form: reject an email whose ending is a common typo (.con, .cmo ...) or is not letters only.
if ($email !== '' && !in_array('email', $errors, true)) {
    $tld = strtolower(substr(strrchr($email, '.') ?: '', 1));
    if (!preg_match('/^[a-z]{2,24}$/', $tld) || in_array($tld, ['con', 'cmo', 'ocm', 'vom', 'xom', 'coom', 'comm', 'cim', 'clm', 'cpm', 'comn', 'cok', 'nett', 'ney', 'ogr', 'orgg'], true)) {
        $errors[] = 'email';
        $fieldErrors[] = 'Please check your email address, the ending looks wrong.';
    }
}

$field2 = null;
$extra  = null;   // JSON blob for the walk-in form's extra answers
if ($type === 'walkin') {
    $pick = static function (string $key, array $allowed): string {
        $v = trim((string) ($_POST[$key] ?? ''));
        return in_array($v, $allowed, true) ? $v : '';
    };
    $field1  = trim($_POST['course'] ?? '');                       // course they came to inquire about
    $interests = array_values(array_filter((array) ($_POST['interest'] ?? []), 'is_string'));
    $interests = array_slice(array_intersect($interests, ['Web Development', 'Digital Marketing', 'Design (UI/UX & Graphic)', 'AI & Automation', 'Not sure yet']), 0, 5);
    $field2  = implode(', ', $interests);                          // their areas of interest
    $message = trim($_POST['message'] ?? '');
    if (mb_strlen($field1) < 2 || mb_strlen($field1) > 190) $errors[] = 'course';
    if (!$interests) $errors[] = 'interest';
    if (mb_strlen($message) > 4000) $errors[] = 'message';
    if (($_POST['consent'] ?? '') !== '1') { $errors[] = 'consent'; $fieldErrors[] = 'Please tick the box so we can contact you.'; }
    $extra = json_encode(array_filter([
        'status'        => $pick('status', ['School student', 'College student', 'Graduate', 'Working professional', 'Business owner', 'Other']),
        'qualification' => mb_substr(trim($_POST['qualification'] ?? ''), 0, 150),
        'goal'          => $pick('goal', ['Get a job', 'Freelancing', 'Start my own business', 'Upgrade my skills', 'Learn as a hobby']),
        'start'         => $pick('start', ['Immediately', 'Within 1 month', '1-3 months', 'Just exploring']),
        'city'          => mb_substr(trim($_POST['city'] ?? ''), 0, 100),
        'source'        => $pick('source', ['Google search', 'Instagram', 'Facebook', 'YouTube', 'Friend / family', 'Passing by the office', 'Other']),
        'consent'       => 'yes',
    ], static fn($v) => $v !== ''), JSON_UNESCAPED_UNICODE);
} elseif ($type === 'internship') {
    // College internship enquiry (/college-internship-enquiry/). Options + fees live in inc/internship.php;
    // the fee is looked up from the chosen mode here and never read from the browser.
    require_once __DIR__ . '/internship.php';
    $modes    = ck_intern_modes();
    $modeKey  = (string) ($_POST['mode'] ?? '');
    $domain   = trim((string) ($_POST['domain'] ?? ''));
    $college  = trim(preg_replace('/\s+/', ' ', (string) ($_POST['college'] ?? '')));
    $semester = trim((string) ($_POST['semester'] ?? ''));
    $branch   = trim(preg_replace('/\s+/', ' ', (string) ($_POST['branch'] ?? '')));
    $startY   = (int) ($_POST['start_year'] ?? 0);
    $endY     = (int) ($_POST['end_year'] ?? 0);
    if (in_array('email', $errors, true) && !preg_grep('/email/i', $fieldErrors)) $fieldErrors[] = 'Please enter a valid email address.';
    if (!isset($modes[$modeKey]))                                   { $errors[] = 'mode';    $fieldErrors[] = 'Please choose Online or Offline internship.'; }
    if (!in_array($domain, ck_intern_domains(), true))              { $errors[] = 'domain';   $fieldErrors[] = 'Please choose your preferred internship domain.'; }
    if (mb_strlen($college) < 2 || mb_strlen($college) > 150)       { $errors[] = 'college';  $fieldErrors[] = 'Please enter your college name.'; }
    if (!in_array($semester, ck_intern_semesters(), true))          { $errors[] = 'semester'; $fieldErrors[] = 'Please choose your current semester.'; }
    if (mb_strlen($branch) < 2 || mb_strlen($branch) > 120)         { $errors[] = 'branch';   $fieldErrors[] = 'Please enter your branch or specialization.'; }
    if (!in_array($startY, ck_intern_start_years(), true))          { $errors[] = 'start_year'; $fieldErrors[] = 'Please choose your college starting year.'; }
    if (!in_array($endY, ck_intern_end_years(), true))              { $errors[] = 'end_year';   $fieldErrors[] = 'Please choose your college ending year.'; }
    elseif ($startY && $endY <= $startY)                            { $errors[] = 'end_year';   $fieldErrors[] = 'The college ending year must be later than the starting year.'; }
    $mode    = $modes[$modeKey] ?? null;
    $field1  = $domain;                                             // preferred internship domain
    $field2  = $mode ? $mode['label'] : null;                       // Online / Offline Internship
    $message = null;
    $extra = json_encode([
        'mode'          => $modeKey,
        'fee_monthly'   => $mode ? $mode['fee'] : null,             // INR per month, from inc/internship.php
        'fee_currency'  => 'INR',
        'college'       => $college,
        'semester'      => $semester,
        'branch'        => $branch,
        'start_year'    => $startY,
        'end_year'      => $endY,
        'certificate'   => 'Internship certificate upon successful completion',
    ], JSON_UNESCAPED_UNICODE);
} elseif ($type === 'instructor') {
    $field1  = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (mb_strlen($field1) < 2 || mb_strlen($field1) > 190) $errors[] = 'subject';
    if (mb_strlen($message) < 5 || mb_strlen($message) > 4000) $errors[] = 'message';
} elseif ($type === 'demo') {
    $field1  = trim($_POST['course'] ?? '');           // course they want a demo of
    $field2  = trim($_POST['preferred'] ?? '');        // preferred timing
    $message = trim($_POST['message'] ?? '');          // optional notes
    if (mb_strlen($field1) < 2 || mb_strlen($field1) > 190) $errors[] = 'course';
    if (mb_strlen($field2) > 190) $field2 = mb_substr($field2, 0, 190);
    if (mb_strlen($message) > 4000) $errors[] = 'message';
} elseif ($type === 'enquiry') {
    $field1  = mb_substr(trim($_POST['course'] ?? ''), 0, 190) ?: 'Course enquiry';   // course the lead asked about
    $message = null;
} elseif ($type === 'popup') {
    $field1  = 'CK-10OFF';                              // which promo the callback is for
    $message = null;
} else {
    $field1  = null;
    $message = trim($_POST['question'] ?? $_POST['message'] ?? '');
    if (mb_strlen($message) < 5 || mb_strlen($message) > 4000) $errors[] = 'message';
}

if ($errors) {
    $msg = $fieldErrors
        ? implode(' ', $fieldErrors)
        : 'Please check the ' . implode(', ', $errors) . ' field(s).';
    ck_form_respond(false, $msg, $wantsJson);
}

// ---- persist ---------------------------------------------------------
$visitorId = $sessionId = null;
$country = null;
try {
    if (!$db) $db = ck_db();

    $vid = $_COOKIE['ck_vid'] ?? '';
    $sid = $_COOKIE['ck_sid'] ?? '';
    if (preg_match('/^[0-9a-f-]{36}$/', $vid)) {
        $q = $db->prepare('SELECT id,country FROM visitors WHERE uid=? LIMIT 1');
        $q->execute([$vid]);
        if ($row = $q->fetch()) { $visitorId = (int) $row['id']; $country = $row['country']; }
    }
    if (preg_match('/^[0-9a-f-]{36}$/', $sid)) {
        $q = $db->prepare('SELECT id FROM sessions WHERE sid=? LIMIT 1');
        $q->execute([$sid]);
        if ($row = $q->fetch()) $sessionId = (int) $row['id'];
    }

    $pagePath = substr(parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?? '', 0, 512);

    $row = [
        $type, mb_substr($name, 0, 190), mb_substr($email, 0, 190), mb_substr($phone, 0, 20),
        $field1 ? mb_substr($field1, 0, 190) : null,
        $field2 ? mb_substr($field2, 0, 190) : null, $message, $extra,
        $visitorId, $sessionId, $pagePath, ck_anonymize_ip($ip), $country,
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 512), 'new',
    ];
    try {
        $db->prepare(
            'INSERT INTO form_submissions
             (form_type,name,email,phone,field1,field2,message,extra_json,visitor_id,session_id,page_path,ip,country,ua,status,created_at)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())'
        )->execute($row);
    } catch (\PDOException $e) {
        if ($e->getCode() !== '42S22') throw $e;   // older database without extra_json: save without it
        unset($row[7]);
        $db->prepare(
            'INSERT INTO form_submissions
             (form_type,name,email,phone,field1,field2,message,visitor_id,session_id,page_path,ip,country,ua,status,created_at)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())'
        )->execute(array_values($row));
    }
    $id = (int) $db->lastInsertId();

    if ($sessionId) {
        $db->prepare('INSERT INTO events (session_id,visitor_id,type,label,detail,path,created_at)
                      VALUES (?,?,?,?,?,?,NOW())')
           ->execute([$sessionId, $visitorId, 'form_submit', $type . ' form', 'submission #' . $id, $pagePath]);
    }
} catch (\Throwable $e) {
    error_log('[ck-form] ' . $e->getMessage());
    ck_form_respond(false, 'Something went wrong saving your message. Please try again.', $wantsJson);
}

// ---- alert email -----------------------------------------------------
try {
    if (ck_setting('alert_enabled') === '1' && ($to = trim((string) ck_setting('alert_email')))) {
        $label = match ($type) {
            'instructor' => 'instructor application',
            'demo'       => 'free demo class booking',
            'popup'      => 'callback request (promo popup)',
            'enquiry'    => 'course enquiry',
            'walkin'     => 'walk-in inquiry (office visit form)',
            'internship' => 'college internship enquiry',
            default      => 'contact enquiry',
        };
        $lines = [
            "New {$label} on the Codeksha website",
            str_repeat('-', 48),
        ];
        if ($name)  $lines[] = "Name:    {$name}";
        if ($email) $lines[] = "Email:   {$email}";
        $lines[] = "Phone:   {$phone}";
        if ($type === 'demo') {
            $lines[] = "Course:  " . ($field1 ?: '-');
            if ($field2) $lines[] = "Prefers: {$field2}";
        } elseif ($type === 'walkin') {
            $lines[] = "Course:  {$field1}";
            if ($field2) $lines[] = "Interest: {$field2}";
            foreach (json_decode((string) $extra, true) ?: [] as $k => $v) {
                if ($k !== 'consent') $lines[] = str_pad(ucfirst($k) . ':', 9) . $v;
            }
        } elseif ($type === 'internship') {
            $ix = json_decode((string) $extra, true) ?: [];
            $lines[] = "Mode:     {$field2} (" . ck_intern_money((int) $ix['fee_monthly']) . " / month)";
            $lines[] = "Domain:   {$field1}";
            $lines[] = "College:  {$ix['college']}";
            $lines[] = "Branch:   {$ix['branch']}";
            $lines[] = "Semester: {$ix['semester']}";
            $lines[] = "Years:    {$ix['start_year']} - {$ix['end_year']}";
        } elseif ($type === 'enquiry') {
            $lines[] = "Course:  {$field1}";
        } elseif ($type === 'popup') {
            $lines[] = "Promo:   {$field1}";
        } elseif ($field1) {
            $lines[] = "Subject: {$field1}";
        }
        $lines[] = "Page:    " . ($pagePath ?: '/');
        $lines[] = "IP:      " . $ip;
        if ($message) {
            $lines[] = "";
            $lines[] = $message;
        }
        $lines[] = "";
        $lines[] = "Open in admin: " . $cfg['site_url'] . "/admin/submissions.php?id={$id}";
        ck_send_mail($to, "[Codeksha] New {$label} from {$name}", implode("\n", $lines));
    }
} catch (\Throwable $e) {
    error_log('[ck-form-mail] ' . $e->getMessage());
}

ck_form_respond(true, match ($type) {
    'demo'       => 'Thanks — your free demo request is in. We\'ll call or email to confirm your slot shortly.',
    'instructor' => 'Thanks — we\'ve received your application and our team will get back to you soon.',
    'internship' => 'Thank you! Your internship enquiry is in. Our team will call you within one working day.',
    'walkin'     => 'Thank you! Your details are saved. Please take a seat - our counsellor will be with you shortly.',
    'enquiry'    => 'Thanks! Our counsellor will call you shortly with the syllabus, fees and free demo details.',
    'popup'      => 'Thanks! Save code CK-10OFF — our team will call you back shortly.',
    default      => 'Thanks — we\'ve received your message and will get back to you shortly.',
}, $wantsJson, $type === 'internship' ? [
    // the internship page shows the fee only after submitting; it comes from here (inc/internship.php), not the browser
    'summary' => ['mode' => $field2, 'domain' => $field1, 'fee' => ck_intern_money((int) $mode['fee']), 'per' => 'month'],
] : []);
