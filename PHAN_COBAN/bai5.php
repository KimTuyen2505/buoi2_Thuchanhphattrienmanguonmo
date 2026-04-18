<?php
$canhA = "";
$canhB = "";
$canhHuyen = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $canhA = isset($_POST["canh_a"]) ? trim($_POST["canh_a"]) : "";
    $canhB = isset($_POST["canh_b"]) ? trim($_POST["canh_b"]) : "";

    if (is_numeric($canhA) && is_numeric($canhB) && $canhA >= 0 && $canhB >= 0) {
        $canhHuyen = sqrt(($canhA * $canhA) + ($canhB * $canhB));

        
        if (floor($canhHuyen) == $canhHuyen) {
            $canhHuyen = (int)$canhHuyen;
        } else {
            $canhHuyen = round($canhHuyen, 2);
        }
    } else {
        $canhHuyen = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cạnh huyền tam giác vuông</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 540px;
            margin: 10px auto;
        }

        .form-box {
            width: 100%;
            background: #f4e7c8;
            border: 1px solid #ead7ab;
            box-sizing: border-box;
        }

        .title {
            background: #f2c766;
            color: #8b4a1f;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 10px 6px;
            line-height: 1.1;
            border-bottom: 1px solid #e4c684;
            font-family: Arial, Helvetica, sans-serif;
            letter-spacing: 1px;
        }

        .content {
            padding: 12px 14px 10px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 190px;
            font-size: 18px;
            color: #2b2b2b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            width: 225px;
            height: 31px;
            box-sizing: border-box;
            padding: 4px 6px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .row input.result {
            background: #f6cfd3;
        }

        .btn-wrap {
            text-align: center;
            margin-top: 2px;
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
        <form name="frmCanhHuyen" method="post" action="" class="form-box">
            <div class="title">CẠNH HUYỀN TAM GIÁC VUÔNG</div>

            <div class="content">
                <div class="row">
                    <label for="canh_a">Cạnh A:</label>
                    <input type="text" id="canh_a" name="canh_a"
                           value="<?php echo htmlspecialchars($canhA); ?>">
                </div>

                <div class="row">
                    <label for="canh_b">Cạnh B:</label>
                    <input type="text" id="canh_b" name="canh_b"
                           value="<?php echo htmlspecialchars($canhB); ?>">
                </div>

                <div class="row">
                    <label for="canh_huyen">Cạnh huyền:</label>
                    <input type="text" id="canh_huyen" class="result"
                           value="<?php echo htmlspecialchars($canhHuyen); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tính">
                </div>
            </div>
        </form>
    </div>
</body>
</html>