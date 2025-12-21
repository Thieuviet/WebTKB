<?php
session_start(); // Bắt đầu session để kiểm tra trạng thái admin.
if (!isset($_SESSION['admin'])) { // Nếu chưa đăng nhập (không có session admin), chuyển về index.php.
    header("Location: index.php");
}
include 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Phần header: Tiêu đề trang admin. -->
    <header>Admin Page</header>
    <!-- Phần menu: Danh sách trường tương tự index.php, click để hiển thị bảng. -->
    <nav>
        <ul>
            <li><a href="?school=Đại học Mỏ - Địa chất">Đại học Mỏ - Địa chất</a></li>
            <li><a href="?school=Đại học Bách khoa Hà Nội">Đại học Bách khoa Hà Nội</a></li>
            <li><a href="?school=Đại học Quốc gia Hà Nội">Đại học Quốc gia Hà Nội</a></li>
            <li><a href="?school=Đại học Sư phạm Hà Nội">Đại học Sư phạm Hà Nội</a></li>
            <li><a href="?school=Đại học Kinh tế Quốc dân">Đại học Kinh tế Quốc dân</a></li>
            <li><a href="?school=Đại học Ngoại thương">Đại học Ngoại thương</a></li>
        </ul>
    </nav>
    <!-- Phần nội dung: Hiển thị bảng nhà trọ theo trường được chọn. -->
    <div id="content">
        <?php
        if (isset($_GET['school'])) { // Kiểm tra tham số school từ URL.
            $school = $_GET['school'];
            $sql = "SELECT * FROM dorms WHERE university = '$school'"; // Truy vấn dữ liệu theo trường.
            $result = mysqli_query($con, $sql);
            // Hiển thị bảng với cột địa chỉ, tình trạng, và form thay đổi.
            echo "<table border='1'>";
            echo "<tr><th>Địa chỉ</th><th>Tình trạng</th><th>Thay đổi</th></tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $address = $row['address'];
                $availability = $row['availability'] ? 'Còn phòng' : 'Hết phòng';
                echo "<tr><td>$address</td><td>$availability</td><td>";
                // Form để cập nhật tình trạng, gửi POST đến update_availability.php.
                echo "<form action='update_availability.php' method='post'>";
                echo "<input type='hidden' name='id' value='$id'>";
                echo "<select name='availability'><option value='1'>Còn phòng</option><option value='0'>Hết phòng</option></select>";
                echo "<button type='submit'>Cập nhật</button>";
                echo "</form></td></tr>";
            }
            echo "</table>";
        }
        ?>
    </div>
    <!-- Phần danh sách liên hệ: Hiển thị tất cả liên hệ từ bảng contacts. -->
    <div id="contacts">
        <h2>Danh sách liên hệ</h2>
        <?php
        $sql = "SELECT * FROM contacts"; // Truy vấn tất cả dữ liệu từ contacts.
        $result = mysqli_query($con, $sql);
        echo "<table border='1'>";
        echo "<tr><th>Họ tên</th><th>SĐT</th><th>Quê quán</th><th>Địa chỉ</th><th>Giá</th><th>Đã liên hệ</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['id'];
            echo "<tr><td>{$row['name']}</td><td>{$row['phone']}</td><td>{$row['hometown']}</td><td>{$row['address']}</td><td>{$row['price']}</td>";
            echo "<td><a href='delete_contact.php?id=$id'>Đã liên hệ</a></td></tr>"; // Link xóa từng liên hệ.
        }
        echo "</table>";
        ?>
    </div>
</body>
</html>
<?php mysqli_close($con); ?> <!-- Đóng kết nối database. -->