<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $citizen_id = trim($_POST["citizen_id"] ?? "");
    $prefix     = trim($_POST["prefix"] ?? "");
    $fullname   = trim($_POST["fullname"] ?? "");
    $level      = trim($_POST["level"] ?? "");
    $major      = trim($_POST["major"] ?? "");
    $apply_date = trim($_POST["apply_date"] ?? "");

    $apply_date_sql = !empty($apply_date)
        ? str_replace("T", " ", $apply_date) . ":00"
        : date("Y-m-d H:i:s");

    $stmt = $conn->prepare(
        "INSERT INTO student (citizen_id, prefix, fullname, level, major, apply_date) VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssss", $citizen_id, $prefix, $fullname, $level, $major, $apply_date_sql);

    if ($stmt->execute()) {
        header("Location: list.php?status=saved");
        exit;
    } else {
        echo "บันทึกข้อมูลไม่สำเร็จ: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>