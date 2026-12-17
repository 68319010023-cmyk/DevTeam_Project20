<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ระบบรับสมัครนักเรียนออนไลน์ - วิทยาลัยอาชีวศึกษาสิงห์บุรี</title>
  <link rel="stylesheet" href="styleindex.css">
</head>
<body>
  <?php include 'menu.php'; ?>

  <main class="form-wrapper">
    <div class="form-card">
      <h3>ฟอร์มสมัครเข้าเรียน</h3>
      <form action="save.php" method="POST">
        <div class="form-group">
          <label for="citizen_id">เลขประจำตัวประชาชน (13 หลัก)</label>
          <input type="text" id="citizen_id" name="citizen_id" placeholder="X-XXXX-XXXXX-XX-X">
        </div>

        <div class="form-row">
          <div class="form-group prefix-group">
            <label for="prefix">คำนำหน้า</label>
            <select id="prefix" name="prefix">
              <option value="">เลือก</option>
              <option value="นาย">นาย</option>
              <option value="นางสาว">นางสาว</option>
            </select>
          </div>
          <div class="form-group fullname-group">
            <label for="fullname">ชื่อ-นามสกุล</label>
            <input type="text" id="fullname" name="fullname" placeholder="กรุณาระบุชื่อ-สกุล">
          </div>
        </div>

        <div class="form-group">
          <label for="level">ระดับการศึกษาที่ต้องการสมัคร</label>
          <select id="level" name="level">
            <option value="">--กรุณาเลือกระดับการศึกษา--</option>
            <option value="ปวช.">ปวช.</option>
            <option value="ปวส.">ปวส.</option>
          </select>
        </div>

        <div class="form-group">
          <label for="major">สาขาวิชาที่สมัคร</label>
          <select id="major" name="major">
            <option value="">-- กรุณาเลือกสาขาวิชา --</option>
            <option value="เทคโนโลยีสารสนเทศ">เทคโนโลยีสารสนเทศ</option>
            <option value="คอมพิวเตอร์ธุรกิจ">คอมพิวเตอร์ธุรกิจ</option>
            <option value="เทคโนโลยีธุรกิจดิจิทัล">เทคโนโลยีธุรกิจดิจิทัล</option>
            <option value="การบัญชี">การบัญชี</option>
          </select>
        </div>

        <div class="form-group">
          <label for="apply_date">วันที่สมัคร</label>
          <input type="datetime-local" id="apply_date" name="apply_date" value="2026-12-17T07:58">
        </div>

        <button type="submit" class="btn-submit">บันทึกข้อมูลการสมัคร</button>
      </form>
    </div>
  </main>
</body>
</html>