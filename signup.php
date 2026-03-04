<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Check password match
    if ($password !== $confirm) {
        echo "<script>
                alert('Passwords do not match');
                window.location.href='signup.html';
              </script>";
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Default usertype
    $usertype = isset($_POST['staff']) ? "staff" : "student";

    // Insert query
    $stmt = $conn->prepare("INSERT INTO add_user (name, email, password, usertype) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed_password, $usertype);

    if ($stmt->execute()) {
        echo "<script>
                alert('Signup Successful');
                window.location.href='login.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>