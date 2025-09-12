<?php
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Ensure uploads directory exists
$uploadsDir = __DIR__ . '/uploads';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
}

// Get form data
$recipient_email = filter_var($_POST['recipient_email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '';
$message = $_POST['message'] ?? '';

if (empty($recipient_email)) {
    die("Card saved, but no recipient email was provided.");
}

// Handle uploaded images
$image_paths = [];
if (!empty($_FILES['images']['tmp_name']) && is_array($_FILES['images']['tmp_name'])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
        if (empty($tmp_name) || !is_uploaded_file($tmp_name)) {
            continue;
        }
        $original = basename($_FILES['images']['name'][$key] ?? 'img');
        $safe = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $original);
        $target_file = time() . "_" . bin2hex(random_bytes(4)) . "_" . $safe;
        $target_path = "uploads/" . $target_file;
        if (move_uploaded_file($tmp_name, $uploadsDir . '/' . $target_file)) {
            $image_paths[] = $target_path;
        }
    }
}
$image_urls = json_encode($image_paths); // matches view_card.php expectation

// Ensure correct DB columns exist
$conn->query("ALTER TABLE `cards` ADD COLUMN IF NOT EXISTS `recipient_email` VARCHAR(255) NULL");
$conn->query("ALTER TABLE `cards` ADD COLUMN IF NOT EXISTS `image_urls` TEXT NULL");

// Insert card
$sql = "INSERT INTO cards (recipient_email, message, image_urls) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("sss", $recipient_email, $message, $image_urls);

if ($stmt->execute()) {
    $card_id = $stmt->insert_id;

    // Send email with PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Gmail credentials
        $smtpUser = 'raniamintah@gmail.com';        // Sender Gmail
        $smtpPass = 'jdkfcqccnyuazzxz';             // 16-char App Password (no spaces)

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Optional: disable cert validation if needed
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        // Sender must match Gmail login
        $mail->setFrom($smtpUser, 'Birthday Cards');
        $mail->addReplyTo($smtpUser, 'No Reply');

        // Fixed recipient for now
        $mail->addAddress('raniamintah2006@gmail.com');

        // Email content
        $mail->isHTML(true);
        $mail->Subject = "🎉 You've received a Birthday Card!";
        $mail->Body    = "Hello!<br><br>Someone has sent you a birthday card. 
                         <br><a href='http://localhost/birthday_card_project/view_card.php?id=$card_id'>
                         🎂 Click here to view your card 🎂</a>";

        $mail->send();
        echo "✅ Card created and email sent successfully!";
    } catch (Exception $e) {
        echo "Card created, but email could not be sent. Error: " . $mail->ErrorInfo;
    }
} else {
    echo "Error saving card: " . $stmt->error;
}
$stmt->close();
?>
