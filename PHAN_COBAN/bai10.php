<?php
$a = "";
$b = "";
$nghiem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = isset($_POST["he_so_a"]) ? trim($_POST["he_so_a"]) : "";
    $b = isset($_POST["he_so_b"]) ? trim($_POST["he_so_b"]) : "";

    if (is_numeric($a) && is_numeric($b)) {
        if ($a == 0) {
            if ($b == 0) {
                $nghiem = "Phương trình có vô số nghiệm";
            } else {
                $nghiem = "Phương trình vô nghiệm";
            }
        } else {
            $x = -$b / $a;

            if (floor($x) == $x) {
                $x = (int)$x;
            } else {
                $x = round($x, 2);
            }

            $nghiem = "x = " . $x;
        }
    } else {
        $nghiem = "Dữ liệu không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giải phương trình bậc nhất</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 880px;
            margin: 10px auto;
        }

        .form-box {
            width: 100%;
            background: #f5e8c9;
            border: 1px solid #ead7ab;
            box-sizing: border-box;
        }

        .title {
            background: #f2c766;
            color: #8b4a1f;
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 6px;
            line-height: 1.1;
            border-bottom: 1px solid #e4c684;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
        }

        .content {
            padding: 12px 18px 14px;
        }

        .equation-row {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
            font-size: 24px;
            color: #222222;
        }

        .equation-row .label {
            width: 290px;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .equation-row input[type="text"] {
            width: 110px;
            height: 40px;
            box-sizing: border-box;
            padding: 4px 6px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
            color: #cc3333;
            margin: 0 8px;
        }

        .result-row {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
        }

        .result-row label {
            width: 290px;
            font-size: 18px;
            color: #2b2b2b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .result-row input[type="text"] {
            width: 460px;
            height: 42px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #f4f3be;
            color: #cc3333;
        }

        .btn-wrap {
            text-align: center;
            margin-top: 8px;
        }

        .btn-wrap input[type="submit"] {
            min-width: 330px;
            height: 48px;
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
        <form name="frmGiaiPTBacNhat" method="post" action="" class="form-box">
            <div class="title">GIẢI PHƯƠNG TRÌNH BẬC NHẤT</div>

            <div class="content">
                <div class="equation-row">
                    <div class="label">Phương trình:</div>
                    <input type="text" name="he_so_a" value="<?php echo htmlspecialchars($a); ?>">
                    <span>x +</span>
                    <input type="text" name="he_so_b" value="<?php echo htmlspecialchars($b); ?>">
                    <span>= 0</span>
                </div>

                <div class="result-row">
                    <label for="nghiem">Nghiệm:</label>
                    <input type="text" id="nghiem" value="<?php echo htmlspecialchars($nghiem); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Giải phương trình">
                </div>
            </div>
        </form>
    </div>
</body>
</html>