<?php
include 'connect.php';
// Kiểm tra nếu là phương thức POST (từ form liên hệ).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form: name, phone, hometown, address, price.
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $hometown = $_POST['hometown'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    // Câu lệnh SQL: Chèn dữ liệu vào bảng contacts.
    $sql = "INSERT INTO contacts (name, phone, hometown, address, price) VALUES ('$name', '$phone', '$hometown', '$address', '$price')";
    mysqli_query($con, $sql);
    // Đóng kết nối (không bắt buộc ở đây nhưng tốt để giải phóng).
    mysqli_close($con);
}
?>