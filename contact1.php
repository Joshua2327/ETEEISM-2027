<?php

// ===== CHANGE THESE TWO =====
$to   = 'joeljoshua2327@gmail.com';   // where messages should arrive
$from = 'https://joshua2327.github.io/ETEEISM-2027/contact.html';  // an address on your website's own domain
// ============================

header('Content-Type: text/html; charset=UTF-8');

// The AJAX script uses GET; a normal form submit (no JavaScript) uses POST
$isPost = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$input  = $isPost ? $_POST : $_GET;

// Read a field safely (handles missing values and arrays)
function field(array $input, string $key): string
{
    return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
}

// Make user text safe to place inside HTML
function clean(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name    = str_replace(["\r", "\n"], ' ', field($input, 'name')); // blocks header injection
$email   = field($input, 'email');
$comment = field($input, 'comment');

// Server-side validation
$errors = [];
if ($name === '') {
    $errors[] = 'Please enter your name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($comment === '') {
    $errors[] = 'Please enter your message.';
}

if ($errors) {
    echo implode('<br>', $errors);
    echo '<br><a href="contact.html">Back</a>';
    exit;
}

$subject = '=?UTF-8?B?' . base64_encode('Message via Scorilo website') . '?=';

$message = 'Name: ' . clean($name) . '<br><br>' . "\r\n"
         . 'Email: ' . clean($email) . '<br><br>' . "\r\n"
         . 'Message: ' . nl2br(clean($comment)) . '<br>';

$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'Content-Transfer-Encoding: base64',
    'From: Scorilo Website <' . $from . '>',
    'Reply-To: ' . $email,
]);

// base64 keeps long messages within email line-length limits
$result = mail($to, $subject, chunk_split(base64_encode($message)), $headers);

if ($isPost) {
    echo $result
        ? 'Thank you! We have received your message.'
        : 'Sorry, unexpected error. Please try again later.';
} else {
    echo $result ? '1' : '0'; // 1 = success, 0 = failed (read by the AJAX script)
}
