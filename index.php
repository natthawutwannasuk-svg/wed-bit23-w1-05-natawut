<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #fcfbf9; 
            color: #333333;
            max-width: 480px;
            margin: 0 auto;
            padding: 40px 24px;
        }

      
        h1.profile-title {
            font-size: 16px;
            font-weight: 600;
            color: #5b6955; 
            margin-bottom: 8px;
            line-height: 1.4;
        }

      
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

       
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #8c9a86;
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

        
        .result-box {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #eceae4;
        }

        h2 {
            font-size: 17px;
            font-weight: 600;
            color: #3b4537;
            margin-bottom: 16px;
            border-bottom: 1px dashed #eceae4;
            padding-bottom: 8px;
            line-height: 1.4;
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

        <?php
            
            echo "<h1 class='profile-title'>W1-nattawut wannasuk-Bit2/3-No.05</h1>";
        ?>

        <a href="while.php">while</a>

        <form action="">
            <label for="num">เลขแม่สูตรคูณเพลินเพลงบรรเลงแล้วท่อง</label>
            <input type="number" name="num" id="num" required>
            <input type="submit" value="คำนวณสูตรคูณเพลินเพลงบรรเลงแล้วท่อง">
        </form>

        <?php
            if(isset($_GET["num"])){
               $num = $_GET["num"]; 

               echo "<div class='result-box'>";
               echo "<h2>สูตรคุณเพลินเพลงบรรเลงแล้วท่องแม่ ".$num."</h2>" ;  
               
               for($i=1; $i<=12; $i++){
                
                   echo "<span class='multiplication-row'>" . htmlspecialchars($num) . " x ". $i . " = ". ($num * $i) . "</span>";
               }
               echo "</div>";
            }
        ?>

</body>
</html>