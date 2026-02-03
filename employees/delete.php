<?php
require_once "../config/db.php";
require_once "../includes/auth.php";

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php?success=1");
exit();
?>
