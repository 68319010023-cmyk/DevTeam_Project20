<?php
require_once "db.php";

$total = 0;
$resTotal = $conn->query("SELECT COUNT(*) AS cnt FROM student");
if ($resTotal && $r = $resTotal->fetch_assoc()) {
    $total = (int)$r["cnt"];
}

$pvc = 0;
$pvs = 0;
$resLevel = $conn->query("SELECT std_level, COUNT(*) AS cnt FROM student GROUP BY std_level");
if ($resLevel) {
    while ($r = $resLevel->fetch_assoc()) {
        if (trim((string)$r["std_level"]) === "ปวช.") $pvc = (int)$r["cnt"];
        if (trim((string)$r["std_level"]) === "ปวส.") $pvs = (int)$r["cnt"];
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>สรุปผลการรับสมัคร - วิทยาลัยอาชีวศึกษาสิงห์บุรี</title>
  <link rel="stylesheet" href="styleindex.css">
  <link rel="stylesheet" href="stylesubpage.css">
</head>
<body>
  <?php include "menu.php"; ?>

  <main class="page-wrapper">
    <div class="page-card">
      <div class="summary-header">
        <h2>ระบบสรุปสถิติการสมัครเรียน</h2>
        <p class="summary-date">ข้อมูลอัปเดตล่าสุด: <?= date("d-m-y") ?></p>
      </div>

      <div class="stat-grid">
        <div class="stat-box border-green">
          <div class="stat-label">จำนวนผู้สมัครทั้งหมด</div>
          <div class="stat-value"><?= $total ?></div>
          <div class="stat-unit">คน</div>
        </div>

        <div class="stat-box border-blue">
          <div class="stat-label">ระดับ ปวช.</div>
          <div class="stat-value"><?= $pvc ?></div>
          <div class="stat-unit">คน</div>
        </div>

        <div class="stat-box border-orange">
          <div class="stat-label">ระดับ ปวส.</div>
          <div class="stat-value"><?= $pvs ?></div>
          <div class="stat-unit">คน</div>
        </div>
      </div>
    </div>
  </main>
</body>
</html>