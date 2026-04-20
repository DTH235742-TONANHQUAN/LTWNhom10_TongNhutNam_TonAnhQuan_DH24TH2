<?php
session_start();
include '../Includes/connect_db.php';

if(isset($_GET['id']) && isset($_GET['link'])) {
    $id_tb = $_GET['id'];
    $link = $_GET['link'];
    
    // Đổi trạng thái từ 0 (Chưa đọc) thành 1 (Đã đọc)
    $sql_update_tb = "UPDATE tbl_thongbao SET trang_thai = 1 WHERE id_thongbao = $id_tb";
    mysqli_query($conn, $sql_update_tb);
    
    // Đọc xong thì chuyển hướng người ta tới trang đích
    header("Location: " . $link);
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>