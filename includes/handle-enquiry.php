<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method not allowed. Please submit the form using POST.'
    ]);
    exit;
}

// Honeypot check (bots often fill hidden fields)
$honeypot = trim((string) ($_POST['hp_field'] ?? ''));
if ($honeypot !== '') {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid submission detected.'
    ]);
    exit;
}

$formType = trim((string) ($_POST['form_type'] ?? 'contact'));
$name     = trim((string) ($_POST['name'] ?? ''));
$phoneRaw = trim((string) ($_POST['phone'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$service  = trim((string) ($_POST['service'] ?? ''));
$message  = trim((string) ($_POST['message'] ?? ''));

$errors = [];

// 1. Validate Full Name
if ($name === '' || !preg_match("/^[a-zA-Z\s.'-]{2,80}$/", $name)) {
    $errors['name'] = 'Please enter a valid full name (2–80 letters only).';
}

// 2. Validate Indian Mobile / 10-Digit Phone Number
$digits = preg_replace('/\D+/', '', $phoneRaw) ?? '';
if (strlen($digits) === 12 && strpos($digits, '91') === 0) {
    $digits = substr($digits, 2);
} elseif (strlen($digits) === 11 && strpos($digits, '0') === 0) {
    $digits = substr($digits, 1);
}

if (!preg_match('/^[6-9]\d{9}$/', $digits) || preg_match('/^(\d)\1{9}$/', $digits)) {
    $errors['phone'] = 'Please enter a valid 10-digit mobile number starting with 6–9.';
}

// 3. Validate Email (required for callback form, optional for contact form)
if ($formType === 'callback') {
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
} elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

// 4. Validate Service (required for contact form)
$allowedServices = [
    'X-Ray',
    'Ultrasound',
    'CT Scan',
    'MRI',
    'Pathology',
    'ECG',
    'Digital Imaging',
    'Health Checkups',
];

if ($formType === 'contact') {
    if ($service === '' || !in_array($service, $allowedServices, true)) {
        $errors['service'] = 'Please select a valid diagnostic service.';
    }
}

// 5. Validate Message length
if (strlen($message) > 1000) {
    $errors['message'] = 'Message must be 1000 characters or fewer.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'status' => 'error',
        'message' => 'Please correct the highlighted fields and try again.',
        'errors' => $errors,
    ]);
    exit;
}

// Save validated enquiry locally to storage/enquiries.jsonl
$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0755, true);
}

$record = [
    'timestamp' => date('c'),
    'form_type' => $formType,
    'name'      => $name,
    'phone'     => $digits,
    'email'     => $email,
    'service'   => $service,
    'message'   => $message,
    'ip'        => $_SERVER['REMOTE_ADDR'] ?? '',
];

$saved = false;
$logFile = $storageDir . '/enquiries.jsonl';
if (is_dir($storageDir) && is_writable($storageDir)) {
    $saved = @file_put_contents(
        $logFile,
        json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL,
        FILE_APPEND | LOCK_EX
    ) !== false;
}

if (!$saved) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to save your enquiry on the server right now. Please call +91 98105 33520 directly.'
    ]);
    exit;
}

echo json_encode([
    'status' => 'success',
    'message' => 'Your enquiry has been recorded. For immediate scheduling confirmation, please call +91 98105 33520.'
]);
