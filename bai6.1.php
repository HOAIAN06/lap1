<?php
// Khởi tạo biến để tránh lỗi undefined
$ket_qua = "";
$nhap_mang = "";

// Xử lý khi bấm nút
if (isset($_POST['btn_goi'])) {
    $nhap_mang = trim($_POST['nhap_mang']);
    if (empty($nhap_mang)) {
        $ket_qua = "Vui lòng nhập dãy số!";
    } else {
        $mang_so = explode(",", $nhap_mang);
        $tong = 0;
        foreach ($mang_so as $so) {
            $so = trim($so);
            if (!is_numeric($so)) {
                $ket_qua = "Dãy số chứa giá trị không hợp lệ!";
                break;
            }
            $tong += floatval($so); // Hỗ trợ số thập phân
        }
        if (empty($ket_qua)) {
            $ket_qua = $tong;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nhập và tính toán trên dãy số</title>
    <meta charset="utf-8">
    <style>
    *{
        font-family: Tahoma;
    }
    table{
        width: 400px;
        margin: 100px auto;
    }
    table th{
        background: #66CCFF;
        padding: 10px;
        font-size: 18px;
    }
    </style>
</head>
<body>
    <form method="POST" action="bai6.1.php">
        <table>
            <thead>
                <tr>
                    <th colspan="2">NHẬP VÀ TÍNH TRÊN DÃY SỐ</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nhập dãy số:</td>
                    <td><input type="text" name="nhap_mang" value="<?php echo htmlspecialchars($nhap_mang); ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" name="btn_goi" value="Tổng dãy số"></td>
                </tr>
                <tr>
                    <td>Tổng dãy số:</td>
                    <td><input type="text" disabled="disabled" value="<?php echo htmlspecialchars($ket_qua); ?>"></td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>