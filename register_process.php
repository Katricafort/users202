


<?php
session_start();
include 'db/db_connect.php';
require 'send_email.php';  // Include the email function

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// Check if passwords match
if ($password !== $confirm) {
    echo "Passwords do not match.";
    exit;
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Check if email already exists
$emailCheck = $conn->prepare("SELECT * FROM register WHERE email = ?");
$emailCheck->bind_param("s", $email);
$emailCheck->execute();
$result = $emailCheck->get_result();
if ($result->num_rows > 0) {
    echo "Email already in use.";
    exit;
}

// Insert new user into database
$stmt = $conn->prepare("INSERT INTO register (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $firstname, $lastname, $email, $hashed);

if ($stmt->execute()) {

    // Send welcome email to the user
    $emailSent = sendRegistrationEmail($email, $firstname);

    if ($emailSent) {
        echo "<script>
            alert('Registration successful! Check your email.');
            window.location='login.php';
        </script>";
    } else {
        echo "<script>
            alert('Registration successful, but failed to send the welcome email.');
            window.location='login.php';
        </script>";
    }

} else {
    echo "Error: " . $stmt->error;
}

// Insert user
$sql = "INSERT INTO users (firstname, lastname, email, password)
        VALUES ('$firstname', '$lastname', '$email', '$hashedPassword')";
        
if ($conn->query($sql)) {

    // Send email
    $emailSent = sendRegistrationEmail($email, $firstname);

    if ($emailSent) {
        echo "<script>alert('Registration successful! A welcome email has been sent.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Registration successful, but failed to send the welcome email.'); window.location='login.php';</script>";
    }

} else {
    echo "<script>alert('Registration failed.');</script>";
}
// after user inserted and $email / $firstname are available:
require __DIR__ . '/send_email.php';
$res = sendRegistrationEmail($email, $firstname);

if ($res['ok']) {
    // success — proceed as you already do
    echo "<script>alert('Registration successful! A welcome email was sent.'); window.location='login.php';</script>";
} else {
    // email failed — still registration ok
    // show friendly message and write debug location
    error_log("Email sending failed: " . ($res['error'] ?? 'unknown'));
    echo "<script>alert('Registration successful, but failed to send the welcome email. Check email_debug.log for details.'); window.location='login.php';</script>";
}

?>
