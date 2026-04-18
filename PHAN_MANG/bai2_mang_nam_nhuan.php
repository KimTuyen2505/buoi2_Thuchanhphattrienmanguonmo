<?php
$nam = "";
$ketQua = "";

function nam_nhuan($nam)
{
    if (($nam % 400 == 0) || (($nam % 4 == 0) && ($nam % 100 != 0))) {
        return 1;
    }
    return 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nam = isset($_POST["nam"]) ? trim($_POST["nam"]) : "";

    if (is_numeric($nam) && $nam >= 0) {
        $kq = "";

        
        foreach (range(2000, (int)$nam) as $year) {
            if (nam_nhuan($year)) {
                $kq .= $year . " ";
            }
        }

        $kq = trim($kq);

        if ($kq != "") {
            $ketQua = $kq . " là năm nhuận";
        } else {
            $ketQua = "Không có năm nhuận";
        }
    } else {
        $ketQua = "Dữ liệu không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm năm nhuận</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 620px;
            margin: 8px auto;
        }

        .form-box {
            width: 100%;
            background: #b9e3fb;
            border: 1px solid #9fcfe9;
            box-sizing: border-box;
        }

        .title {
            background: #005fc7;
            color: #ffffff;
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 6px;
            line-height: 1.1;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
            border-bottom: 1px solid #2f7fd3;
        }

        .content {
            padding: 12px 20px 16px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 14px;
        }

        .row label {
            width: 110px;
            font-size: 18px;
            color: #2b2b2b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            width: 260px;
            height: 42px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .result-box {
            background: #fff9cc;
            min-height: 64px;
            line-height: 1.45;
            text-align: center;
            font-size: 18px;
            color: #333333;
            padding: 10px 12px;
            box-sizing: border-box;
            margin-bottom: 14px;
            word-wrap: break-word;
        }

        .btn-wrap {
            text-align: center;
        }

        .btn-wrap input[type="submit"] {
            width: 280px;
            height: 48px;
            font-size: 18px;
            color: #cc3366;
            font-weight: bold;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #67c2f3;
            cursor: pointer;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmNamNhuan" method="post" action="" class="form-box">
            <div class="title">TÌM NĂM NHUẬN</div>

            <div class="content">
                <div class="row">
                    <label for="nam">Năm:</label>
                    <input type="text" id="nam" name="nam"
                           value="<?php echo htmlspecialchars($nam); ?>">
                </div>

                <div class="result-box">
                    <?php echo htmlspecialchars($ketQua); ?>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tìm năm nhuận">
                </div>
            </div>
        </form>
    </div>
</body>
</html>