<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]);
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "EcoLocate");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// If someone sends a POST request, update the tree info
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $common_name = $_POST['common_name'];
    $scientific_name = $_POST['scientific_name'];
    $native_to_ph = isset($_POST['native_to_ph']) ? intval($_POST['native_to_ph']) : 0;
    $conservation_status = $_POST['conservation_status'];
    $image_path = $_POST['image_path'];
    $flowering_season = $_POST['flowering_season'] ?? '';
    $ecological_role = $_POST['ecological_role'] ?? '';
    $local_uses = $_POST['local_uses'] ?? '';
    $environmental_impact = $_POST['environmental_impact'] ?? '';
    $propagation_tips = $_POST['propagation_tips'] ?? '';

    $stmt = $mysqli->prepare("UPDATE trees SET 
        common_name=?, 
        scientific_name=?, 
        native_to_ph=?, 
        conservation_status=?, 
        image_path=?, 
        flowering_season=?, 
        ecological_role=?, 
        local_uses=?, 
        environmental_impact=?, 
        propagation_tips=? 
        WHERE id=?");

    $stmt->bind_param("ssisssssssi", 
        $common_name, 
        $scientific_name, 
        $native_to_ph, 
        $conservation_status, 
        $image_path, 
        $flowering_season, 
        $ecological_role, 
        $local_uses, 
        $environmental_impact, 
        $propagation_tips, 
        $id
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Tree updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Update failed."]);
    }

    $stmt->close();
    $mysqli->close();
    exit;
}

// If it's a GET request, just fetch all trees
$result = $mysqli->query("SELECT * FROM trees");

$trees = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trees[] = $row;
    }
}

echo json_encode($trees);
$mysqli->close();
?>