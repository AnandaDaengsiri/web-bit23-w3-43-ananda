<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>แก้ไขข้อมูลผู้เข้าพัก</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
}

.card{
    margin-top:50px;
    border:none;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.card-header{
    background:#ffc107;
    color:#000;
    text-align:center;
    font-weight:bold;
    border-radius:18px 18px 0 0 !important;
}

.form-control,
.form-select{
    border-radius:10px;
}

.preview{
    width:220px;
    height:140px;
    object-fit:cover;
    border-radius:12px;
    border:1px solid #ddd;
}

.btn{
    border-radius:10px;
}

</style>

</head>

<body>

<?php

$id = $_GET["id"];

include "action/connect.php";

$sql = "SELECT * FROM orders WHERE order_id='$id'";

$result = mysqli_query($con,$sql);

$order = mysqli_fetch_assoc($result);

$sql = "SELECT * FROM rooms";
$result = mysqli_query($con,$sql);

?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card">

<div class="card-header">

<h3>✏️ แก้ไขข้อมูลผู้เข้าพัก</h3>

</div>

<div class="card-body">

<form action="action/update_order.php" method="post">

<input
type="hidden"
name="order_id"
value="<?= $order["order_id"] ?>">

<div class="mb-3">

<label class="form-label">ชื่อผู้เข้าพัก</label>

<input
type="text"
name="name"
class="form-control"
value="<?= $order["name"] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">การชำระเงิน</label>

<input
type="text"
name="payment"
class="form-control"
value="<?= $order["payment"] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">ประเภทห้อง</label>

<input
type="text"
name="usage_type"
class="form-control"
value="<?= $order["usage_type"] ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">URL รูปภาพ</label>

<input
type="text"
name="image"
class="form-control"
value="<?= $order["image"] ?>">

</div>

<div class="mb-3 text-center">

<img
src="<?= $order["image"] ?>"
class="preview">

</div>

<div class="mb-4">

<label class="form-label">เลือกห้องพัก</label>

<select
name="room_id"
class="form-select">

<?php

foreach($result as $room){

?>

<option
value="<?= $room["room_id"] ?>"
<?= $room["room_id"]==$order["room_id"] ? "selected" : "" ?>>

<?= $room["room_id"] ?> - ราคา <?= number_format($room["price"]) ?> บาท

</option>

<?php

}

?>

</select>

</div>

<div class="d-flex justify-content-between">

<a href="manage_order.php" class="btn btn-secondary">
← กลับ
</a>

<button class="btn btn-warning">
💾 บันทึกการแก้ไข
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