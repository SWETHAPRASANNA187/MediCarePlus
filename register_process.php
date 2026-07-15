<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        die("Phone number must contain exactly 10 digits.");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters.");
    }

    // Check duplicate email
    $check = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("Email already exists.");
    }

    // Encrypt password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users(full_name,email,phone,password) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss", $full_name, $email, $phone, $hashedPassword);

    if ($stmt->execute()) {
        header("Location: login.php?success=1");
        exit();
    } else {
        echo "Registration Failed!";
    }

    $stmt->close();
    $check->close();
    $conn->close();
}
?>