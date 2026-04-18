<?php
$danh_lam = array(
    array("nt", "Biển Nha Trang", "nha_trang.jpg"),
    array("dl", "Thành phố Đà Lạt", "da_lat.jpg"),
    array("vt", "Biển Vũng Tàu", "vung_tau.jpg"),
    array("hl", "Vịnh Hạ Long", "ha_long.jpg"),
    array("pt", "Biển Phan Thiết", "phan_thiet.jpg"),
    array("ht", "Biển Hà Tiên", "ha_tien.jpg"),
    array("pq", "Đảo Phú Quốc", "phu_quoc.jpg")
);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh lam thắng cảnh</title>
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
            min-height: 640px;
        }

        .left {
            width: 46%;
            background: #d6d29b;
            padding: 12px 10px;
            box-sizing: border-box;
            border-right: 2px solid #c8c59d;
        }

        .left-box {
            background: #ffffff;
            min-height: 220px;
            padding: 10px 12px;
            box-sizing: border-box;
        }

        .left h2 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #000000;
            font-family: Arial, Helvetica, sans-serif;
        }

        .left a {
            display: block;
            color: #5b47c5;
            font-size: 18px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 6px;
        }

        .right {
            width: 54%;
            background: #ffffff;
            padding: 12px 18px;
            box-sizing: border-box;
        }

        .place {
            text-align: center;
            margin-bottom: 28px;
            padding-top: 4px;
        }

        .place h3 {
            margin: 0 0 14px;
            font-size: 20px;
            color: #000000;
            font-family: Arial, Helvetica, sans-serif;
        }

        .place img {
            width: 220px;
            height: 160px;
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

                    <?php foreach ($danh_lam as $dl) { ?>
                        <a href="#<?php echo $dl[0]; ?>">
                            <?php echo $dl[1]; ?>
                        </a>
                    <?php } ?>
                </div>
            </div>

            <div class="right">
                <?php foreach ($danh_lam as $dl) { ?>
                    <div class="place" id="<?php echo $dl[0]; ?>">
                        <h3><?php echo $dl[1]; ?></h3>
                        <img src="images/<?php echo $dl[2]; ?>" alt="<?php echo $dl[1]; ?>">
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