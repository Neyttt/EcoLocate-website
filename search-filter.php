<?php
// search_filter.php

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$mysqli = new mysqli('localhost', 'root', '', 'EcoLocate');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM trees WHERE 1=1";
$params = [];
$types = '';

if ($search !== '') {
    $sql .= " AND common_name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}
if ($status !== '') {
    $sql .= " AND conservation_status = ?";
    $params[] = $status;
    $types .= 's';
}

$stmt = $mysqli->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$trees = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trees[] = [
            'common_name' => $row['common_name'],
            'scientific_name' => $row['scientific_name'],
            'native_to_ph' => $row['native_to_ph'] ? 'Yes' : 'No',
            'conservation_status' => $row['conservation_status'],
            'image_path' => $row['image_path']
        ];
    }
} else {
    // Optional: return an empty array or a default object
    $trees[] = [
        'common_name' => null,
        'scientific_name' => null,
        'native_to_ph' => 'No',
        'conservation_status' => null,
        'image_path' => null
    ];
}

echo json_encode($trees);
?>