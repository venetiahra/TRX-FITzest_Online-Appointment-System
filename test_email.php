<?php
include __DIR__ . "/email/mail_config.php"; 
try {
    $mail->clearAddresses();

    $mail->addAddress('trxmcln@gmail.com', 'Test Client');

    $mail->Subject = "Test Email from FitForge";
    $mail->Body = "<h1 style='color:#FF8C00;'>This is a test email!</h1><p>If you see this, PHPMailer is working.</p>";

    $mail->send();
    echo "✅ Test email sent successfully! Check your inbox.";
} catch (Exception $e) {
    echo "❌ Email failed: " . $mail->ErrorInfo;
}