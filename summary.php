<?php
require_once "db.php";

$total = 0;
$resTotal = $conn->query("SELECT COUNT(*) AS cnt FROM student");
if ($resTotal && $r = $resTotal->fetch_assoc()) {
    $total = (int)$r["cnt"];
}

$pvc = 0;
$pvs = 0;
$resLevel = $conn->query("SELECT level, COUNT(*) AS cnt FROM student GROUP BY level");
if ($resLevel) {
    while ($r = $resLevel->fetch_assoc()) {
        if ($r["level"] === "ปวช.") $pvc = (int)$r["cnt"];
        if ($r["level"] === "ปวส.") $pvs = (int)$r["cnt"];
    }
}

$resMajor = $conn->query("SELECT level, major, COUNT(*) AS cnt FROM student GROUP BY level, major ORDER BY cnt DESC");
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
      <h2>สรุปผลการรับสมัครนักเรียนออนไลน์</h2>

      <div class="stat-grid">
        <div class="stat-box">
          <div class="stat-label">ผู้สมัครทั้งหมด</div>
          <div class="stat-value"><?= $total ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-label">ระดับ ปวช.</div>
          <div class="stat-value"><?= $pvc ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-label">ระดับ ปวส.</div>
          <div class="stat-value"><?= $pvs ?></div>
        </div>
      </div>

      <h3>สรุปจำนวนแยกตามสาขาวิชา</h3>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ระดับการศึกษา</th>
              <th>สาขาวิชา</th>
              <th>จำนวนผู้สมัคร (คน)</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($resMajor && $resMajor->num_rows > 0): ?>
              <?php while ($m = $resMajor->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($m["level"] ?? "") ?></td>
                  <td><?= htmlspecialchars($m["major"] ?? "") ?></td>
                  <td><?= (int)$m["cnt"] ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="3" class="empty-row">ยังไม่มีข้อมูลสรุปสาขาวิชา</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>