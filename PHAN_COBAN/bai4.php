<?php
$tenChuHo = "";
$chiSoCu = "";
$chiSoMoi = "";
$donGia = "2000";
$soTienThanhToan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenChuHo = isset($_POST["ten_chu_ho"]) ? trim($_POST["ten_chu_ho"]) : "";
    $chiSoCu = isset($_POST["chi_so_cu"]) ? trim($_POST["chi_so_cu"]) : "";
    $chiSoMoi = isset($_POST["chi_so_moi"]) ? trim($_POST["chi_so_moi"]) : "";
    $donGia = isset($_POST["don_gia"]) ? trim($_POST["don_gia"]) : "2000";

    if (
        is_numeric($chiSoCu) &&
        is_numeric($chiSoMoi) &&
        is_numeric($donGia) &&
        $chiSoCu >= 0 &&
        $chiSoMoi >= 0 &&
        $donGia >= 0 &&
        $chiSoMoi >= $chiSoCu
    ) {
        $soTienThanhToan = ($chiSoMoi - $chiSoCu) * $donGia;
    } else {
        $soTienThanhToan = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán tiền điện</title>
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
            padding: 8px 12px 6px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 210px;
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

        .row .unit {
            width: 70px;
            margin-left: 8px;
            font-size: 16px;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input.result {
            background: #f6cfd3;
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
        <form name="frmTienDien" method="post" action="" class="form-box">
            <div class="title">THANH TOÁN TIỀN ĐIỆN</div>

            <div class="content">
                <div class="row">
                    <label for="ten_chu_ho">Tên chủ hộ:</label>
                    <input type="text" id="ten_chu_ho" name="ten_chu_ho"
                           value="<?php echo htmlspecialchars($tenChuHo); ?>">
                    <span class="unit"></span>
                </div>

                <div class="row">
                    <label for="chi_so_cu">Chỉ số cũ:</label>
                    <input type="text" id="chi_so_cu" name="chi_so_cu"
                           value="<?php echo htmlspecialchars($chiSoCu); ?>">
                    <span class="unit">(Kw)</span>
                </div>

                <div class="row">
                    <label for="chi_so_moi">Chỉ số mới:</label>
                    <input type="text" id="chi_so_moi" name="chi_so_moi"
                           value="<?php echo htmlspecialchars($chiSoMoi); ?>">
                    <span class="unit">(Kw)</span>
                </div>

                <div class="row">
                    <label for="don_gia">Đơn giá:</label>
                    <input type="text" id="don_gia" name="don_gia"
                           value="<?php echo htmlspecialchars($donGia); ?>">
                    <span class="unit">(VNĐ)</span>
                </div>

                <div class="row">
                    <label for="so_tien_thanh_toan">Số tiền thanh toán:</label>
                    <input type="text" id="so_tien_thanh_toan" class="result"
                           value="<?php echo htmlspecialchars($soTienThanhToan); ?>" readonly>
                    <span class="unit">(VNĐ)</span>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tính">
                </div>
            </div>
        </form>
    </div>
</body>
</html>