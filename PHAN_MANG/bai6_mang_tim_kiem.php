<?php
$nhapMang = "";
$soCanTim = "";
$mangKetQua = "";
$ketQuaTimKiem = "";

function tim_kiem($mang, $gia_tri)
{
    for ($i = 0; $i < count($mang); $i++) {
        if ($mang[$i] == $gia_tri) {
            return $i;
        }
    }
    return -1;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nhapMang = isset($_POST["nhap_mang"]) ? trim($_POST["nhap_mang"]) : "";
    $soCanTim = isset($_POST["so_can_tim"]) ? trim($_POST["so_can_tim"]) : "";

    if ($nhapMang != "" && $soCanTim != "") {
        $mangTam = explode(",", $nhapMang);
        $mang = array();
        $hopLe = true;

        for ($i = 0; $i < count($mangTam); $i++) {
            $phanTu = trim($mangTam[$i]);

            if (is_numeric($phanTu)) {
                $mang[] = $phanTu;
            } else {
                $hopLe = false;
                break;
            }
        }

        if ($hopLe && is_numeric($soCanTim)) {
            $mangKetQua = implode(", ", $mang);
            $viTri = tim_kiem($mang, $soCanTim);

            if ($viTri != -1) {
                $ketQuaTimKiem = "Tìm thấy " . $soCanTim . " tại vị trí thứ " . ($viTri + 1) . " của mảng";
            } else {
                $ketQuaTimKiem = "Không tìm thấy " . $soCanTim . " trong mảng";
            }
        } else {
            $mangKetQua = "Dữ liệu không hợp lệ";
            $ketQuaTimKiem = "Dữ liệu không hợp lệ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 820px;
            margin: 10px auto;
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
            padding: 8px 10px 6px;
            line-height: 1.1;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
            border-bottom: 1px solid #5faeb0;
        }

        .content {
            padding: 10px 18px 0;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 230px;
            font-size: 18px;
            color: #2b2b2b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            height: 38px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .row .input-mang {
            width: 470px;
        }

        .row .input-so {
            width: 130px;
        }

        .row .result-mang {
            width: 470px;
            background: #ffffff;
        }

        .row .result-kq {
            width: 470px;
            background: #c9f5ff;
            color: #cc3333;
        }

        .btn-wrap {
            margin-left: 230px;
            margin-bottom: 14px;
        }

        .btn-wrap input[type="submit"] {
            width: 140px;
            height: 42px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #d8efff;
            cursor: pointer;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }

        .footer-note {
            margin-top: 8px;
            background: #8fe6ee;
            text-align: center;
            padding: 10px 8px;
            font-size: 17px;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmTimKiemMang" method="post" action="" class="form-box">
            <div class="title">TÌM KIẾM</div>

            <div class="content">
                <div class="row">
                    <label for="nhap_mang">Nhập mảng:</label>
                    <input type="text" id="nhap_mang" name="nhap_mang" class="input-mang"
                           value="<?php echo htmlspecialchars($nhapMang); ?>">
                </div>

                <div class="row">
                    <label for="so_can_tim">Nhập số cần tìm:</label>
                    <input type="text" id="so_can_tim" name="so_can_tim" class="input-so"
                           value="<?php echo htmlspecialchars($soCanTim); ?>">
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Tìm kiếm">
                </div>

                <div class="row">
                    <label for="mang_ket_qua">Mảng:</label>
                    <input type="text" id="mang_ket_qua" class="result-mang"
                           value="<?php echo htmlspecialchars($mangKetQua); ?>" readonly>
                </div>

                <div class="row">
                    <label for="ket_qua_tim_kiem">Kết quả tìm kiếm:</label>
                    <input type="text" id="ket_qua_tim_kiem" class="result-kq"
                           value="<?php echo htmlspecialchars($ketQuaTimKiem); ?>" readonly>
                </div>
            </div>

            <div class="footer-note">
                (Các phần tử trong mảng sẽ cách nhau bằng dấu ",")
            </div>
        </form>
    </div>
</body>
</html>