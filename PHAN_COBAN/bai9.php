<?php
$toan = "";
$ly = "";
$hoa = "";
$diemChuan = "";
$tongDiem = "";
$ketQuaThi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $toan = isset($_POST["toan"]) ? trim($_POST["toan"]) : "";
    $ly = isset($_POST["ly"]) ? trim($_POST["ly"]) : "";
    $hoa = isset($_POST["hoa"]) ? trim($_POST["hoa"]) : "";
    $diemChuan = isset($_POST["diem_chuan"]) ? trim($_POST["diem_chuan"]) : "";

    if (
        is_numeric($toan) && is_numeric($ly) &&
        is_numeric($hoa) && is_numeric($diemChuan) &&
        $toan >= 0 && $toan <= 10 &&
        $ly >= 0 && $ly <= 10 &&
        $hoa >= 0 && $hoa <= 10 &&
        $diemChuan >= 0
    ) {
        $tongDiem = $toan + $ly + $hoa;

        if ($toan > 0 && $ly > 0 && $hoa > 0 && $tongDiem >= $diemChuan) {
            $ketQuaThi = "Đậu";
        } else {
            $ketQuaThi = "Rớt";
        }

        if (floor($tongDiem) == $tongDiem) {
            $tongDiem = (int)$tongDiem;
        } else {
            $tongDiem = round($tongDiem, 2);
        }
    } else {
        $tongDiem = "Không hợp lệ";
        $ketQuaThi = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thi đại học</title>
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
            background: #ecd0df;
            border: 1px solid #d9b3c7;
            box-sizing: border-box;
        }

        .title {
            background: #d62f73;
            color: #ffffff;
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 10px 8px;
            line-height: 1.1;
            border-bottom: 1px solid #c95d8e;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
        }

        .content {
            padding: 10px 16px 16px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
        }

        .row label {
            width: 320px;
            font-size: 18px;
            color: #2b2b2b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .row input[type="text"] {
            width: 390px;
            height: 42px;
            box-sizing: border-box;
            padding: 4px 8px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .row input.diem-chuan {
            color: #cc3333;
        }

        .row input.result {
            background: #f4f3be;
        }

        .btn-wrap {
            text-align: center;
            margin-top: 6px;
        }

        .btn-wrap input[type="submit"] {
            min-width: 200px;
            height: 42px;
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
        <form name="frmKetQuaThiDaiHoc" method="post" action="" class="form-box">
            <div class="title">KẾT QUẢ THI ĐẠI HỌC</div>

            <div class="content">
                <div class="row">
                    <label for="toan">Toán:</label>
                    <input type="text" id="toan" name="toan"
                           value="<?php echo htmlspecialchars($toan); ?>">
                </div>

                <div class="row">
                    <label for="ly">Lý:</label>
                    <input type="text" id="ly" name="ly"
                           value="<?php echo htmlspecialchars($ly); ?>">
                </div>

                <div class="row">
                    <label for="hoa">Hoá:</label>
                    <input type="text" id="hoa" name="hoa"
                           value="<?php echo htmlspecialchars($hoa); ?>">
                </div>

                <div class="row">
                    <label for="diem_chuan">Điểm chuẩn:</label>
                    <input type="text" id="diem_chuan" name="diem_chuan" class="diem-chuan"
                           value="<?php echo htmlspecialchars($diemChuan); ?>">
                </div>

                <div class="row">
                    <label for="tong_diem">Tổng điểm:</label>
                    <input type="text" id="tong_diem" class="result"
                           value="<?php echo htmlspecialchars($tongDiem); ?>" readonly>
                </div>

                <div class="row">
                    <label for="ket_qua_thi">Kết quả thi:</label>
                    <input type="text" id="ket_qua_thi" class="result"
                           value="<?php echo htmlspecialchars($ketQuaThi); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Xem kết quả">
                </div>
            </div>
        </form>
    </div>
</body>
</html>