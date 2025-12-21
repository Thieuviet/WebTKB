<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
session_start(); // Bắt đầu session để lưu trạng thái đăng nhập.
include 'connect.php';
$error = "";
// Kiểm tra nếu là phương thức POST (từ form đăng nhập).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy username và password từ form.
    $username = $_POST['username'];
    $password = $_POST['password'];
    // Câu lệnh SQL: Kiểm tra username và password trong bảng admins.
    $sql = "SELECT * FROM admins WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($con, $sql);
    // Nếu có kết quả (đúng), lưu session admin và chuyển đến admin.php.
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
    } else {
        // Nếu sai, hiển thị thông báo và link thử lại.
        echo $error = " Vui lòng đăng nhập lại ";
    }
}
// Đóng kết nối.
mysqli_close($con);
?>
</body>
</html>
