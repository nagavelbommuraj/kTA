<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

/* DATABASE CONNECTION */
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "appointment";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed.");
}

/* ONLY POST ALLOWED */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

/* CLEAN INPUT */
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$age      = trim($_POST['age'] ?? '');
$category = trim($_POST['category'] ?? '');
$message  = trim($_POST['message'] ?? '');

/* VALIDATION */
if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($age) ||
    empty($category)
) {
    die("All required fields are missing.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

/* SAVE TO MYSQL - SQL INJECTION SAFE */
$stmt = $conn->prepare("
    INSERT INTO tournament_registrations
    (name, email, phone, age, category, message)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssiss",
    $name,
    $email,
    $phone,
    $age,
    $category,
    $message
);

if (!$stmt->execute()) {
    die("Registration failed. Please try again.");
}

/* SEND EMAIL TO KTA */
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    /* CHANGE THESE */
    $mail->Username   = 'knacktennisacademy@gmail.com';
    $mail->Password   = 'sibf wprj gwsw lbnn';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('yourgmail@gmail.com', 'KTA Tennis Academy');
    $mail->addAddress('knacktennisacademy@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'New Tournament Registration - KTA';

    $mail->Body = "
        <h2>New Tournament Registration</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Age:</strong> {$age}</p>
        <p><strong>Category:</strong> {$category}</p>
        <p><strong>Message:</strong> {$message}</p>
    ";

    $mail->send();

} catch (Exception $e) {
    // Data already saved. Email failed silently.
}

/* SUCCESS POPUP */
echo "
<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #07111f;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .success-box {
            background: #fff;
            padding: 40px;
            border-radius: 22px;
            text-align: center;
            max-width: 420px;
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
        }

        .success-box h2 {
            color: #97c932;
            margin-bottom: 15px;
        }

        .success-box a {
            display: inline-block;
            margin-top: 20px;
            padding: 14px 24px;
            background: #97c932;
            color: #111;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class='success-box'>
        <h2>Registration Successful!</h2>
        <p>Thank you, {$name}. Your tournament registration has been submitted.</p>
        <p>KTA Tennis Academy will contact you soon.</p>
        <a href='index.html'>Back to Home</a>
    </div>
</body>
</html>
";

$stmt->close();
$conn->close();
?>