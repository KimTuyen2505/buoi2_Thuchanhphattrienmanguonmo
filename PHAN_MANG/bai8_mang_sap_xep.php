<?php
$nhapMang = "";
$mangTangDan = "";
$mangGiamDan = "";

function hoan_vi(&$a, &$b)
{
    $tam = $a;
    $a = $b;
    $b = $tam;
}

function sap_tang($mang)
{
    $n = count($mang);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($mang[$i] > $mang[$j]) {
                hoan_vi($mang[$i], $mang[$j]);
            }
        }
    }

    return $mang;
}

function sap_giam($mang)
{
    $n = count($mang);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($mang[$i] < $mang[$j]) {
                hoan_vi($mang[$i], $mang[$j]);
            }
        }
    }

    return $mang;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nhapMang = isset($_POST["nhap_mang"]) ? trim($_POST["nhap_mang"]) : "";

    if ($nhapMang != "") {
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

        if ($hopLe) {
            $mangTang = sap_tang($mang);
            $mangGiam = sap_giam($mang);

            $mangTangDan = implode(", ", $mangTang);
            $mangGiamDan = implode(", ", $mangGiam);
        } else {
            $mangTangDan = "Dữ liệu không hợp lệ";
            $mangGiamDan = "Dữ liệu không hợp lệ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sắp xếp mảng</title>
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
            padding: 10px 18px 16px;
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
            height: 38px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .input-mang {
            width: 440px;
        }

        .star {
            color: red;
            font-size: 18px;
            font-weight: bold;
            margin-left: 10px;
        }

        .btn-wrap {
            margin-left: 240px;
            margin-bottom: 18px;
        }

        .btn-wrap input[type="submit"] {
            width: 280px;
            height: 42px;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #f3f3f3;
            cursor: pointer;
        }

        .btn-wrap input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }

        .section-title {
            color: #cc3333;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 14px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .result-input {
            width: 420px;
            background: #d8ffff !important;
        }

        .footer-note {
            margin-top: 12px;
            font-size: 17px;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
        }

        .footer-note .red {
            color: red;
            font-weight: bold;
        }
        
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmSapXepMang" method="post" action="" class="form-box">
            <div class="title">SẮP XẾP MẢNG</div>

            <div class="content">
                <div class="row">
                    <label for="nhap_mang">Nhập mảng:</label>
                    <input type="text" id="nhap_mang" name="nhap_mang" class="input-mang"
                           value="<?php echo htmlspecialchars($nhapMang); ?>">
                    <span class="star">(*)</span>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Sắp xếp tăng/giảm">
                </div>

                <div class="section-title">Sau khi sắp xếp:</div>

                <div class="row">
                    <label for="mang_tang">Tăng dần:</label>
                    <input type="text" id="mang_tang" class="result-input"
                           value="<?php echo htmlspecialchars($mangTangDan); ?>" readonly>
                </div>

                <div class="row">
                    <label for="mang_giam">Giảm dần:</label>
                    <input type="text" id="mang_giam" class="result-input"
                           value="<?php echo htmlspecialchars($mangGiamDan); ?>" readonly>
                </div>

                <div class="footer-note">
                    <span class="red">(*)</span> Các số được nhập cách nhau bằng dấu ","
                </div>
            </div>
        </form>
    </div>
</body>
</html>