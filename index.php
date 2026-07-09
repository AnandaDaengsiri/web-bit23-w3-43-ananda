<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการจองห้องพัก</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
            padding:40px;
        }

        .container{
            max-width:1200px;
            margin:auto;
        }

        h1{
            text-align:center;
            margin-bottom:30px;
            color:#2c3e50;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,.15);
        }

        thead{
            background:#3498db;
            color:white;
        }

        thead th{
            padding:15px;
        }

        tbody td{
            padding:15px;
            text-align:center;
            border-bottom:1px solid #eee;
        }

        tbody tr:hover{
            background:#f8f9fa;
            transition:.3s;
        }

        img{
            width:150px;
            height:100px;
            object-fit:cover;
            border-radius:10px;
            box-shadow:0 3px 8px rgba(0,0,0,.2);
        }

        .badge{
            background:#27ae60;
            color:white;
            padding:5px 12px;
            border-radius:20px;
            font-size:14px;
        }

        @media(max-width:768px){

            body{
                padding:15px;
            }

            table{
                font-size:13px;
            }

            img{
                width:100px;
                height:70px;
            }

        }

    </style>

</head>
<body>

<a href="room.php">หน้าroom</a>

<?php

include "action/connect.php";

$sql = "SELECT * FROM orders";
$result = mysqli_query($con,$sql);

?>

<div class="container">

<h1>🏨 รายการจองห้องพัก</h1>

<table>

    <thead>
        <tr>
            <th>รหัสรายการ</th>
            <th>ชื่อผู้เข้าพัก</th>
            <th>ชำระเงิน</th>
            <th>ประเภทห้อง</th>
            <th>เลขห้อง</th>
            <th>รูปภาพ</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($result as $order){ ?>

        <tr>

            <td><?= $order["order_id"] ?></td>

            <td><?= $order["name"] ?></td>

            <td>
                <span class="badge">
                    <?= $order["payment"] ?>
                </span>
            </td>

            <td><?= $order["usage_type"] ?></td>

            <td><?= $order["room_id"] ?></td>

            <td>
                <img src="<?= $order["image"] ?>">
            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</body>
</html>