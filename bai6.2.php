<?php
// Khởi tạo biến
$so_phan_tu = "";
$mang_so = [];
$ket_qua_mang = "";
$max = "";
$min = "";
$tong = "";
$thong_bao = "";

// Hàm xuất mảng
function xuat_mang($mang_so) {
    return implode(", ", $mang_so);
}

// Hàm tìm min
function tim_min($mang_so) {
    if (!empty($mang_so)) {
        $min = $mang_so[0];
        foreach ($mang_so as $so) {
            if ($so < $min) {
                $min = $so;
            }
        }
        return $min;
    }
    return "";
}

// Hàm tìm max
function tim_max($mang_so) {
    if (!empty($mang_so)) {
        $max = $mang_so[0];
        foreach ($mang_so as $so) {
            if ($so > $max) {
                $max = $so;
            }
        }
        return $max;
    }
    return "";
}

// Hàm tính tổng
function tinh_tong($mang_so) {
    $tong = 0;
    foreach ($mang_so as $so) {
        $tong += $so;
    }
    return $tong;
}

// Xử lý khi submit form
if (isset($_POST['so_phan_tu'])) {
    $so_phan_tu = trim($_POST['so_phan_tu']);
    if (!is_numeric($so_phan_tu) || $so_phan_tu <= 0) {
        $thong_bao = "Vui lòng nhập số phần tử là số dương!";
    } else {
        // Tạo mảng ngẫu nhiên
        $so_phan_tu = (int)$so_phan_tu;
        $mang_so = [];
        for ($i = 0; $i < $so_phan_tu; $i++) {
            $mang_so[] = rand(1, 100); // Tạo số ngẫu nhiên từ 1 đến 100
        }
        $ket_qua_mang = xuat_mang($mang_so);
        $max = tim_max($mang_so);
        $min = tim_min($mang_so);
        $tong = tinh_tong($mang_so);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHÁT SINH MẢNG VÀ TÍNH TOÁN</title>
    <meta charset="utf-8">
    <style>
    * {
        font-family: Tahoma;
    }
    table {
        width: 400px;
        margin: 100px auto;
    }
    table th {
        background: #66CCFF;
        padding: 10px;
        font-size: 18px;
    }
    .error {
        color: red;
    }
    </style>
</head>
<body>
    <form action="bai6.2.php" method="POST">
        <table>
            <thead>
                <tr>
                    <th colspan="2">PHÁT SINH MẢNG VÀ TÍNH TOÁN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nhập số phần tử:</td>
                    <td><input type="text" name="so_phan_tu" value="<?php echo htmlspecialchars($so_phan_tu); ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Phát sinh và tính toán"></td>
                </tr>
                <?php if ($thong_bao): ?>
                <tr>
                    <td colspan="2" class="error"><?php echo htmlspecialchars($thong_bao); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td>Mảng:</td>
                    <td><input type="text" name="mang_so" disabled="disabled" value="<?php echo htmlspecialchars($ket_qua_mang); ?>"></td>
                </tr>
                <tr>
                    <td>GTLN (MAX) trong mảng:</td>
                    <td><input type="text" name="gtln" disabled="disabled" value="<?php echo htmlspecialchars($max); ?>"></td>
                </tr>
                <tr>
                    <td>GTNN (MIN) trong mảng:</td>
                    <td><input type="text" name="gtnn" disabled="disabled" value="<?php echo htmlspecialchars($min); ?>"></td>
                </tr>
                <tr>
                    <td>Tổng mảng:</td>
                    <td><input type="text" name="tong" disabled="disabled" value="<?php echo htmlspecialchars($tong); ?>"></td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>