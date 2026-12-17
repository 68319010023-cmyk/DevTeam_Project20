<?php
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
}

if ($id <= 0) {
    header("Location: list.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $citizen_id   = trim($_POST["citizen_id"] ?? "");
    $std_title    = trim($_POST["std_title"] ?? "");
    $std_fullname = trim($_POST["std_fullname"] ?? "");
    $std_level    = trim($_POST["std_level"] ?? "");
    $std_major    = trim($_POST["std_major"] ?? "");
    $std_date_raw = trim($_POST["std_date"] ?? "");

    if ($citizen_id === "" || $std_fullname === "" || $std_level === "" || $std_major === "") {
        $error = "กรุณากรอกข้อมูลสำคัญให้ครบถ้วนครับ";
    } else {
        $std_date = $std_date_raw !== ""
            ? str_replace("T", " ", $std_date_raw) . (strlen($std_date_raw) === 16 ? ":00" : "")
            : date("Y-m-d H:i:s");

        $stmt = $conn->prepare(
            "UPDATE student SET citizen_id = ?, std_title = ?, std_fullname = ?, std_level = ?, std_major = ?, std_date = ? WHERE id = ?"
        );
        $stmt->bind_param("ssssssi", $citizen_id, $std_title, $std_fullname, $std_level, $std_major, $std_date, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: list.php?status=updated");
            exit;
        } else {
            $error = "แก้ไขข้อมูลไม่สำเร็จ: " . $stmt->error;
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
$stmt->close();

if (!$student) {
    $conn->close();
    header("Location: list.php");
    exit;
}

$dtValue = "";
if (!empty($student["std_date"])) {
    $ts = strtotime((string)$student["std_date"]);
    if ($ts !== false) {
        $dtValue = date("Y-m-d\TH:i", $ts);
    }
}

$levels = ["ปวช.", "ปวส."];
$majors = [
    "เทคโนโลยีสารสนเทศ",
    "คอมพิวเตอร์ธุรกิจ",
    "เทคโนโลยีธุรกิจดิจิทัล",
    "การบัญชี",
    "การตลาด"
];
$titles = ["นาย", "นางสาว", "นาง"];
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>แก้ไขข้อมูลผู้สมัคร - วิทยาลัยอาชีวศึกษาสิงห์บุรี</title>
  <link rel="stylesheet" href="styleindex.css">
  <style>
    .edit-card {
      max-width: 620px;
      margin: 28px auto 48px;
      background-color: #ffffff;
      border: 1px solid #e6dcf8;
      border-radius: 14px;
      padding: 26px 30px;
      box-shadow: 0 10px 26px rgba(126, 98, 196, 0.1);
    }
    .edit-card h2 {
      margin: 0 0 18px;
      text-align: center;
      font-size: 21px;
      color: #4c377a;
    }
    .edit-field {
      margin-bottom: 14px;
    }
    .edit-field label {
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
      font-weight: 600;
      color: #3d2c63;
    }
    .edit-field input,
    .edit-field select {
      display: block;
      width: 100%;
      padding: 9px 12px;
      border: 1px solid #d8cbf2;
      border-radius: 8px;
      font-size: 14px;
      background-color: #fcfaff;
      box-sizing: border-box;
    }
    .edit-actions {
      display: flex;
      gap: 10px;
      margin-top: 20px;
    }
    .edit-actions button {
      flex: 1;
      margin-top: 0;
      padding: 11px 16px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(135deg, #9b7ee8 0%, #8363db 100%);
      color: #ffffff;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-back-list {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 11px 16px;
      border-radius: 8px;
      background-color: #f1ebfc;
      color: #4c377a;
      border: 1px solid #d8cbf2;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <?php include "menu.php"; ?>

  <div class="edit-card">
    <h2>แก้ไขข้อมูลผู้สมัครเข้าเรียน</h2>

    <?php if ($error !== ""): ?>
      <p style="color: #b91c1c; font-weight: 600; text-align: center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= $id ?>">
      <input type="hidden" name="id" value="<?= $id ?>">

      <div class="edit-field">
        <label for="citizen_id">เลขประจำตัวประชาชน (13 หลัก)</label>
        <input type="text" id="citizen_id" name="citizen_id" maxlength="13" value="<?= htmlspecialchars($student["citizen_id"] ?? "") ?>" required>
      </div>

      <div class="edit-field">
        <label for="std_title">คำนำหน้า</label>
        <select id="std_title" name="std_title">
          <option value="">เลือก</option>
          <?php foreach ($titles as $t): ?>
            <option value="<?= htmlspecialchars($t) ?>" <?= ($student["std_title"] ?? "") === $t ? "selected" : "" ?>>
              <?= htmlspecialchars($t) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="edit-field">
        <label for="std_fullname">ชื่อ-นามสกุล</label>
        <input type="text" id="std_fullname" name="std_fullname" value="<?= htmlspecialchars($student["std_fullname"] ?? "") ?>" required>
      </div>

      <div class="edit-field">
        <label for="std_level">ระดับการศึกษาที่ต้องการสมัคร</label>
        <select id="std_level" name="std_level" required>
          <option value="">--กรุณาเลือกระดับการศึกษา--</option>
          <?php foreach ($levels as $lv): ?>
            <option value="<?= htmlspecialchars($lv) ?>" <?= ($student["std_level"] ?? "") === $lv ? "selected" : "" ?>>
              <?= htmlspecialchars($lv) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="edit-field">
        <label for="std_major">สาขาวิชาที่สมัคร</label>
        <select id="std_major" name="std_major" required>
          <option value="">-- กรุณาเลือกสาขาวิชา --</option>
          <?php foreach ($majors as $mj): ?>
            <option value="<?= htmlspecialchars($mj) ?>" <?= ($student["std_major"] ?? "") === $mj ? "selected" : "" ?>>
              <?= htmlspecialchars($mj) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="edit-field">
        <label for="std_date">วันที่สมัคร</label>
        <input type="datetime-local" id="std_date" name="std_date" value="<?= htmlspecialchars($dtValue) ?>">
      </div>

      <div class="edit-actions">
        <button type="submit">บันทึกการแก้ไข</button>
        <a href="list.php" class="btn-back-list">ยกเลิก</a>
      </div>
    </form>
  </div>
</body>
</html>