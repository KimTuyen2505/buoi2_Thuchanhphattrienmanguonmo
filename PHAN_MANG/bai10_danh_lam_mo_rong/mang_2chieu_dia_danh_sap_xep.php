<?php
$mang_tu = array(
    array("ma" => "nt", "ten" => "Biển Nha Trang", "hinh" => "nha_trang.jpg"),
    array("ma" => "dl", "ten" => "Thành phố Đà Lạt", "hinh" => "da_lat.jpg"),
    array("ma" => "vt", "ten" => "Biển Vũng Tàu", "hinh" => "vung_tau.jpg"),
    array("ma" => "hl", "ten" => "Vịnh Hạ Long", "hinh" => "ha_long.jpg"),
    array("ma" => "pt", "ten" => "Biển Phan Thiết", "hinh" => "phan_thiet.jpg"),
    array("ma" => "ht", "ten" => "Biển Hà Tiên", "hinh" => "ha_tien.jpg"),
    array("ma" => "pq", "ten" => "Đảo Phú Quốc", "hinh" => "phu_quoc.jpg")
);

function compare($x, $y)
{
    if ($x["ma"] == $y["ma"]) return 0;
    return ($x["ma"] < $y["ma"]) ? -1 : 1;
}

usort($mang_tu, "compare");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh lam thắng cảnh mở rộng</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 850px;
            margin: 10px auto;
            border: 1px solid #c8c59d;
            background: #d6d29b;
        }

        .title {
            background: #7c7a3a;
            color: #ffffff;
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            padding: 10px 0 8px;
            font-family: "Monotype Corsiva", "UTM Monotype Corsiva", "Times New Roman", serif;
            letter-spacing: 1px;
        }

        .main {
            display: flex;
            min-height: 650px;
        }

        .left {
            width: 38%;
            background: #d6d29b;
            padding: 10px;
            box-sizing: border-box;
            border-right: 2px solid #c8c59d;
        }

        .left-box {
            background: #ffffff;
            min-height: 210px;
            padding: 10px 12px;
            box-sizing: border-box;
        }

        .left h2 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #000000;
        }

        .left a {
            display: block;
            color: #5b47c5;
            font-size: 18px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 4px;
        }

        .right {
            width: 62%;
            background: #ffffff;
            padding: 12px 18px;
            box-sizing: border-box;
        }

        .place {
            text-align: center;
            margin-bottom: 26px;
            padding-top: 2px;
        }

        .place h3 {
            margin: 0 0 14px;
            font-size: 20px;
            color: #000000;
            font-family: Arial, Helvetica, sans-serif;
        }

        .place img {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border: 1px solid #d8d8d8;
        }

        .back-top {
            margin-top: 8px;
        }

        .back-top a {
            color: #6c58c8;
            font-size: 18px;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="wrapper" id="top">
        <div class="title">DANH LAM THẮNG CẢNH</div>

        <div class="main">
            <div class="left">
                <div class="left-box">
                    <h2>Danh sách địa danh</h2>

                    <?php foreach ($mang_tu as $dia_danh) { ?>
                        <a href="#<?php echo $dia_danh["ma"]; ?>">
                            <?php echo $dia_danh["ten"]; ?>
                        </a>
                    <?php } ?>
                </div>
            </div>

            <div class="right">
                <?php foreach ($mang_tu as $dia_danh) { ?>
                    <div class="place" id="<?php echo $dia_danh["ma"]; ?>">
                        <h3><?php echo $dia_danh["ten"]; ?></h3>
                        <img src="images/<?php echo $dia_danh["hinh"]; ?>" alt="<?php echo $dia_danh["ten"]; ?>">
                        <div class="back-top">
                            <a href="#top">Quay về đầu trang</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>