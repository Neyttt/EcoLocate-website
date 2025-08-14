<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "ecolocate");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get and sanitize input
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Restrict by email domain
$email = trim($_POST['email']);
if (!str_ends_with($email, '@cvsu.edu.ph')) {
  header("Location: index.php?error=unauthorized");
  exit();
}

$check_email_sql = "SELECT id FROM admins WHERE email = ?";
$check_email_stmt = $conn->prepare($check_email_sql);
$check_email_stmt->bind_param("s", $email);
$check_email_stmt->execute();
$check_email_stmt->store_result();

if ($check_email_stmt->num_rows > 0) {
  // Email already registered
  header("Location: index.php?error=emailexists");
  exit();
}
$check_email_stmt->close();

// Insert into database
$sql = "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password);

if ($stmt->execute()) {
  header("Location: index.php?status=success"); 
} else {
  header("Location: index.php?error=signupfail");
}

$stmt->close();
$conn->close();
?>