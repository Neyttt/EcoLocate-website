<?php
session_start();

$conn = new mysqli("localhost", "root", "", "ecolocate");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $row = $result->fetch_assoc();
  if (password_verify($password, $row['password'])) {
    $_SESSION['admin'] = $username;
    header("Location: EcoLocateAdmin.php"); // Redirect after successful login
    exit();
  } else {
    echo "Invalid password.";
  }
} else {
  echo "dmin not found.";
}

$stmt->close();
$conn->close();
?>