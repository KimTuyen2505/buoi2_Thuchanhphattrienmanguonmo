<?php
$banKinh = "";
$dienTich = "";
$chuVi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $banKinh = isset($_POST["ban_kinh"]) ? trim($_POST["ban_kinh"]) : "";

    if (is_numeric($banKinh) && $banKinh >= 0) {
        $dienTich = pi() * $banKinh * $banKinh;
        $chuVi = 2 * pi() * $banKinh;

        
        $dienTich = round($dienTich);
        $chuVi = round($chuVi);
    } else {
        $dienTich = "Không hợp lệ";
        $chuVi = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diện tích và chu vi hình tròn</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 560px;
            margin: 30px auto;
        }

        .form-box {
            width: 100%;
            background: #f3e5c8;
            border: 1px solid #e6d3a8;
            box-sizing: border-box;
        }

        .title {
            background: #f2c765;
            color: #8b4513;
            text-align: center;
            font-size: 33px;
            font-weight: bold;
            font-style: italic;
            line-height: 1.15;
            padding: 10px 10px 8px;
            text-transform: uppercase;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Lucida Handwriting", cursive;
            letter-spacing: 1px;
            border-bottom: 1px solid #e0c07a;
        }

        .content {
            padding: 12px 14px 8px 12px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 195px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 18px;
            color: #2d2d2d;
        }

        .row input[type="text"] {
            width: 220px;
            height: 32px;
            padding: 4px 6px;
            box-sizing: border-box;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .row input.result {
            background: #f5cfd4;
        }

        .btn-wrap {
            text-align: center;
            margin-top: 4px;
        }

        .btn-wrap input[type="submit"] {
            min-width: 52px;
            height: 34px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #e6e6e6;
            cursor: pointer;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmHinhTron" method="post" action="" class="form-box">
            <div class="title">DIỆN TÍCH và CHU VI<br>HÌNH TRÒN</div>

            <div class="content">
                <div class="row">
                    <label for="ban_kinh">Bán kính:</label>
                    <input type="text" id="ban_kinh" name="ban_kinh"
                           value="<?php echo htmlspecialchars($banKinh); ?>">
                </div>

                <div class="row">
                    <label for="dien_tich">Diện tích:</label>
                    <input type="text" id="dien_tich" class="result"
                           value="<?php echo htmlspecialchars($dienTich); ?>" readonly>
                </div>

                <div class="row">
                    <label for="chu_vi">Chu vi:</label>
                    <input type="text" id="chu_vi" class="result"
                           value="<?php echo htmlspecialchars($chuVi); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tính">
                </div>
            </div>
        </form>
    </div>
</body>
</html>