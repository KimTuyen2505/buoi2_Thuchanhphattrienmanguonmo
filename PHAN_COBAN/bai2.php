<?php
$chieuDai = "";
$chieuRong = "";
$dienTich = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $chieuDai = isset($_POST["chieu_dai"]) ? trim($_POST["chieu_dai"]) : "";
    $chieuRong = isset($_POST["chieu_rong"]) ? trim($_POST["chieu_rong"]) : "";

    if (is_numeric($chieuDai) && is_numeric($chieuRong)) {
        $dienTich = $chieuDai * $chieuRong;
    } else {
        $dienTich = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diện tích hình chữ nhật</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 500px;
            margin: 60px auto;
        }

        .form-box {
            width: 100%;
            background: #f3e5c8;
            border: 1px solid #e4c68d;
            box-shadow: 0 0 0 1px #f6eddc inset;
        }

        .title {
            background: linear-gradient(to bottom, #f0d287, #e7bc5f);
            color: #a0522d;
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            font-style: italic;
            letter-spacing: 1px;
            padding: 10px 0 8px;
            text-transform: uppercase;

            /* Font giống kiểu trong hình nhất có thể */
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Lucida Handwriting", cursive;
            border-bottom: 1px solid #e0c07a;
        }

        .content {
            padding: 14px 18px 12px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 135px;
            font-size: 20px;
            color: #333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            width: 220px;
            height: 34px;
            padding: 4px 8px;
            font-size: 18px;
            border: 2px inset #d8d8d8;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
        }

        .row input.readonly {
            background: #f6cfd1;
        }

        .btn-wrap {
            text-align: center;
            margin-top: 4px;
        }

        .btn-wrap input[type="submit"] {
            min-width: 62px;
            height: 36px;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
            cursor: pointer;
            border: 2px outset #c0c0c0;
            background: #e6e6e6;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #c0c0c0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form method="post" action="" class="form-box">
            <div class="title">DIỆN TÍCH HÌNH CHỮ NHẬT</div>

            <div class="content">
                <div class="row">
                    <label for="chieu_dai">Chiều dài:</label>
                    <input type="text" id="chieu_dai" name="chieu_dai"
                           value="<?php echo htmlspecialchars($chieuDai); ?>">
                </div>

                <div class="row">
                    <label for="chieu_rong">Chiều rộng:</label>
                    <input type="text" id="chieu_rong" name="chieu_rong"
                           value="<?php echo htmlspecialchars($chieuRong); ?>">
                </div>

                <div class="row">
                    <label for="dien_tich">Diện tích:</label>
                    <input type="text" id="dien_tich" class="readonly"
                           value="<?php echo htmlspecialchars($dienTich); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tính">
                </div>
            </div>
        </form>
    </div>
</body>
</html>