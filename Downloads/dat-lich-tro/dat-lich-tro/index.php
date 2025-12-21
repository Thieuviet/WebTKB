<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Liên hệ đặt lịch phòng trọ</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <!-- Phần header: Hiển thị logo của trang web. -->
    <header>
        <img src="logo.jpg" alt="Logo"> <!-- Chú thích: Bạn cần điền ảnh logo.jpg vào thư mục gốc dự án (cùng cấp với file index.php). Nếu không có ảnh, thay bằng đường dẫn ảnh khác hoặc xóa thẻ img này. -->
    </header>
    <!-- Phần menu: Danh sách các trường đại học dưới dạng liên kết, khi click sẽ tải trang với tham số ?school=ten_truong. -->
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
    <!-- Phần nội dung chính: Hiển thị các nhà trọ dựa trên trường được chọn từ URL. -->
    <div id="content">
        <?php
        // Kiểm tra nếu có tham số school từ URL (khi click menu).
        if (isset($_GET['school'])) {
            $school = $_GET['school'];
            // Câu lệnh SQL: Lấy dữ liệu nhà trọ từ bảng dorms theo university (tên trường).
            $sql = "SELECT * FROM dorms WHERE university = '$school'";
            $result = mysqli_query($con, $sql);
            // Lặp qua kết quả truy vấn và hiển thị từng nhà trọ.
            while ($row = mysqli_fetch_assoc($result)) {
                $dorm_id = $row['id'];
                $address = $row['address'];
                $availability = $row['availability'];
                echo "<div class='dorm'>";
                echo "<h2>$address</h2>";
                // Phần slider ảnh: Hiển thị 5 ảnh từ thư mục images/ten_truong (thay khoảng trắng bằng _).
                echo "<div class='slider' id='slider_$dorm_id'>";
                $folder = str_replace(' ', '_', $school);
                for ($i=1; $i<=5; $i++) {
                    echo "<img src='images/$folder/img$i.jpg' alt='Ảnh $i'>";  
                    // Chú thích: Bạn cần tạo thư mục images/$folder (ví dụ: images/Dai_hoc_Mo_Dia_chat) và điền ảnh img1.jpg đến img5.jpg vào đó. Ảnh nên là JPG, kích thước phù hợp (ví dụ: 800x600). Nếu không có ảnh, slider sẽ không hiển thị. !-->               
                }
                echo "</div>";
                echo "<button onclick='prevImage($dorm_id)'>Prev</button>";
                echo "<button onclick='nextImage($dorm_id)'>Next</button>";
                echo "<p>Giá tiền: 1 triệu, 3 triệu, 5 triệu</p>";
                // Hiển thị tình trạng phòng: Văn bản và màu sắc dựa trên availability.
                $status_text = $availability ? "Còn phòng" : "Hết phòng";
                $status_color = $availability ? "green" : "red";
                echo "<button onclick='openPopup($dorm_id, \"$address\", $availability)'>Đặt lịch hẹn</button>";
                echo "<span style='color: $status_color;'>$status_text</span>";
                echo "</div>";
            }
        }
        ?>
    </div>
    <!-- Phần popup form liên hệ: Modal form để đặt lịch, ban đầu ẩn (display: none). -->
    <div id="popup" class="modal">
        <div class="modal-content">
            <span onclick="closePopup()" class="close">&times;</span>
            <form id="contactForm">
                <input type="hidden" id="address" name="address">
                <div>Họ và tên:<input type="text" name="name"></div> <br>
                <div>Số điện thoại:<input type="text" name="phone"></div> <br>
                <div>Quê quán:<input type="text" name="hometown"> </div> <br>
                <div>Khu vực thuê trọ:<input type="text" name="area" readonly></div> <br>
                <div>Giá tiền mong muốn:</div>
                <select name="price">
                    <option>1 triệu</option>
                    <option>3 triệu</option>
                    <option>5 triệu</option>
                </select> <br>
                <button type="button" id="submitBtn" onclick="submitContact()">Liên hệ</button>
                <span id="status"></span>
            </form>
        </div>
    </div>
    <!-- Phần footer: Thông tin công ty và nút để mở form đăng nhập admin. -->
    <footer>
        <p>Thông tin công ty thuê trọ: Công ty ABC, Hà Nội.</p>
        <button onclick="showLogin()">Tôi là admin</button>
    </footer>
    <!-- Phần modal đăng nhập: Modal form đăng nhập admin, ban đầu ẩn. -->
  <div id="loginModal" class="modal">
    <div class="modal-content">
        <span onclick="closeLogin()" class="close">&times;</span>
       <script>
        // Hàm showLogin: Mở modal đăng nhập admin.
    function showLogin() {
    document.getElementById('loginModal').style.display = 'block';
}
        function closeLogin() {
    document.getElementById('loginModal').style.display = 'none';
}
         </script>
            <form action="login.php" method="post">
                <div>Username:</div> <input type="text" name="username"><br>
                <div>Password:</div> <input type="password" name="password"><br>
                <button type="submit">Đăng nhập</button>
            </form>
        </div>
    </div>
<?php
// Đóng kết nối.
mysqli_close($con); ?>
</body>
</html>
