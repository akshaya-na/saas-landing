<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Composer autoload

if(isset($_POST['submit'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if(empty($name) || empty($email) || empty($password)) {
        die('Please fill all required fields.');
    }

    // Hash the password before storing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Example: store user in database (adjust your DB config)
    // $conn = new mysqli('localhost','root','','saas_db');
    // $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    // $stmt->bind_param("sss",$name,$email,$hashedPassword);
    // $stmt->execute();

    // Send verification email
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';       // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'akshayanavukkarasan@gmail.com';  //  Gmail
        $mail->Password   = 'my_saas_app_pass';    // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom('akshayanavukkarasan@gmail.com', 'my_saas_app_pass');
        $mail->addAddress($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Verify your email';
        $mail->Body    = "Hi $name,<br><br>Click <a href='http://localhost:8000/verify.php?email=$email'>here</a> to verify your account.";

        $mail->send();
        echo 'Signup successful! Please check your email to verify your account.';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo 'Invalid request.';
}
