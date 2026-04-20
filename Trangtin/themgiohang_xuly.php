<?php
session_start();
include '../Includes/connect_db.php';

if (isset($_POST['id_sp'])) {
    $id = (int)$_POST['id_sp'];
    $size = (int)$_POST['size'];
    $sl = (int)$_POST['sl'];

    // 1. Lấy thông tin sản phẩm từ Database
    $sql = "SELECT ten_sp, hinh_anh, gia_ban, giam_gia FROM tbl_sanpham WHERE id_sanpham = $id";
    $res = mysqli_query($conn, $sql);
    $sp = mysqli_fetch_assoc($res);

    if ($sp) {
        // Tính giá thực tế (áp dụng giảm giá nếu có)
        $gia_ap_dung = ($sp['giam_gia'] > 0) ? $sp['gia_ban'] * (1 - $sp['giam_gia'] / 100) : $sp['gia_ban'];

        // 2. Tạo định danh duy nhất cho sản phẩm (kết hợp ID và Size)
        $cart_id = $id . "_" . $size;

        // 3. Kiểm tra giỏ hàng đã tồn tại chưa, nếu rồi thì tăng số lượng
        if (isset($_SESSION['cart'][$cart_id])) {
            $_SESSION['cart'][$cart_id]['sl'] += $sl;
        } else {
            $_SESSION['cart'][$cart_id] = [
                'id' => $id,
                'ten' => $sp['ten_sp'],
                'hinh' => $sp['hinh_anh'],
                'gia' => $gia_ap_dung,
                'size' => $size,
                'sl' => $sl
            ];
        }
        echo json_encode(['status' => 'success', 'cart_count' => count($_SESSION['cart'])]);
    }
}
?>