<?php
session_start();
include '../Includes/connect_db.php';

if(isset($_POST['btnDangNhap'])) {
    $user = mysqli_real_escape_string($conn, $_POST['txtUser']);
    $pass = md5($_POST['txtPass']); // Mã hóa MD5 để so khớp với database

    // Truy vấn kiểm tra tài khoản
    $sql = "SELECT * FROM tbl_nguoidung WHERE ten_dang_nhap = '$user' AND mat_khau = '$pass' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['id_nguoidung'] = $row['id_nguoidung']; 
    $_SESSION['ho_ten'] = $row['ho_ten'];
    $_SESSION['quyen'] = $row['quyen']; 
    
    header("Location: index.php");
    } else {
        echo "<script>alert('Thông tin đăng nhập không đúng!'); window.history.back();</script>";
    }
}
?>