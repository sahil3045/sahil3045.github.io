<?php
session_start();

// Database connection
$host = "localhost";
$dbname = "proton_app";
$user = "root";       // Change this if using a different DB user
$pass = "";           // Add your MySQL password here

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input from form
$username = $_POST['username'];
$password = $_POST['password'];

// Check if username already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "<script>alert('Username already taken. Please choose another.'); window.location.href='signup.html';</script>";
} else {
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $insert->bind_param("ss", $username, $hashedPassword);

    if ($insert->execute()) {
        $_SESSION['username'] = $username;
        echo "<script>alert('Signup successful! Redirecting...'); window.location.href='main.php';</script>";
    } else {
        echo "Error: " . $insert->error;
    }

    $insert->close();
}

$stmt->close();
$conn->close();
?>
