<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]);
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "EcoLocate");

if ($mysqli->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

// Get the tree ID from POST
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid tree ID."]);
    exit;
}

// Prepare and execute delete query
$stmt = $mysqli->prepare("DELETE FROM trees WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Tree deleted successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to delete tree."]);
}

$stmt->close();
$mysqli->close();
?>