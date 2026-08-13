<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>รายการการจอง</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
}

.container-box{
    margin-top:40px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.table img{
    width:120px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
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

.btn{
    border-radius:10px;
}
</style>

</head>
<body>

<?php
include "action/connect.php";
$sql = "SELECT * FROM orders";
$result = mysqli_query($con, $sql);
?>

<div class="container container-box">

    <a href="index.php" class="btn btn-outline-primary">
    ← กลับสู่หน้าหลัก
</a>

    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">📋 รายการจองห้องพัก</h3>

            <a href="add_order.php" class="btn btn-light">
                + เพิ่มรายการ
            </a>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>รหัสรายการ</th>
                        <th>ชื่อผู้เข้าพัก</th>
                        <th>ชำระเงิน</th>
                        <th>ประเภท</th>
                        <th>ห้อง</th>
                        <th>ภาพ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($result as $order){ ?>

                    <tr>
                        <td><?= $order["order_id"] ?></td>

                        <td><?= $order["name"] ?></td>

                        <td><?= $order["payment"] ?></td>

                        <td><?= $order["usage_type"] ?></td>

                        <td><?= $order["room_id"] ?></td>

                        <td>
                            <img src="<?= $order["image"] ?>">
                        </td>

                        <td>

                            <a href="edit_order.php?id=<?= $order["order_id"] ?>"
                            class="btn btn-warning btn-sm">
                                ✏️ แก้ไข
                            </a>

                            <a href="action/delete_order.php?id=<?= $order["order_id"] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('ต้องการลบข้อมูลนี้หรือไม่ ?')">
                                🗑 ลบ
                            </a>

                        </td>

                    </tr>

                <?php } ?>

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