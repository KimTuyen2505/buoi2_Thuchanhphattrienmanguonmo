<?php
$loaiHoa = "";
$gioHoaText = "-- Hồng đỏ -- Lys trắng -- Hồng trắng -- Kim thủy tùng -- Baby -- Salem -- Lá măng";
$thongBao = "";

function tim_hoa($ten_hoa, $mang_hoa)
{
    $kq = 0;
    $soPhanTu = count($mang_hoa);

    for ($i = 0; $i < $soPhanTu; $i++) {
        if (strcasecmp(trim($ten_hoa), trim($mang_hoa[$i])) == 0) {
            $kq = 1;
            break;
        }
    }

    return $kq;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loaiHoa = isset($_POST["loai_hoa"]) ? trim($_POST["loai_hoa"]) : "";
    $gioHoaText = isset($_POST["gio_hoa"]) ? trim($_POST["gio_hoa"]) : "";

    
    $mang_hoa = array();

    if ($gioHoaText != "") {
        $tam = explode("--", $gioHoaText);

        for ($i = 0; $i < count($tam); $i++) {
            $ten = trim($tam[$i]);
            if ($ten != "") {
                $mang_hoa[] = $ten;
            }
        }
    }

    if ($loaiHoa != "") {
        if (tim_hoa($loaiHoa, $mang_hoa) == 1) {
            $thongBao = "Hoa " . $loaiHoa . " đã có trong giỏ";
        } else {
            $mang_hoa[] = $loaiHoa;
            $thongBao = "Đã thêm hoa " . $loaiHoa . " vào giỏ";
        }

        
        $gioHoaText = "";
        for ($i = 0; $i < count($mang_hoa); $i++) {
            if ($i == 0) {
                $gioHoaText .= "-- " . $mang_hoa[$i];
            } else {
                $gioHoaText .= " -- " . $mang_hoa[$i];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mua hoa</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 880px;
            margin: 10px auto;
        }

        .form-box {
            width: 100%;
            background: #f39a9a;
            border: 1px solid #e08a8a;
            box-sizing: border-box;
        }

        .title {
            background: #f2c766;
            color: #d4382c;
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 6px;
            line-height: 1.1;
            border-bottom: 1px solid #e4c684;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
        }

        .content {
            padding: 12px 18px 16px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 14px;
        }

        .row label {
            width: 270px;
            font-size: 18px;
            font-weight: bold;
            color: #8b1f1f;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            width: 310px;
            height: 38px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
            margin-right: 10px;
        }

        .row input[type="submit"] {
            width: 260px;
            height: 40px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px outset #bfbfbf;
            background: #e6e6e6;
            cursor: pointer;
        }

        .row input[type="submit"]:active {
            border: 2px inset #bfbfbf;
        }

        .label-gio {
            font-size: 18px;
            font-weight: bold;
            color: #8b1f1f;
            margin-bottom: 10px;
            font-family: Arial, Helvetica, sans-serif;
        }

        textarea {
            width: 790px;
            height: 95px;
            resize: none;
            box-sizing: border-box;
            padding: 8px;
            font-size: 17px;
            font-family: "Courier New", monospace;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .message {
            margin-top: 10px;
            color: #7a1111;
            font-size: 17px;
            font-weight: bold;
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form name="frmMuaHoa" method="post" action="" class="form-box">
            <div class="title">MUA HOA</div>

            <div class="content">
                <div class="row">
                    <label for="loai_hoa">Loại hoa bạn chọn:</label>
                    <input type="text" id="loai_hoa" name="loai_hoa"
                           value="<?php echo htmlspecialchars($loaiHoa); ?>">
                    <input type="submit" value="Thêm vào giỏ hoa">
                </div>

                <div class="label-gio">Giỏ hoa của bạn có:</div>

                <textarea name="gio_hoa"><?php echo htmlspecialchars($gioHoaText); ?></textarea>

                <div class="message">
                    <?php echo htmlspecialchars($thongBao); ?>
                </div>
            </div>
        </form>
    </div>
</body>
</html>