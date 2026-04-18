<?php
$nhapPhanTu = "";
$giaTriCu = "";
$giaTriMoi = "";
$mangCu = "";
$mangMoi = "";

function thay_the($mang, $cu, $moi)
{
    for ($i = 0; $i < count($mang); $i++) {
        if ($mang[$i] == $cu) {
            $mang[$i] = $moi;
        }
    }

    return $mang;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nhapPhanTu = isset($_POST["nhap_phan_tu"]) ? trim($_POST["nhap_phan_tu"]) : "";
    $giaTriCu = isset($_POST["gia_tri_cu"]) ? trim($_POST["gia_tri_cu"]) : "";
    $giaTriMoi = isset($_POST["gia_tri_moi"]) ? trim($_POST["gia_tri_moi"]) : "";

    if ($nhapPhanTu != "" && $giaTriCu != "" && $giaTriMoi != "") {
        $mangTam = explode(",", $nhapPhanTu);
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

        if ($hopLe && is_numeric($giaTriCu) && is_numeric($giaTriMoi)) {
            $mangCu = implode(" ", $mang);

            $mangSauKhiThay = thay_the($mang, $giaTriCu, $giaTriMoi);

            $mangMoi = implode(" ", $mangSauKhiThay);
        } else {
            $mangCu = "Dữ liệu không hợp lệ";
            $mangMoi = "Dữ liệu không hợp lệ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thay thế</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 860px;
            margin: 12px auto;
        }

        .form-box {
            width: 100%;
            background: #f1deec;
            border: 1px solid #dfc7d8;
            box-sizing: border-box;
        }

        .title {
            background: #b0007d;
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
            border-bottom: 1px solid #c15aa0;
        }

        .content {
            padding: 10px 18px 16px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 280px;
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

        .row .input-large {
            width: 500px;
        }

        .row .input-small {
            width: 210px;
        }

        .row .result-input {
            width: 500px;
            background: #f6a2a2;
        }

        .btn-wrap {
            margin-left: 280px;
            margin-bottom: 16px;
        }

        .btn-wrap input[type="submit"] {
            width: 160px;
            height: 42px;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #f4ef96;
            cursor: pointer;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }

        .note {
            margin-top: 8px;
            margin-left: 75px;
            font-size: 17px;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .note .red {
            color: #cc3333;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmThayTheMang" method="post" action="" class="form-box">
            <div class="title">THAY THẾ</div>

            <div class="content">
                <div class="row">
                    <label for="nhap_phan_tu">Nhập các phần tử:</label>
                    <input type="text" id="nhap_phan_tu" name="nhap_phan_tu" class="input-large"
                           value="<?php echo htmlspecialchars($nhapPhanTu); ?>">
                </div>

                <div class="row">
                    <label for="gia_tri_cu">Giá trị cần thay thế:</label>
                    <input type="text" id="gia_tri_cu" name="gia_tri_cu" class="input-small"
                           value="<?php echo htmlspecialchars($giaTriCu); ?>">
                </div>

                <div class="row">
                    <label for="gia_tri_moi">Giá trị thay thế:</label>
                    <input type="text" id="gia_tri_moi" name="gia_tri_moi" class="input-small"
                           value="<?php echo htmlspecialchars($giaTriMoi); ?>">
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Thay thế">
                </div>

                <div class="row">
                    <label for="mang_cu">Mảng cũ:</label>
                    <input type="text" id="mang_cu" class="result-input"
                           value="<?php echo htmlspecialchars($mangCu); ?>" readonly>
                </div>

                <div class="row">
                    <label for="mang_moi">Mảng sau khi thay thế:</label>
                    <input type="text" id="mang_moi" class="result-input"
                           value="<?php echo htmlspecialchars($mangMoi); ?>" readonly>
                </div>

                <div class="note">
                    <span class="red">(Ghi chú:</span> Các phần tử trong mảng sẽ cách nhau bằng dấu ",")
                </div>
            </div>
        </form>
    </div>
</body>
</html>