<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if (!$email) {
    echo json_encode(["message" => "Invalid email"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(["message" => "If email exists, reset link sent"]);
    exit;
}

// Generate token
$token = bin2hex(random_bytes(32));
$tokenHash = hash("sha256", $token);
$expires = date("Y-m-d H:i:s", time() + 900); // 15 min

$update = $pdo->prepare("
    UPDATE users
    SET reset_token = ?, reset_expires = ?
    WHERE email = ?
");
$update->execute([$tokenHash, $expires, $email]);

$resetLink = "http://localhost/reset_password.php?token=$token";

// Send email
$subject = "Password Reset | AI Event Planner";
$message = "
<h3>Password Reset Request</h3>
<p>Click the link below to reset your password:</p>
<a href='$resetLink'>Reset Password</a>
<p>This link expires in 15 minutes.</p>
";

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: AI Event Planner <no-reply@aieventplanner.com>";

mail($email, $subject, $message, $headers);

echo json_encode(["message" => "Reset link sent"]);
