<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$user_id=$_SESSION['user_id'];

$name=trim($_POST['full_name']);
$email=trim($_POST['email']);
$phone=trim($_POST['phone']);

if(empty($name) || empty($email) || empty($phone)){
    die("All fields are required.");
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    die("Invalid Email.");
}

if(!preg_match("/^[0-9]{10}$/",$phone)){
    die("Phone number must contain exactly 10 digits.");
}

$stmt=$conn->prepare("UPDATE users SET
full_name=?,
email=?,
phone=?
WHERE user_id=?");

$stmt->bind_param(
"sssi",
$name,
$email,
$phone,
$user_id
);

if($stmt->execute()){

$_SESSION['name']=$name;

header("Location: profile.php?success=1");

}else{

echo "Profile Update Failed.";

}

$stmt->close();
$conn->close();
?>