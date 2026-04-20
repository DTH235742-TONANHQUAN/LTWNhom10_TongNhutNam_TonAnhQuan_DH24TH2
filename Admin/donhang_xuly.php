<?php
include '../Includes/connect_db.php';

if (isset($_POST['btnCapNhat'])) {
    $id_dh = $_POST['id_donhang'];
    $trang_thai_moi = $_POST['trang_thai_moi'];

    // Cập nhật trạng thái vào bảng tbl_donhang
    $sql = "UPDATE tbl_donhang SET trang_thai = $trang_thai_moi WHERE id_donhang = $id_dh";

    if (mysqli_query($conn, $sql)) {
        // Thông báo thành công và quay lại trang chi tiết
        echo "<script>
                alert('Đã cập nhật trạng thái đơn hàng #$id_dh!');
                window.location.href = 'index.php?view=donhang&action=chitiet&id=$id_dh';
              </script>";
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>