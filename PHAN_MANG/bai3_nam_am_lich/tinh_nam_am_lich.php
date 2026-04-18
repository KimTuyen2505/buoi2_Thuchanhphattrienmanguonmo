<?php
$namDuongLich = "";
$namAmLich = "";
$hinhAnh = "";

$mang_can = array("Quý", "Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm");
$mang_chi = array("Hợi", "Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất");
$mang_hinh = array("hoi.jpg", "ty.jpg", "suu.jpg", "dan.jpg", "mao.jpg", "thin.jpg", "ran.jpg", "ngo.jpg", "mui.jpg", "than.jpg
", "dau.jpg", "tuat.jpg");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namDuongLich = isset($_POST["nam_duong_lich"]) ? trim($_POST["nam_duong_lich"]) : "";

    if (is_numeric($namDuongLich) && $namDuongLich > 0) {
        $namTinh = $namDuongLich - 3;
        $can = $namTinh % 10;
        $chi = $namTinh % 12;

        $namAmLich = $mang_can[$can] . " " . $mang_chi[$chi];
        $hinh = $mang_hinh[$chi];
        $hinhAnh = "<img src='12_con_giap/$hinh' alt='$namAmLich'>";
    } else {
        $namAmLich = "Dữ liệu không hợp lệ";
        $hinhAnh = "";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính năm âm lịch</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 760px;
            margin: 14px auto;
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
            padding: 12px 22px 16px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .group {
            width: 50%;
        }

        .group label {
            display: block;
            font-size: 18px;
            color: #333333;
            margin-bottom: 6px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .group input[type="text"] {
            width: 210px;
            height: 36px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .group input.result {
            width: 230px;
            background: #fff6b9;
            color: #b13b00;
        }

        .arrow {
            width: 60px;
            text-align: center;
            margin-top: 26px;
        }

        .arrow input[type="submit"] {
            width: 48px;
            height: 34px;
            font-size: 18px;
            font-weight: bold;
            color: #8b4a1f;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #f3e6a5;
            cursor: pointer;
        }

        .arrow input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }

        .image-box {
            text-align: center;
            margin-top: 8px;
        }

        .image-box img {
            max-width: 180px;
            max-height: 150px;
            object-fit: contain;
            background: #ffffff;
            border: 1px solid #cccccc;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmNamAmLich" method="post" action="" class="form-box">
            <div class="title">TÍNH NĂM ÂM LỊCH</div>

            <div class="content">
                <div class="row">
                    <div class="group">
                        <label for="nam_duong_lich">Năm dương lịch</label>
                        <input type="text" id="nam_duong_lich" name="nam_duong_lich"
                               value="<?php echo htmlspecialchars($namDuongLich); ?>">
                    </div>

                    <div class="arrow">
                        <input type="submit" value="=>">
                    </div>

                    <div class="group">
                        <label for="nam_am_lich">Năm âm lịch</label>
                        <input type="text" id="nam_am_lich" class="result"
                               value="<?php echo htmlspecialchars($namAmLich); ?>" readonly>
                    </div>
                </div>

                <div class="image-box">
                    <?php echo $hinhAnh; ?>
                </div>
            </div>
        </form>
    </div>
</body>
</html>