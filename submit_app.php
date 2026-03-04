<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO internship_applications 
(name, roll_no, department, year, mail_id, phone_number, company_name, role, duration, location, skills, cgpa,resume) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "sssssssssssss",
    $_POST['name'],
    $_POST['roll_no'],
    $_POST['department'],
    $_POST['year'],
    $_POST['mail_id'],
    $_POST['phone_number'],
    $_POST['company_name'],
    $_POST['role'],
    $_POST['duration'],
    $_POST['location'],
    $_POST['skills'],
    $_POST['cgpa'],
    $_POST['resume']
);

if ($stmt->execute()) {
    echo "Application submitted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>