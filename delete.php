<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Fetch photo filename before deletion
    $stmt = $conn->prepare("SELECT photo FROM matrimonial_biodata WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    // Delete the record
    $stmt = $conn->prepare("DELETE FROM matrimonial_biodata WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        // Delete associated photo file
        if ($row && $row['photo'] && file_exists(UPLOAD_DIR . $row['photo'])) {
            unlink(UPLOAD_DIR . $row['photo']);
        }
        header("Location: index.php?msg=deleted");
        exit;
    }
}

header("Location: index.php");
exit;
?>