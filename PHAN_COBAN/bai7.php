<?php
$gioNhap = "";
$cauChao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gioNhap = isset($_POST["gio"]) ? trim($_POST["gio"]) : "";

    if ($gioNhap !== "") {
        
        $mangGio = explode(":", $gioNhap);
        $gio = $mangGio[0];

        if (is_numeric($gio)) {
            $gio = (int)$gio;

            if ($gio >= 0 && $gio <= 23) {
                if ($gio >= 0 && $gio < 13) {
                    $cauChao = "Chào buổi sáng!";
                } elseif ($gio >= 13 && $gio <= 18) {
                    $cauChao = "Chào buổi chiều!";
                } else {
                    $cauChao = "Chào buổi tối!";
                }
            } else {
                $cauChao = "Giờ phải từ 0 đến 23";
            }
        } else {
            $cauChao = "Dữ liệu không hợp lệ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào theo giờ</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 410px;
            margin: 8px auto;
            border: 1px solid #c9d8e8;
        }

        .title {
            background: #99c2eb;
            color: #0000cc;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 0 3px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .content {
            background: #cfeeee;
            min-height: 110px;
            padding: 14px 18px 10px;
            box-sizing: border-box;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 14px;
        }

        .row label {
            width: 120px;
            font-size: 18px;
            color: #333333;
        }

        .row input[type="text"] {
            width: 180px;
            height: 31px;
            box-sizing: border-box;
            padding: 4px 6px;
            font-size: 17px;
            border: 2px inset #d8d8d8;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .message {
            text-align: center;
            font-size: 18px;
            color: #333333;
            min-height: 28px;
            line-height: 28px;
            margin-top: 2px;
        }

        .footer {
            background: #99c2eb;
            text-align: center;
            padding: 8px 0 10px;
        }

        .footer input[type="submit"] {
            min-width: 68px;
            height: 34px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #e6e6e6;
            cursor: pointer;
        }

        .footer input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmChaoTheoGio" method="post" action="">
            <div class="title">CHÀO THEO GIỜ</div>

            <div class="content">
                <div class="row">
                    <label for="gio">Nhập giờ:</label>
                    <input type="text" id="gio" name="gio"
                           value="<?php echo htmlspecialchars($gioNhap); ?>">
                </div>

                <div class="message">
                    <?php echo htmlspecialchars($cauChao); ?>
                </div>
            </div>

            <div class="footer">
                <input type="submit" value="Chào">
            </div>
        </form>
    </div>
</body>
</html>