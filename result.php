<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ผลการคำนวณ</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
   
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    background:white;
    width:450px;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

h1{
    color:#333;
    margin-bottom:20px;
}

.result{
    background:#f4f9ff;
    border-left:5px solid #43e97b;
    padding:15px;
    border-radius:10px;
    margin:20px 0;
    font-size:18px;
}

.area{
    color:#28a745;
    font-size:28px;
    font-weight:bold;
    margin-top:10px;
}

.btn{
    display:inline-block;
    padding:12px 25px;
    background:#43e97b;
    color:white;
    text-decoration:none;
    border-radius:10px;
    transition:.3s;
}

.btn:hover{
    background:#24c65a;
}
</style>

</head>
<body>

<div class="container">

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $base = $_POST['base'];
    $height = $_POST['height'];

    $area = ($base * $height)/2;
?>
    <h1>✅ ผลการคำนวณ</h1>

    <div class="result">
        <p>ฐาน = <?php echo $base; ?></p>
        <p>สูง = <?php echo $height; ?></p>

        <div class="area">
            <?php echo number_format($area,2); ?>
        </div>

        <p>ตารางหน่วย</p>
    </div>

<?php
}else{
    echo "<h1>ไม่พบข้อมูล</h1>";
}
?>

    <a href="index.php" class="btn">🔙 กลับหน้าหลัก</a>

</div>

</body>
</html>