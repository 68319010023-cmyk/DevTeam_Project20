<?php
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: list.php?status=deleted");
        exit;
    }
    $stmt->close();
}

$conn->close();
header("Location: list.php?status=error");
exit;