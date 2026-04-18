<?php
$soA = "";
$soB = "";
$soLonHon = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $soA = isset($_POST["so_a"]) ? trim($_POST["so_a"]) : "";
    $soB = isset($_POST["so_b"]) ? trim($_POST["so_b"]) : "";

    if (is_numeric($soA) && is_numeric($soB)) {
        if ($soA > $soB) {
            $soLonHon = $soA;
        } elseif ($soB > $soA) {
            $soLonHon = $soB;
        } else {
            $soLonHon = $soA; 
        }
    } else {
        $soLonHon = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm số lớn hơn</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 500px;
            margin: 14px auto;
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
            font-size: 30px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 6px;
            line-height: 1.1;
            border-bottom: 1px solid #e4c684;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Lucida Handwriting", cursive;
        }

        .content {
            padding: 10px 14px 8px;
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
            width: 220px;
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
        <form name="frmTimSoLonHon" method="post" action="" class="form-box">
            <div class="title">TÌM SỐ LỚN HƠN</div>

            <div class="content">
                <div class="row">
                    <label for="so_a">Số A:</label>
                    <input type="text" id="so_a" name="so_a"
                           value="<?php echo htmlspecialchars($soA); ?>">
                </div>

                <div class="row">
                    <label for="so_b">Số B:</label>
                    <input type="text" id="so_b" name="so_b"
                           value="<?php echo htmlspecialchars($soB); ?>">
                </div>

                <div class="row">
                    <label for="so_lon_hon">Số lớn hơn:</label>
                    <input type="text" id="so_lon_hon" class="result"
                           value="<?php echo htmlspecialchars($soLonHon); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tìm">
                </div>
            </div>
        </form>
    </div>
</body>
</html>