<?php
$diemHK1 = "";
$diemHK2 = "";
$diemTB = "";
$ketQua = "";
$xepLoai = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $diemHK1 = isset($_POST["diem_hk1"]) ? trim($_POST["diem_hk1"]) : "";
    $diemHK2 = isset($_POST["diem_hk2"]) ? trim($_POST["diem_hk2"]) : "";

    if (
        is_numeric($diemHK1) && is_numeric($diemHK2) &&
        $diemHK1 >= 0 && $diemHK1 <= 10 &&
        $diemHK2 >= 0 && $diemHK2 <= 10
    ) {
        $diemTB = ($diemHK1 + $diemHK2 * 2) / 3;
        $diemTB = round($diemTB, 2);

        if ($diemTB >= 5) {
            $ketQua = "Được lên lớp";
        } else {
            $ketQua = "Ở lại lớp";
        }

        if ($diemTB >= 8) {
            $xepLoai = "Giỏi";
        } elseif ($diemTB >= 6.5 && $diemTB < 8) {
            $xepLoai = "Khá";
        } elseif ($diemTB >= 5 && $diemTB < 6.5) {
            $xepLoai = "Trung bình";
        } else {
            $xepLoai = "Yếu";
        }
    } else {
        $diemTB = "Không hợp lệ";
        $ketQua = "Không hợp lệ";
        $xepLoai = "Không hợp lệ";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả học tập</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 600px;
            margin: 14px auto;
        }

        .form-box {
            width: 100%;
            background: #d79ac0;
            border: 1px solid #c983af;
            box-sizing: border-box;
        }

        .title {
            background: #d12d73;
            color: #ffffff;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 6px;
            line-height: 1.1;
            border-bottom: 1px solid #c45c8c;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
        }

        .content {
            padding: 10px 14px 14px;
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
            width: 260px;
            height: 32px;
            box-sizing: border-box;
            padding: 4px 6px;
            font-size: 17px;
            font-family: Arial, Helvetica, sans-serif;
            border: 2px inset #d8d8d8;
            background: #ffffff;
        }

        .row input.result {
            background: #f4f3be;
        }

        .btn-wrap {
            text-align: center;
            margin-top: 8px;
        }

        .btn-wrap input[type="submit"] {
            min-width: 155px;
            height: 36px;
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
        <form name="frmKetQuaHocTap" method="post" action="" class="form-box">
            <div class="title">KẾT QUẢ HỌC TẬP</div>

            <div class="content">
                <div class="row">
                    <label for="diem_hk1">Điểm HK1:</label>
                    <input type="text" id="diem_hk1" name="diem_hk1"
                           value="<?php echo htmlspecialchars($diemHK1); ?>">
                </div>

                <div class="row">
                    <label for="diem_hk2">Điểm HK2:</label>
                    <input type="text" id="diem_hk2" name="diem_hk2"
                           value="<?php echo htmlspecialchars($diemHK2); ?>">
                </div>

                <div class="row">
                    <label for="diem_tb">Điểm trung bình:</label>
                    <input type="text" id="diem_tb" class="result"
                           value="<?php echo htmlspecialchars($diemTB); ?>" readonly>
                </div>

                <div class="row">
                    <label for="ket_qua">Kết quả:</label>
                    <input type="text" id="ket_qua" class="result"
                           value="<?php echo htmlspecialchars($ketQua); ?>" readonly>
                </div>

                <div class="row">
                    <label for="xep_loai">Xếp loại học lực:</label>
                    <input type="text" id="xep_loai" class="result"
                           value="<?php echo htmlspecialchars($xepLoai); ?>" readonly>
                </div>

                <div class="btn-wrap">
                    <input type="submit" value="Xem kết quả">
                </div>
            </div>
        </form>
    </div>
</body>
</html>