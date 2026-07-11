<?php
/** Newsletter subscribe handler — stores subscriber (email + phone for SMS alerts). */
require_once __DIR__ . '/includes/cms.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($email === '' && $phone === '') {
        $_SESSION['subscribe_msg']  = 'Please enter your email or phone number.';
        $_SESSION['subscribe_type'] = 'error';
    } else {
        $ok = add_subscriber($email, $phone);
        $_SESSION['subscribe_msg']  = $ok ? 'Thank you for subscribing! You will get SMS alerts for new posts.' : 'You are already subscribed.';
        $_SESSION['subscribe_type'] = $ok ? 'ok' : 'error';
    }
}
$back = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/index.php');
header('Location: ' . $back . '#subscribe');
exit;
