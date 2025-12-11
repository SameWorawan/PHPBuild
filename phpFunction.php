<?php
// ฟังก์ชันส่วนล่าง
function sum($num1, $num2) {
    return $num1 + $num2;
}

function add_five($num){
    $value = $num + 5;
    echo "<span class='highlight'>ค่าภายในฟังก์ชัน add_five() คือ $value</span><br>";
}

function sumListofNumbers(...$x){
    $n = 0;
    foreach($x as $value){
        $n += $value;
    }
    return $n;
}

function myFamily($lastName, ...$firstNames){
    foreach($firstNames as $name){
        echo "<span class='highlight'>สวัสดี คุณ $name $lastName</span><br>";
    }
}

function thai_date($strDate="now"){
    $strYear = date("Y", strtotime($strDate)) + 543;
    $strMonth = date("n", strtotime($strDate));
    $strDay = date("j", strtotime($strDate));

    $thaiMonthNames = [
        "", "มกราคม","กุมภาพันธ์","มีนาคม","เมษายน","พฤษภาคม","มิถุนายน",
        "กรกฎาคม","สิงหาคม","กันยายน","ตุลาคม","พฤศจิกายน","ธันวาคม"
    ];

    $strMonthThai = $thaiMonthNames[$strMonth];
    return "$strDay $strMonthThai พ.ศ. $strYear";
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การใช้ User-define Function (ฟังก์ชันที่สร้างขึ้นเอง)</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap');

        body {
            font-family: "Kanit", sans-serif;
            background: #0d0d0d;
            color: #e0e0e0;
            padding: 20px;
            line-height: 1.9;
        }

        h1 {
            text-align: center;
            color: #00eaff;
            padding: 20px;
            border-radius: 12px;
            text-shadow: 0 0 10px #00eaff;
            border: 2px solid #00eaff55;
            background: #111;
        }

        h2 {
            color: #00c853;
            margin-top: 30px;
            border-left: 5px solid #00c853;
            padding-left: 12px;
        }

        .box {
            background: #1a1a1a;
            padding: 20px;
            margin-top: 15px;
            border-radius: 12px;
            border: 1px solid #333;
            box-shadow: 0 0 10px #000;
        }

        .highlight {
            color: #00eaff;
            font-weight: bold;
            text-shadow: 0 0 8px #00eaff;
        }

        footer {
            margin-top: 40px;
            padding: 18px;
            text-align: center;
            background: #111;
            border-radius: 10px;
            color: #00eaff;
            border: 1px solid #00eaff55;
            text-shadow: 0 0 8px #00eaff;
        }
    </style>
</head>
<body>

    <h1>การใช้ User-define Function<br>ฟังก์ชันที่สร้างขึ้นเอง</h1>

    <div class="box">
        <h2>ตัวอย่างฟังก์ชัน sum()</h2>
        <?php
            echo "ผลบวกของ 10 กับ 20 คือ <span class='highlight'>" . sum(10, 20) . "</span><br>";
            echo "ผลบวกของ 15 กับ 25 คือ <span class='highlight'>" . sum(15, 25) . "</span><br>";

            $a = 30; 
            $b = 45;
            echo "ผลบวกของ $a กับ $b คือ <span class='highlight'>" . sum($a, $b) . "</span><br>";
        ?>
    </div>

    <div class="box">
        <h2>ตัวอย่างฟังก์ชัน add_five()</h2>
        <?php
            $num = 50;
            echo "ค่าของ num ก่อนเรียกใช้ add_five() คือ $num<br>";
            add_five($num);
            echo "ค่าของ num หลังเรียกใช้ add_five() คือ $num<br>";
        ?>
    </div>

    <div class="box">
        <h2>ฟังก์ชันที่ส่งค่าหลายตัว (...$x)</h2>
        <?php
            echo "ผลบวกของตัวเลข 5,10,15 คือ <span class='highlight'>" . sumListofNumbers(5,10,15) . "</span><br>";
            echo "ผลบวกของตัวเลข 1 ถึง 10 คือ <span class='highlight'>" 
                . sumListofNumbers(1,2,3,4,5,6,7,8,9,10) . "</span><br>";
        ?>
    </div>

    <div class="box">
        <h2>ฟังก์ชัน myFamily()</h2>
        <?php
            myFamily("ไชยเวช", "กฤษณเทพ", "วรฤทธิ์", "วรวรรดิ์", "ภูธเรศ");
        ?>
    </div>

    <div class="box">
        <h2>ฟังก์ชันที่มีพารามิเตอร์ค่าเริ่มต้น (Default Parameter)</h2>
        <?php
            echo "<span class='highlight'>" . thai_date("2025-12-11") . "</span><br>";
            echo "<span class='highlight'>" . thai_date() . "</span>";
        ?>
    </div>

    <footer>
        PHP User-defined Function Example © 2024 <br>
        สร้างโดย: "Worawan Phanchanghan"
    </footer>

</body>
</html>
