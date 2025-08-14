<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['map_image'])) {
    $targetDir = "images/";
    $targetFile = $targetDir . "Map.png"; // Always overwrite the same file

    if (move_uploaded_file($_FILES['map_image']['tmp_name'], $targetFile)) {
        echo "<script>alert('Map updated successfully!'); window.location.href='EcoLocateAdmin.php';</script>";
    } else {
        echo "<script>alert('Error uploading map.'); window.location.href='EcoLocateAdmin.php';</script>";
    }
} else {
    header("Location: EcoLocateAdmin.php");
}
?>
