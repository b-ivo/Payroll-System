<?php
require_once "config/db.php";
include "includes/header.php";

if(isset($_POST['signup'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    if($password !== $confirm){
        $error = "Passwords do not match!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->execute([$username]);
        if($stmt->rowCount() > 0){
            $error = "Username already taken!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);
            $success = "User created successfully! You can now <a href='login.php'>login</a>.";
        }
    }
}
?>

<div class="main" style="max-width:500px;margin:50px auto;">
    <h2 style="text-align:center;margin-bottom:20px;">Signup</h2>

    <form method="POST" class="form-box">
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button name="signup">Sign Up</button>

        <p style="text-align:center;margin-top:10px;">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </form>
</div>

<?php include "includes/footer.php"; ?>
