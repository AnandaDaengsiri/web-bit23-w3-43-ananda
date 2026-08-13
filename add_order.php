<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>เพิ่มรายการจอง</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    margin-top:50px;
    border:none;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.card-header{
    background:#0d6efd;
    color:white;
    border-radius:18px 18px 0 0 !important;
    text-align:center;
}

.form-control,
.form-select{
    border-radius:10px;
}

.btn{
    border-radius:10px;
}

</style>

</head>
<body>

<?php

include "action/connect.php";

$sql = "SELECT * FROM rooms";
$result = mysqli_query($con,$sql);

?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card">

<div class="card-header">
<h3>🛎️ เพิ่มรายการจองห้องพัก</h3>
</div>

<div class="card-body">

<form action="action/insert_order.php" method="post">

<div class="mb-3">
<label class="form-label">ชื่อผู้เข้าพัก</label>
<input
type="text"
name="name"
class="form-control"
placeholder="กรอกชื่อผู้เข้าพัก"
required>
</div>

<div class="mb-3">
<label class="form-label">การชำระเงิน</label>
<input
type="text"
name="payment"
class="form-control"
placeholder="เช่น เงินสด / โอน / บัตรเครดิต"
required>
</div>

<div class="mb-3">
<label class="form-label">ประเภทห้อง</label>
<input
type="text"
name="usage_type"
class="form-control"
placeholder="เช่น Deluxe / VIP"
required>
</div>

<div class="mb-3">
<label class="form-label">รูปภาพ (URL)</label>
<input
type="text"
name="image"
class="form-control"
placeholder="https://example.com/image.jpg">
</div>

<div class="mb-4">

<label class="form-label">เลือกห้องพัก</label>

<select name="room_id" class="form-select">

<?php
foreach($result as $room){
?>

<option value="<?= $room["room_id"] ?>">
<?= $room["room_id"] ?> - ราคา <?= number_format($room["price"]) ?> บาท
</option>

<?php
}
?>

</select>

</div>

<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">
← กลับ
</a>

<button type="submit" class="btn btn-primary">
💾 บันทึกข้อมูล
</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<!-- ส่วนเนื้อหาหลัก -->
    <main style="flex: 1; padding: 20px;">
        <h1>ยินดีต้อนรับสู่เว็บไซต์</h1>
        <p>นี่คือเนื้อหาหลักของหน้าเว็บ...</p>
    </main>

    <!-- ดึงไฟล์ Footer มาแสดงผลตรงนี้ -->
    <?php include 'footer.php'; ?>

</body>
</html>