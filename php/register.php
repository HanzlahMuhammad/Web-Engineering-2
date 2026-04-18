<?php
include 'db.php';

$student_id = $_POST['student_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$cnic = $_POST['cnic'];
$phone = $_POST['phone'];
$cgpa = $_POST['cgpa'];
$department = $_POST['department'];

// File upload
$targetDir = "../uploads/";
$fileName = basename($_FILES["resume"]["name"]);
$targetFile = $targetDir . $fileName;

// Validate file
$fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

if ($fileType != "pdf") {
    die("Only PDF allowed!");
}

move_uploaded_file($_FILES["resume"]["tmp_name"], $targetFile);

// Insert into DB
$stmt = $conn->prepare("INSERT INTO students 
(student_id, name, email, password, cnic, phone, cgpa, department, resume) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssdss", $student_id, $name, $email, $password, $cnic, $phone, $cgpa, $department, $targetFile);

if ($stmt->execute()) {
    echo "Registered successfully!";
} else {
    echo "Error!";
}
?>