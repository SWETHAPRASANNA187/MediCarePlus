<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <div class="form-card">
        <h2>Create Account</h2>
        <p>Join MediCare+ to manage your medicines and health records.</p>

        <form action="register_process.php" method="POST">

            <label>Full Name</label>
            <input type="text" name="full_name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone Number</label>
            <input type="text" name="phone" maxlength="10" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>

        </form>

        <p class="login-link">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

<?php
include 'includes/footer.php';
?>