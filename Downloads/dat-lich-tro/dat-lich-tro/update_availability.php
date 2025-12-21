<?php
include 'connect.php';
// Kiểm tra nếu là phương thức POST (từ form cập nhật ở admin.php).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy id và availability mới từ form.
    $id = $_POST['id'];
    $availability = $_POST['availability'];
    // Câu lệnh SQL: Cập nhật availability trong bảng dorms theo id.
    $sql = "UPDATE dorms SET availability = $availability WHERE id = $id";
    mysqli_query($con, $sql);
    // Chuyển hướng về admin.php sau khi cập nhật.
    header("Location: admin.php");
}
// Đóng kết nối.
mysqli_close($con);
?>