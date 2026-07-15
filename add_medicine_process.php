<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];
    $medicine_name = trim($_POST['medicine_name']);
    $dosage = trim($_POST['dosage']);
    $frequency = trim($_POST['frequency']);
    $reminder_time = $_POST['reminder_time'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $doctor_name = trim($_POST['doctor_name']);
    $notes = trim($_POST['notes']);

    if (empty($medicine_name) || empty($dosage) || empty($frequency)) {
        die("Please fill all required fields.");
    }

    $stmt = $conn->prepare("INSERT INTO medicines
    (user_id, medicine_name, dosage, frequency, reminder_time, start_date, end_date, doctor_name, notes)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "issssssss",
        $user_id,
        $medicine_name,
        $dosage,
        $frequency,
        $reminder_time,
        $start_date,
        $end_date,
        $doctor_name,
        $notes
    );

    if ($stmt->execute()) {
        header("Location: view_medicines.php?success=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>