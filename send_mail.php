<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

// Collect form data safely
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$company = trim($_POST['company'] ?? '');
$message = trim($_POST['message'] ?? '');

// Basic validation
$errors = [];
if (empty($name)) {
    $errors[] = "Name is required.";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid email is required.";
}
if (empty($message)) {
    $errors[] = "Message is required.";
}

if (!empty($errors)) {
    echo "Error: " . implode(" ", $errors);
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = "smtp.zoho.com";
    $mail->SMTPAuth   = true;
    $mail->Username   = "sales1@al-marefa.com";
    $mail->Password   = "p3usYDvC1L5D";
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587;

    // Sender
    $mail->setFrom("sales1@al-marefa.com", $name);

    // Receiver
    $mail->addAddress("sales1@al-marefa.com");

    // Reply-To (visitor’s email)
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = "New Contact Form Submission from $name";
    $mail->Body    = "
         <html>
    <head>
      <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #f4f7fa; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 50px auto; background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .header { background-color: #1a73e8; color: #ffffff; padding: 20px; text-align: center; }
        .header h2 { margin: 0; font-size: 24px; }
        .content { padding: 30px; color: #333333; }
        .content p { margin: 15px 0; line-height: 1.6; }
        .label { font-weight: 600; color: #1a73e8; }
        .message-box { background-color: #f9f9f9; padding: 15px; border-left: 4px solid #1a73e8; border-radius: 5px; }
        .footer { background-color: #f4f7fa; text-align: center; padding: 20px; font-size: 12px; color: #777777; border-top: 1px solid #e0e0e0; }
      </style>
    </head>
    <body>
      <div class='email-container'>
        <div class='header'>
          <h2>New Contact Form Submission</h2>
        </div>
        <div class='content'>
          <p><span class='label'>Name:</span> $name</p>
          <p><span class='label'>Email:</span> $email</p>
          <p><span class='label'>Phone:</span> $phone</p>
          <p><span class='label'>Company:</span> $company</p>
          <p><span class='label'>Message:</span><br><div class='message-box'>$message</div></p>
        </div>
      </div>
    </body>
    </html>
    ";

    if ($mail->send()) {
        echo "Message sent successfully!";
    } else {
        echo "Message failed. Please try again later.";
    }
} catch (Exception $e) {
    echo "Message failed. Error: {$mail->ErrorInfo}";
}
