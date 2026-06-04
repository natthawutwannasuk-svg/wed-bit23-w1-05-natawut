<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php
            echo " <h1 style='color:green'> W1-nattawut wannasuk-Bit2/3-No.05 </h1>";
        ?>

        <form action="">
            <label for="">เลขแม่สูตรคูณเพลินเพลงบรรเลงแล้วท่อง</label> <br>
            <input type="number" name="num" id="">

            <input type="submit" value="คำนวณสูตรคูณเพลินเพลงบรรเลงแล้วท่อง">
        </form>

        <?php
            if(isset($_GET["num"])){
               $num = $_GET["num"]; 

               echo"<h2>สูตรคุณเพลินเพลงบรรเลงแล้วท่องแม่ ".$num."</h2>" ;  
               
               for($i=1; $i<=12; $i++){
                echo $i. "<br>";
               }
            }
        ?>

</body>
</html>