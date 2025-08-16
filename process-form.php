<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // PHPMailer autoload

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $comments = htmlspecialchars($_POST['comments']);

    // Basic validation
    if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[6-9]\d{9}$/', $phone) || empty($comments)) {
        echo "Invalid input. Please try again.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";   // Gmail SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = "taxproexperts1@gmail.com"; // आपकी Gmail ID
        $mail->Password = "kjml aozc uxxv tgnh";   // Gmail App Password (not normal password)
        $mail->SMTPSecure = "tls";  // or 'ssl'
        $mail->Port = 587;

        // Sender (From) और Receiver (To)
        $mail->setFrom("naveenitboy@gmail.com", "Website Contact"); // हमेशा अपना Gmail/domain डालें
        $mail->addReplyTo($email, $name); // User का email reply-to में
        $mail->addAddress("naveenitboy@gmail.com"); // आपकी receiving email

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission";
        $mail->Body = "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Comments:</strong> {$comments}</p>
        ";
        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: $phone\nComments: $comments";

        // Send email
        $mail->send();
        echo "✅ Thank you for contacting us. We will get back to you shortly.";
    } catch (Exception $e) {
        echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
