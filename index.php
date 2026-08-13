<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ระบบจัดการการจองห้องพัก</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#eef2f7;
}

.header{
    background:linear-gradient(90deg,#0d6efd,#4dabf7);
    color:white;
    padding:20px;
    margin-bottom:30px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
}

.table th{
    background:#0d6efd;
    color:white;
    text-align:center;
}

.table td{
    vertical-align:middle;
    text-align:center;
}

.table img{
    width:140px;
    height:90px;
    object-fit:cover;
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

$sql="SELECT * FROM orders";

$result=mysqli_query($con,$sql);

?>

<div class="header">

<div class="container d-flex justify-content-between align-items-center">

<div>
<h2>🏨 ระบบจองห้องพัก</h2>
<p class="mb-0">รายการผู้เข้าพักทั้งหมด</p>
</div>

<a href="manage_order.php" class="btn btn-light fw-bold">
⚙ จัดการข้อมูล
</a>

</div>

</div>

<div class="container">

<div class="card">

<div class="card-body">

<table class="table table-hover table-bordered">

<thead>

<tr>

<th>รหัสรายการ</th>

<th>ชื่อผู้เข้าพัก</th>

<th>การชำระเงิน</th>

<th>ประเภทห้อง</th>

<th>ห้องพัก</th>

<th>รูปภาพ</th>

</tr>

</thead>

<tbody>

<?php
foreach($result as $order){
?>

<tr>

<td><?= $order["order_id"] ?></td>

<td><?= $order["name"] ?></td>

<td>

<?php

if($order["payment"]=="ชำระแล้ว"){

echo '<span class="badge bg-success">ชำระแล้ว</span>';

}else{

echo '<span class="badge bg-warning text-dark">'.$order["payment"].'</span>';

}

?>

</td>

<td><?= $order["usage_type"] ?></td>

<td><?= $order["room_id"] ?></td>

<td>

<img src="<?= $order["image"] ?>">

</td>

</tr>

<?php
}
?>

</tbody>

</table>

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