<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

<div class="form-card">

<h2>Welcome Back</h2>

<p>Login to your MediCare+ account</p>

<?php
if(isset($_GET['error'])){
    echo "<div class='error-msg'>".$_GET['error']."</div>";
}

if(isset($_GET['success'])){
    echo "<div class='success-msg'>Registration Successful! Please Login.</div>";
}
?>

<form action="login_process.php" method="POST">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<p class="login-link">
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</div>

<?php
include 'includes/footer.php';
?>