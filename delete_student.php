<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$conn = getConnection();
$id   = (int)($_GET['id'] ?? 0);

if ($id) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        flashMessage('success', 'Student record deleted successfully.');
    } else {
        flashMessage('error', 'Failed to delete student: ' . $conn->error);
    }
} else {
    flashMessage('error', 'Invalid student ID.');
}

$conn->close();
header("Location: students.php");
exit();
?>
