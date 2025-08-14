<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['qr_image'])) {
    $targetDir = "images/";
    $targetFile = $targetDir . "ecolocate-qr.png"; // Same filename as in HTML

    if (move_uploaded_file($_FILES['qr_image']['tmp_name'], $targetFile)) {
        echo "<script>alert('QR code updated successfully!'); window.location.href='EcoLocateAdmin.php';</script>";
    } else {
        echo "<script>alert('Error uploading QR code.'); window.location.href='EcoLocateAdmin.php';</script>";
    }
} else {
    header("Location: EcoLocateAdmin.php");
}
?>
