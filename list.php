<?php
require_once "db.php";
$search = trim($_GET["q"] ?? "");

if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT * FROM student WHERE citizen_id LIKE ? OR std_fullname LIKE ? OR std_major LIKE ? ORDER BY id DESC"
    );
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM student ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายชื่อผู้สมัคร - วิทยาลัยอาชีวศึกษาสิงห์บุรี</title>
  <link rel="stylesheet" href="styleindex.css">
  <link rel="stylesheet" href="stylelist.css">
</head>
<body>
  <?php include "menu.php"; ?>

  <main class="page-wrapper">
    <div class="page-card">
      <div class="page-header-row">
        <h2>รายชื่อผู้สมัครเข้าเรียน</h2>
        <a href="index.php" class="btn-primary-link">+ สมัครเรียนเพิ่ม</a>
      </div>

      <?php if (isset($_GET["status"]) && $_GET["status"] === "saved"): ?>
        <div class="alert-success">บันทึกข้อมูลการสมัครเรียบร้อยแล้วครับ</div>
      <?php endif; ?>

      <form method="GET" action="list.php" class="search-box">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="ค้นหาเลขบัตร ชื่อ-นามสกุล หรือสาขา...">
        <button type="submit">ค้นหา</button>
        <?php if ($search !== ""): ?>
          <a href="list.php" class="btn-reset">ล้างคำค้นหา</a>
        <?php endif; ?>
      </form>

      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ลำดับ</th>
              <th>เลขประจำตัวประชาชน</th>
              <th>คำนำหน้า</th>
              <th>ชื่อ-นามสกุล</th>
              <th>ระดับการศึกษา</th>
              <th>สาขาวิชา</th>
              <th>วันที่สมัคร</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= htmlspecialchars($row["citizen_id"] ?? "") ?></td>
                  <td><?= htmlspecialchars($row["std_title"] ?? "") ?></td>
                  <td><?= htmlspecialchars($row["std_fullname"] ?? "") ?></td>
                  <td><?= htmlspecialchars($row["std_level"] ?? "") ?></td>
                  <td><?= htmlspecialchars($row["std_major"] ?? "") ?></td>
                  <td><?= htmlspecialchars($row["std_date"] ?? "") ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="empty-row">ยังไม่มีข้อมูลผู้สมัครในระบบ</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>