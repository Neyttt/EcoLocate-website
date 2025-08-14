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

// Get POST data
$common_name = $_POST['common_name'] ?? '';
$scientific_name = $_POST['scientific_name'] ?? '';
$conservation_status = $_POST['conservation_status'] ?? '';
$image_path = $_POST['image_path'] ?? '';
$native_to_ph = isset($_POST['native_to_ph']) ? intval($_POST['native_to_ph']) : 0;

$flowering_season = $_POST['flowering_season'] ?? '';
$ecological_role = $_POST['ecological_role'] ?? '';
$local_uses = $_POST['local_uses'] ?? '';
$environmental_impact = $_POST['environmental_impact'] ?? '';
$propagation_tips = $_POST['propagation_tips'] ?? '';

// Validate required fields
if ($common_name === '' || $scientific_name === '' || $conservation_status === '') {
    echo json_encode(["status" => "error", "message" => "Missing required fields."]);
    exit;
}

// Insert into database
$stmt = $mysqli->prepare("INSERT INTO trees (
    common_name, scientific_name, native_to_ph, conservation_status, image_path,
    flowering_season, ecological_role, local_uses, environmental_impact, propagation_tips
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssisssssss",
    $common_name,
    $scientific_name,
    $native_to_ph,
    $conservation_status,
    $image_path,
    $flowering_season,
    $ecological_role,
    $local_uses,
    $environmental_impact,
    $propagation_tips
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Tree added successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add tree."]);
}

$stmt->close();
$mysqli->close();
?>