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
        if ($r["std_level"] === "ปวช.") $pvc = (int)$r["cnt"];
        if ($r["std_level"] === "ปวส.") $pvs = (int)$r["cnt"];
    }
}

$resMajor = $conn->query("SELECT std_level, std_major, COUNT(*) AS cnt FROM student GROUP BY std_level, std_major ORDER BY cnt DESC");
$majors = [];
if ($resMajor) {
    while ($m = $resMajor->fetch_assoc()) {
        $majors[] = $m;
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
    <div class="page-card summary-card">
      <div class="summary-top">
        <h2>ระบบสรุปสถิติการสมัครเรียน</h2>
        <div class="summary-updated">ข้อมูลอัปเดตล่าสุด: <?= date("d-m-y H:i") ?> น.</div>
      </div>

      <div class="stat-grid">
        <div class="stat-box stat-total">
          <div class="stat-label">จำนวนผู้สมัครทั้งหมด</div>
          <div class="stat-value"><?= $total ?></div>
          <div class="stat-unit">คน</div>
        </div>
        <div class="stat-box stat-pvc">
          <div class="stat-label">ระดับ ปวช.</div>
          <div class="stat-value"><?= $pvc ?></div>
          <div class="stat-unit">คน</div>
        </div>
        <div class="stat-box stat-pvs">
          <div class="stat-label">ระดับ ปวส.</div>
          <div class="stat-value"><?= $pvs ?></div>
          <div class="stat-unit">คน</div>
        </div>
      </div>

      <div class="section-heading-row">
        <h3>สรุปจำนวนแยกตามสาขาวิชา</h3>
        <a href="list.php" class="btn-outline-link">ดูรายชื่อทั้งหมด →</a>
      </div>

      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ระดับการศึกษา</th>
              <th>สาขาวิชา</th>
              <th>จำนวนผู้สมัคร (คน)</th>
              <th>สัดส่วน</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($majors) > 0): ?>
              <?php foreach ($majors as $m): ?>
                <?php
                  $cnt = (int)$m["cnt"];
                  $pct = $total > 0 ? round(($cnt / $total) * 100, 1) : 0;
                  $lvlText = trim((string)($m["std_level"] ?? "")) !== "" ? $m["std_level"] : "ไม่ระบุ";
                  $majText = trim((string)($m["std_major"] ?? "")) !== "" ? $m["std_major"] : "ไม่ระบุ";
                ?>
                <tr>
                  <td>
                    <span class="pill-level <?= $lvlText === 'ปวส.' ? 'pill-pvs' : 'pill-pvc' ?>">
                      <?= htmlspecialchars($lvlText) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($majText) ?></td>
                  <td><strong><?= $cnt ?></strong> คน</td>
                  <td class="ratio-cell">
                    <div class="ratio-bar-wrap">
                      <div class="ratio-bar-fill" style="width: <?= min(100, $pct) ?>%;"></div>
                    </div>
                    <span class="ratio-text"><?= $pct ?>%</span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="empty-row">ยังไม่มีข้อมูลสรุปสาขาวิชา</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>