<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "EcoLocate");

if ($mysqli->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit();
}

// Sanitize and collect POST data
$id = intval($_POST['id']);
$common_name = $mysqli->real_escape_string($_POST['common_name']);
$scientific_name = $mysqli->real_escape_string($_POST['scientific_name']);
$flowering_season = $mysqli->real_escape_string($_POST['flowering_season']);
$ecological_role = $mysqli->real_escape_string($_POST['ecological_role']);
$local_uses = $mysqli->real_escape_string($_POST['local_uses']);
$environmental_impact = $mysqli->real_escape_string($_POST['environmental_impact']);
$propagation_tips = $mysqli->real_escape_string($_POST['propagation_tips']);
$conservation_status = $mysqli->real_escape_string($_POST['conservation_status']);
$native_to_ph = isset($_POST['native_to_ph']) ? intval($_POST['native_to_ph']) : 0;

// Update query
$query = "
    UPDATE trees SET
        common_name = '$common_name',
        scientific_name = '$scientific_name',
        flowering_season = '$flowering_season',
        ecological_role = '$ecological_role',
        local_uses = '$local_uses',
        environmental_impact = '$environmental_impact',
        propagation_tips = '$propagation_tips',
        conservation_status = '$conservation_status',
        native_to_ph = $native_to_ph
    WHERE id = $id
";

if ($mysqli->query($query)) {
    echo json_encode(['status' => 'success', 'message' => 'Tree updated successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . $mysqli->error]);
}

$mysqli->close();
?>