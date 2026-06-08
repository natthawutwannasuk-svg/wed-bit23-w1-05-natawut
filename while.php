<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* ตั้งค่าพื้นฐานให้ดูโปร่งและสบายตา */
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #fcfbf9; /* สีพื้นหลังครีมสว่าง นุ่มตากว่าสีขาวล้วน */
            color: #333333;
            max-width: 480px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* ลิงก์ index สไตล์มินิมอล */
        a {
            color: #8c9a86;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 32px;
            transition: color 0.2s;
        }
        a:hover {
            color: #5b6955;
            text-decoration: underline;
        }

        /* จัดระเบียบฟอร์ม */
        form {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #eceae4;
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 15px;
            color: #4a4a4a;
            margin-bottom: 12px;
            font-weight: 500;
            line-height: 1.4;
        }

        /* ช่องกรอกตัวเลขเน้นเส้นขอบที่คมชัดแต่ละมุน */
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1ced4;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
            margin-bottom: 16px;
            outline: none;
            background-color: #faf9f6;
            transition: all 0.2s;
        }
        input[type="number"]:focus {
            border-color: #8c9a86;
            background-color: #ffffff;
        }

        /* ปุ่มกดสีเขียว Sage Green สไตล์พรีเมียมเรียบๆ */
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #8c9a86; /* สีหลักที่ดูน่าใช้ */
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #768470;
        }

        /* ส่วนแสดงผลลัพธ์สูตรคูณ */
        .result-box {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #eceae4;
        }

        h2 {
            font-size: 18px;
            font-weight: 600;
            color: #3b4537;
            margin-bottom: 16px;
            border-bottom: 1px dashed #eceae4;
            padding-bottom: 8px;
        }

        .multiplication-row {
            display: block;
            color: #555555;
            font-size: 15px;
            line-height: 2;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <a href="index.php">index</a>
    
    <form action="">
        <label for="num">เลขแม่สูตรคูณเพลินเพลงบรรเลงแล้วท่อง</label>
        <input type="number" name="num" id="num" required>
        <input type="submit" value="คำนวณสูตรคูณเพลินเพลงบรรเลงแล้วท่อง">
    </form>

    <?php
    if (isset($_GET["num"])) {
        $num = $_GET["num"];
        echo "<div class='result-box'>";
        echo "<h2>สูตรคูณแม่ " . htmlspecialchars($num) . "</h2>";

        $i = 1;                          
        while ($i <= 12) {               
            echo "<span class='multiplication-row'>"
                 . htmlspecialchars($num) . " x " . $i . " = " . ($num * $i)
                 . "</span>";
            $i++;                      
        }
        echo "</div>";
    }
    ?>
    
</body>
</html>