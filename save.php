<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $citizen_id   = trim($_POST["citizen_id"] ?? "");
    $std_title    = trim($_POST["prefix"] ?? "");
    $std_fullname = trim($_POST["fullname"] ?? "");
    $std_level    = trim($_POST["level"] ?? "");
    $std_major    = trim($_POST["major"] ?? "");
    $std_date_raw = trim($_POST["apply_date"] ?? "");

    $std_date = !empty($std_date_raw)
        ? str_replace("T", " ", $std_date_raw) . ":00"
        : date("Y-m-d H:i:s");

    $stmt = $conn->prepare(
        "INSERT INTO student (citizen_id, std_title, std_fullname, std_level, std_major, std_date) VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssss", $citizen_id, $std_title, $std_fullname, $std_level, $std_major, $std_date);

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