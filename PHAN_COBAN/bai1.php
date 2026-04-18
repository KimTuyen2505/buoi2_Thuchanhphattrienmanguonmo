<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>IN LỜI CHÀO</title>
    <style>
        body{
            font-family: Tahoma;
        }
        #khung{
            width: 360px;
            margin: 10px auto;
            background: #c7ecec;
        }
        #tieude{
            background: #0a9a9a;
            color: white;
            text-align: center;
            font-size: 27px;
            font-weight: bold;
            padding: 5px 0;
        }
        #noidung{
            padding: 8px 10px 14px 10px;
            min-height: 95px;
            font-size: 16px;
        }
        #txtTen{
            width: 210px;
            height: 20px;
            font-size: 16px;
            font-family: Tahoma;
        }
        #kq{
            text-align: center;
            margin-top: 14px;
            margin-bottom: 14px;
            font-size: 16px;
        }
        #nut{
            text-align: center;
        }
        #nut input{
            font-family: Tahoma;
            font-size: 16px;
            padding: 2px 8px;
        }
    </style>
</head>
<body>

<?php
    $ten = "";
    $loichao = "";

    if(isset($_POST["btnChao"]))
    {
        $ten = $_POST["ten"];
        $loichao = "Chào bạn, " . $ten;
    }
?>

<form method="post" action="">
    <div id="khung">
        <div id="tieude">IN LỜI CHÀO</div>

        <div id="noidung">
            Họ tên của bạn
            <input type="text" name="ten" id="txtTen" value="<?php echo $ten; ?>">

            <div id="kq"><?php echo $loichao; ?></div>

            <div id="nut">
                <input type="submit" name="btnChao" value="Chào">
            </div>
        </div>
    </div>
</form>

</body>
</html>