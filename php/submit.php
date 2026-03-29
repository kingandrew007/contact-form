<?php
/**
 * Refined Submission Controller - Phase 3
 */

session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/validator.php';
require_once __DIR__ . '/crm.php';

// --- 1. SECURITY: Method & Content-Type ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(HTTP_METHOD_NOT_ALLOWED);
    echo json_encode(['status' => 'error', 'message' => 'POST only.', 'error_code' => 'METHOD_ERR']);
    exit;
}

// --- 2. SECURITY: CSRF & Honeypot ---
$clientToken = $_POST['csrf_token'] ?? '';
if (!$clientToken || $clientToken !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['status' => 'error', 'message' => 'Security token invalid.', 'error_code' => 'CSRF_ERR']);
    exit;
}

$hp_field = $_SESSION['honeypot_field'] ?? '';
if ($hp_field && !empty($_POST[$hp_field])) {
    // Silent fail for bots
    Validator::logError("Bot detected: Honeypot filled. IP: " . $_SERVER['REMOTE_ADDR']);
    echo json_encode(['status' => 'success', 'message' => 'Submission received.']); 
    exit;
}

// --- 3. SECURITY: Rate Limiting & Duplicate Check ---
$email = $_POST['email'] ?? '';
$phone_raw = $_POST['phone_raw'] ?? '';

if (!Validator::checkRateLimit($email . $phone_raw)) {
    echo json_encode(['status' => 'error', 'message' => 'Too many requests. Please wait.', 'error_code' => 'RATE_LIMIT_ERR']);
    exit;
}

// --- 4. DATA CONTRACT & VALIDATION ---
$name = Validator::sanitize($_POST['name'] ?? '');
$email = Validator::sanitize($email);
$message = Validator::sanitize($_POST['message'] ?? '');
$dial_code = $_POST['dial_code'] ?? '';
$country_iso = $_POST['country_iso'] ?? '';

if (strlen($name) > MAX_NAME_LENGTH || strlen($message) > MAX_MESSAGE_LENGTH || !Validator::validateEmail($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Validation failed.', 'error_code' => 'VAL_ERR']);
    exit;
}

$phone_e164 = Validator::validatePhone($phone_raw, $dial_code, $country_iso);
if (!$phone_e164) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid phone number.', 'error_code' => 'PHONE_ERR']);
    exit;
}

// --- 5. CRM INTEGRATION & ANALYTICS ---
$lead_id = bin2hex(random_bytes(16)); // UUID-like
$timestamp = gmdate('Y-m-d H:i:s') . 'Z';

$data = [
    'lead_id' => $lead_id,
    'name' => $name,
    'email' => $email,
    'phone_e164' => $phone_e164,
    'message' => $message,
    'source' => CRM_SOURCE_TAG,
    'timestamp' => $timestamp
];

$crmResult = CRM::sendLead($data);

// --- 6. ANALYTICS TRACKING ---
$analyticsContent = Validator::safeFileOperation(ANALYTICS_PATH);
$analytics = json_decode($analyticsContent, true) ?: ['total' => 0, 'success' => 0, 'failed' => 0];
$analytics['total']++;

if ($crmResult['success']) {
    $analytics['success']++;
    Validator::safeFileOperation(ANALYTICS_PATH, json_encode($analytics));
    echo json_encode([
        'status' => 'success',
        'message' => 'Lead submitted.',
        'lead_id' => $lead_id,
        'timestamp' => $timestamp
    ]);
} else {
    $analytics['failed']++;
    Validator::safeFileOperation(ANALYTICS_PATH, json_encode($analytics));
    
    // --- 7. FALLBACK STORAGE ---
    $leadsContent = Validator::safeFileOperation(STORAGE_PATH);
    $leads = json_decode($leadsContent, true) ?: [];
    $leads[] = [
        'id' => $lead_id,
        'status' => 'pending',
        'retry_count' => 0,
        'data' => $data,
        'error' => $crmResult['error'] ?? 'CRM Timeout'
    ];
    Validator::safeFileOperation(STORAGE_PATH, json_encode($leads));

    echo json_encode([
        'status' => 'success',
        'message' => 'Submission received (queued).',
        'lead_id' => $lead_id,
        'timestamp' => $timestamp,
        'info' => 'offline_mode'
    ]);
}
