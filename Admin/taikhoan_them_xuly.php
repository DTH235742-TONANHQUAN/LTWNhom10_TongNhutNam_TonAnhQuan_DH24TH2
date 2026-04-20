<?php
include '../Includes/connect_db.php';

if (isset($_POST['btnThem'])) {
    // Lấy dữ liệu từ form
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $ten_dang_nhap = mysqli_real_escape_string($conn, $_POST['ten_dang_nhap']);
    $mat_khau = md5($_POST['mat_khau']); // Mã hóa mật khẩu MD5
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // ĐÃ BỔ SUNG LẤY DỮ LIỆU SỐ ĐIỆN THOẠI TỪ FORM
    $so_dien_thoai = mysqli_real_escape_string($conn, $_POST['so_dien_thoai']); 
    
    $quyen = $_POST['quyen'];
    $trang_thai = 1; // Mặc định tài khoản mới sẽ hoạt động

    // Câu lệnh SQL chèn dữ liệu (Đã thêm cột so_dien_thoai)
    $sql = "INSERT INTO tbl_nguoidung (ho_ten, ten_dang_nhap, mat_khau, email, so_dien_thoai, quyen, trang_thai) 
            VALUES ('$ho_ten', '$ten_dang_nhap', '$mat_khau', '$email', '$so_dien_thoai', '$quyen', '$trang_thai')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Thêm tài khoản thành công!');
                window.location.href = 'index.php?view=taikhoan';
              </script>";
    } else {
        // Xử lý nếu trùng tên đăng nhập hoặc lỗi khác
        echo "<script>
                alert('Lỗi: Tên đăng nhập đã tồn tại hoặc thiếu thông tin!');
                window.history.back();
              </script>";
    }
}
?>