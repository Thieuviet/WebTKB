// Biến toàn cục: Lưu chỉ số ảnh hiện tại cho từng slider (không dùng nhiều ở đây, nhưng giữ để mở rộng).
var currentImages = {};

// Hàm showDorms: Tải lại trang với tham số school (không dùng vì dùng PHP GET, nhưng giữ để tương thích).
function showDorms(school) {
    window.location.href = "?school=" + school;
}

// Hàm prevImage: Chuyển ảnh trước trong slider, dùng modulo để vòng lặp.
function prevImage(dormId) {
    var slider = document.getElementById('slider_' + dormId);
    var imgs = slider.getElementsByTagName('img');
    var current = getCurrentIndex(imgs);
    imgs[current].style.display = 'none';
    var prev = (current - 1 + imgs.length) % imgs.length;
    imgs[prev].style.display = 'block';
}

// Hàm nextImage: Chuyển ảnh sau trong slider, tương tự prevImage.
function nextImage(dormId) {
    var slider = document.getElementById('slider_' + dormId);
    var imgs = slider.getElementsByTagName('img');
    var current = getCurrentIndex(imgs);
    imgs[current].style.display = 'none';
    var next = (current + 1) % imgs.length;
    imgs[next].style.display = 'block';
}

// Hàm getCurrentIndex: Tìm chỉ số ảnh đang hiển thị (display: block).
function getCurrentIndex(imgs) {
    for (var i = 0; i < imgs.length; i++) {
        if (imgs[i].style.display === 'block') {
            return i;
        }
    }
    return 0;
}

// Hàm openPopup: Mở modal liên hệ, thiết lập giá trị địa chỉ và tình trạng phòng (enable/disable nút submit).
function openPopup(dormId, address, availability) {
    document.getElementById('popup').style.display = 'block';
    document.getElementById('address').value = address;
    document.querySelector('input[name="area"]').value = address;
    var statusElem = document.getElementById('status');
    var submitBtn = document.getElementById('submitBtn');
    if (availability) {
        statusElem.innerText = 'Còn phòng';
        statusElem.style.color = 'green';
        submitBtn.disabled = false;
    } else {
        statusElem.innerText = 'Hết phòng';
        statusElem.style.color = 'red';
        submitBtn.disabled = true;
    }
}

// Hàm closePopup: Đóng modal liên hệ bằng cách ẩn display.
function closePopup() {
    document.getElementById('popup').style.display = 'none';
}

// Hàm submitContact: Gửi form liên hệ qua AJAX đến contact.php, hiển thị alert thành công và đóng popup.
function submitContact() {
    var form = document.getElementById('contactForm');
    var data = new FormData(form);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "contact.php", true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            alert("Đã liên hệ thành công");
            closePopup();
        }
    };
    xhr.send(data);
}




