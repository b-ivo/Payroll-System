<?php
require_once "../config/db.php";
require_once "../includes/auth.php";
include "../includes/header.php";
include "../includes/sidebar.php";

if(isset($_POST['submit'])){
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $salary = $_POST['basic_salary'];

    $stmt = $conn->prepare("INSERT INTO employees (first_name,last_name,email,position,basic_salary) VALUES (?,?,?,?,?)");
    $stmt->execute([$first,$last,$email,$position,$salary]);

    header("Location: index.php?success=1");
    exit();
}
?>

<div class="main">
<h2>Add Employee</h2>

<form method="POST" class="form-box">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="position" placeholder="Position" required>
    <input type="number" step="0.01" name="basic_salary" placeholder="Basic Salary" required>
    <button name="submit">Save</button>
</form>
</div>
