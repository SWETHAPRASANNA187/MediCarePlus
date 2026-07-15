<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$user_id=$_SESSION['user_id'];

$stmt=$conn->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result=$stmt->get_result();
$user=$result->fetch_assoc();
?>

<div class="container">

<div class="form-card">

<h2>My Profile</h2>

<?php
if(isset($_GET['success'])){
    echo "<div class='success-msg'>Profile Updated Successfully!</div>";
}
?>

<form action="update_profile.php" method="POST">

<label>Full Name</label>

<input
type="text"
name="full_name"
value="<?= htmlspecialchars($user['full_name']); ?>"
required>

<label>Email</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars($user['email']); ?>"
required>

<label>Phone Number</label>

<input
type="text"
name="phone"
value="<?= htmlspecialchars($user['phone']); ?>"
required>

<button type="submit">

Update Profile

</button>

</form>

</div>

</div>

<?php
include 'includes/footer.php';
?>