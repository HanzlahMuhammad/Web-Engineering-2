<?php
include 'db.php';

$email = $_GET['email'];

$stmt = $conn->prepare("SELECT id FROM students WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Email already exists!";
} else {
    echo "Email available!";
}
?>