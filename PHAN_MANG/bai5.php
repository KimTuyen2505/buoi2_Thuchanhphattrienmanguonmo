<?php
$soPhanTu = "";
$mangText = "";
$giaTriLonNhat = "";
$giaTriNhoNhat = "";
$tongMang = "";

function tao_mang($n)
{
    $mang = array();

    for ($i = 0; $i < $n; $i++) {
        $mang[$i] = rand(0, 20);
    }

    return $mang;
}

function xuat_mang($mang)
{
    $ketQua = "";

    for ($i = 0; $i < count($mang); $i++) {
        $ketQua .= $mang[$i] . " ";
    }

    return trim($ketQua);
}

function tinh_tong($mang)
{
    $tong = 0;

    for ($i = 0; $i < count($mang); $i++) {
        $tong += $mang[$i];
    }

    return $tong;
}

function tim_min($mang)
{
    $min = $mang[0];

    for ($i = 1; $i < count($mang); $i++) {
        if ($mang[$i] < $min) {
            $min = $mang[$i];
        }
    }

    return $min;
}

function tim_max($mang)
{
    $max = $mang[0];

    for ($i = 1; $i < count($mang); $i++) {
        if ($mang[$i] > $max) {
            $max = $mang[$i];
        }
    }

    return $max;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $soPhanTu = isset($_POST["so_phan_tu"]) ? trim($_POST["so_phan_tu"]) : "";

    if (is_numeric($soPhanTu) && $soPhanTu > 0 && floor($soPhanTu) == $soPhanTu) {
        $mang = tao_mang((int)$soPhanTu);

        $mangText = xuat_mang($mang);
        $giaTriLonNhat = tim_max($mang);
        $giaTriNhoNhat = tim_min($mang);
        $tongMang = tinh_tong($mang);
    } else {
        $mangText = "Dữ liệu không hợp lệ";
        $giaTriLonNhat = "";
        $giaTriNhoNhat = "";
        $tongMang = "";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phát sinh mảng và tính toán</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 860px;
            margin: 10px auto;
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
            padding: 10px 16px 16px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .row label {
            width: 310px;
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

        .row .small-input {
            width: 370px;
        }

        .row .large-input {
            width: 470px;
            background: #f6a2a2;
        }

        .row .result-input {
            width: 210px;
            background: #f6a2a2;
        }

        .btn-wrap {
            margin-left: 310px;
            margin-bottom: 12px;
        }

        .btn-wrap input[type="submit"] {
            width: 320px;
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
            margin-top: 6px;
            margin-left: 80px;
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
        <form name="frmPhatSinhMang" method="post" action="" class="form-box">
            <div class="title">PHÁT SINH MẢNG VÀ TÍNH TOÁN</div>

            <div class="content">
                <div class="row">
                    <label for="so_phan_tu">Nhập số phần tử:</label>
                    <input type="text" id="so_phan_tu" name="so_phan_tu" class="small-input"
                           value="<?php echo htmlspecialchars($soPhanTu); ?>">
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Phát sinh và tính toán">
                </div>

                <div class="row">
                    <label for="mang">Mảng:</label>
                    <input type="text" id="mang" class="large-input"
                           value="<?php echo htmlspecialchars($mangText); ?>" readonly>
                </div>

                <div class="row">
                    <label for="gtln">GTLN (MAX) trong mảng:</label>
                    <input type="text" id="gtln" class="result-input"
                           value="<?php echo htmlspecialchars($giaTriLonNhat); ?>" readonly>
                </div>

                <div class="row">
                    <label for="gtnn">GTNN (MIN) trong mảng:</label>
                    <input type="text" id="gtnn" class="result-input"
                           value="<?php echo htmlspecialchars($giaTriNhoNhat); ?>" readonly>
                </div>

                <div class="row">
                    <label for="tong_mang">Tổng mảng:</label>
                    <input type="text" id="tong_mang" class="result-input"
                           value="<?php echo htmlspecialchars($tongMang); ?>" readonly>
                </div>

                <div class="note">
                    <span class="red">(Ghi chú:</span> Các phần tử trong mảng sẽ có giá trị từ 0 đến 20)
                </div>
            </div>
        </form>
    </div>
</body>
</html>