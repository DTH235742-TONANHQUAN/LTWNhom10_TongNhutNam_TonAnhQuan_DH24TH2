<?php
session_start(); // Phải khởi tạo session mới xóa được nó

// Xóa toàn bộ các biến trong session
session_unset(); 

// Hủy bỏ hoàn toàn phiên làm việc
session_destroy(); 

// Sau khi đăng xuất, tự động đưa người dùng về lại trang chủ
header("Location: index.php"); 
exit();
?>