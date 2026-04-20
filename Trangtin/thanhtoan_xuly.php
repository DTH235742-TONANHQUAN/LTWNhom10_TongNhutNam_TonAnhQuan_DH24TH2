<?php
// Tắt báo lỗi khi đã chạy ổn định, hoặc để lại để kiểm tra nếu vẫn lỗi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include '../Includes/connect_db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    // Lấy ID người dùng từ session, nếu không có (khách vãng lai) thì để NULL
    $id_nguoidung = isset($_SESSION['id_nguoidung']) ? $_SESSION['id_nguoidung'] : null;
    
    // Nhận dữ liệu từ form thanhtoan.php
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $sdt = mysqli_real_escape_string($conn, $_POST['so_dien_thoai']);
    $dia_chi = mysqli_real_escape_string($conn, $_POST['dia_chi']);
    $ngay_dat = date('Y-m-d H:i:s');
    
    // 1. Tính tổng tiền từ SESSION
    $tong_bill = 0;
    foreach($_SESSION['cart'] as $item) { 
        $tong_bill += $item['gia'] * $item['sl']; 
    }

    $sql_dh = "INSERT INTO tbl_donhang (id_nguoidung, ten_nguoi_nhan, so_dien_thoai, dia_chi_giao, tong_tien, ngay_dat, trang_thai) 
               VALUES (" . ($id_nguoidung ? "'$id_nguoidung'" : "NULL") . ", '$ho_ten', '$sdt', '$dia_chi', '$tong_bill', '$ngay_dat', 0)";
    
    if (mysqli_query($conn, $sql_dh)) {
        $id_vua_tao = mysqli_insert_id($conn);
        
        // 3. Lưu chi tiết từng sản phẩm vào tbl_chitietdonhang
        foreach($_SESSION['cart'] as $item) {
            $id_sp = $item['id']; 
            $sl = $item['sl']; 
            $gia = $item['gia'];
            $size = $item['size'];
            
            $sql_ct = "INSERT INTO tbl_chitietdonhang (id_donhang, id_sanpham, size_mua, so_luong, gia_mua) 
                    VALUES ('$id_vua_tao', '$id_sp', '$size', '$sl', '$gia')";
            mysqli_query($conn, $sql_ct);

            // Đã sửa lại tên cột so_luong_ton và biến $sl
            $sql_update_kho = "UPDATE tbl_sanpham 
                       SET so_luong_ton = so_luong_ton - $sl 
                       WHERE id_sanpham = '$id_sp'";
            mysqli_query($conn, $sql_update_kho);
        }
        
        // Xóa giỏ hàng và thông báo thành công
        unset($_SESSION['cart']); 
        echo "<script>alert('Đặt hàng thành công! ADUDU sẽ sớm liên hệ với bạn.'); window.location.href='index.php';</script>";
        exit();
    } else {
        // Nếu vẫn lỗi, dòng này sẽ hiện lý do cụ thể từ SQL
        die("Lỗi truy vấn SQL: " . mysqli_error($conn));
    }
}
?>