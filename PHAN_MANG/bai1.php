<?php
$daySo = "";
$tongDaySo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $daySo = isset($_POST["day_so"]) ? trim($_POST["day_so"]) : "";

    if ($daySo !== "") {
\        $mangSo = explode(",", $daySo);

        $tong = 0;
        $hopLe = true;

        
        for ($i = 0; $i < count($mangSo); $i++) {
            $mangSo[$i] = trim($mangSo[$i]);

            if (is_numeric($mangSo[$i])) {
                $tong += $mangSo[$i];
            } else {
                $hopLe = false;
                break;
            }
        }

        if ($hopLe) {
            $tongDaySo = $tong;
        } else {
            $tongDaySo = "Dữ liệu không hợp lệ";
        }
    } else {
        $tongDaySo = "Vui lòng nhập dãy số";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhập và tính trên dãy số</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 960px;
            margin: 12px auto;
        }

        .form-box {
            width: 100%;
            background: #d7ded8;
            border: 1px solid #c6cec8;
            box-sizing: border-box;
        }

        .title {
            background: #2f9da0;
            color: #ffffff;
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 10px 8px;
            line-height: 1.1;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
            border-bottom: 1px solid #5faeb0;
        }

        .content {
            padding: 10px 18px 18px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 14px;
        }

        .row label {
            width: 240px;
            font-size: 18px;
            color: #2b2b2b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            width: 460px;
            height: 42px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .note-mark {
            color: red;
            font-size: 28px;
            font-weight: bold;
            margin-left: 12px;
        }

        .btn-wrap {
            margin-left: 240px;
            margin-bottom: 14px;
        }

        .btn-wrap input[type="submit"] {
            width: 260px;
            height: 50px;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #f3ef9c;
            cursor: pointer;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }

        .result {
            background: #ccff99 !important;
            color: #cc3300;
            font-weight: bold;
        }

        .footer-note {
            margin-left: 145px;
            margin-top: 8px;
            font-size: 18px;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .footer-note .star {
            color: red;
            font-size: 22px;
            font-weight: bold;
            margin-right: 6px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmDaySo" method="post" action="" class="form-box">
            <div class="title">NHẬP VÀ TÍNH TRÊN DÃY SỐ</div>

            <div class="content">
                <div class="row">
                    <label for="day_so">Nhập dãy số:</label>
                    <input type="text" id="day_so" name="day_so"
                           value="<?php echo htmlspecialchars($daySo); ?>">
                    <span class="note-mark">(*)</span>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tổng dãy số">
                </div>

                <div class="row">
                    <label for="tong_day_so">Tổng dãy số:</label>
                    <input type="text" id="tong_day_so" class="result"
                           value="<?php echo htmlspecialchars($tongDaySo); ?>" readonly>
                </div>

                <div class="footer-note">
                    <span class="star">(*)</span>
                    Các số được nhập cách nhau bằng dấu ","
                </div>
            </div>
        </form>
    </div>
</body>
</html>