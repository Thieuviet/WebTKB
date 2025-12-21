<?php
include 'connect.php';
// Kiểm tra nếu có tham số id từ URL (từ link xóa ở admin.php).
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Câu lệnh SQL: Xóa dòng theo id trong bảng contacts.
    $sql = "DELETE FROM contacts WHERE id = $id";
    mysqli_query($con, $sql);
    // Chuyển hướng về admin.php sau khi xóa.
    header("Location: admin.php");
}
// Đóng kết nối.
mysqli_close($con);
?>