<?php
/**
 * submit_log.php — Handles anonymous symptom log submissions
 */
session_start();

// CSRF validation
if (!isset($_POST['csrf_token'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf_token'])) {
    $_SESSION['error'] = 'Security token mismatch. Please try again.';
    header('Location: index.php');
    exit;
}

// Validate pain level (1-10)
$pain_level = filter_input(INPUT_POST, 'pain_level', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 10]
]);
if (!$pain_level) {
    $_SESSION['error'] = 'Invalid pain level.';
    header('Location: index.php');
    exit;
}

// Sanitise symptoms
$allowed = ['cramps','bloating','fatigue','pain_sex','bowel','back_pain','nausea'];
$symptoms = array_intersect($_POST['symptoms'] ?? [], $allowed);

// Sanitise notes
$notes = mb_substr(strip_tags($_POST['notes'] ?? ''), 0, 500);

// Hash IP for privacy
$ip_hash = hash('sha256', $_SERVER['REMOTE_ADDR'] . 'endo_salt_2024');

// Save to JSON file
$entry = [
    'timestamp'  => date('Y-m-d H:i:s'),
    'pain_level' => $pain_level,
    'symptoms'   => array_values($symptoms),
    'notes'      => $notes,
    'ip_hash'    => $ip_hash,
];
if (!is_dir('data')) mkdir('data', 0750, true);
$log = json_decode(file_get_contents('data/log.json') ?: '[]', true);
$log[] = $entry;
file_put_contents('data/log.json', json_encode($log, JSON_PRETTY_PRINT), LOCK_EX);

$_SESSION['success'] = 'Your symptom log has been saved. Thank you!';
header('Location: index.php');
exit;
