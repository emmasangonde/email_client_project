<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Path to Composer's autoloader

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recipient = $_POST['recipient'];
    $subject = $_POST['subject'];
    $body = $_POST['body'];

    // 1. Database Connection
    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = ''; // Your local DB password
    $db_name = 'email_client';

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // 2. Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';           // SMTP server (e.g., Gmail)
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com';     // Your SMTP email
        $mail->Password   = 'your-app-password';        // Your SMTP App Password 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('your-email@gmail.com', 'MVP Mailer');
        $mail->addAddress($recipient);

        // Content
        $mail->isHTML(false); // Plain text for MVP
        $mail->Subject = $subject;
        $mail->Body    = $body;

        // Send it!
        $mail->send();

        // 3. Log to Database if successful
        $stmt = $conn->prepare("INSERT INTO sent_emails (recipient_email, subject, body) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $recipient, $subject, $body);
        $stmt->execute();
        $stmt->close();

        echo "<h3>Email sent successfully and logged to database!</h3>";
        echo "<a href='index.php'>Go Back</a>";

    } catch (Exception $e) {
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    $conn->close();
} else {
    header("Location: index.php");
    exit();
}