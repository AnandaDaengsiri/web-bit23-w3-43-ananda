<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลห้องพัก</title>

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
            max-width:1000px;
            margin:auto;
        }

        h1{
            text-align:center;
            color:#2c3e50;
            margin-bottom:30px;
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

        th,td{
            padding:15px;
            text-align:center;
        }

        tbody tr{
            border-bottom:1px solid #eee;
        }

        tbody tr:hover{
            background:#f8f9fa;
            transition:.3s;
        }

        .yes{
            background:#27ae60;
            color:white;
            padding:5px 10px;
            border-radius:20px;
        }

        .no{
            background:#e74c3c;
            color:white;
            padding:5px 10px;
            border-radius:20px;
        }

        .price{
            color:#e67e22;
            font-weight:bold;
            font-size:18px;
        }

        @media(max-width:768px){

            body{
                padding:15px;
            }

            table{
                font-size:13px;
            }

        }

    </style>

</head>
<body>

<a href="index.php">กลับหน้าหลัก</a>

<?php

include "action/connect.php";

$sql = "SELECT * FROM rooms";
$result = mysqli_query($con,$sql);

?>

<div class="container">

<h1>🏨 ข้อมูลห้องพัก</h1>

<table>

    <thead>
        <tr>
            <th>เลขห้อง</th>
            <th>สูบบุหรี่</th>
            <th>อ่างอาบน้ำ</th>
            <th>ราคา / คืน</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($result as $rooms){ ?>

        <tr>

            <td><?= $rooms["room_id"] ?></td>

            <td>
                <?php
                    if($rooms["smoke"]=="yes"){
                        echo '<span class="yes">✔ ได้</span>';
                    }else{
                        echo '<span class="no">✘ ไม่ได้</span>';
                    }
                ?>
            </td>

            <td>
            
                    <?= ($rooms["bathhub"]) ?>

            </td>

            <td class="price">
                <?= number_format($rooms["price"]) ?> บาท
            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>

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
