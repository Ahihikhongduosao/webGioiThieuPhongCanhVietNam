<?php
// Kiểm tra nếu form đã được submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $name = isset($_POST['name']) ? $_POST['name'] : 'Không có tên';
    $email = isset($_POST['email']) ? $_POST['email'] : 'Không có email';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : 'Không có số điện thoại';
    $message = isset($_POST['message']) ? $_POST['message'] : 'Không có tin nhắn';
    
    // Định dạng dữ liệu để lưu
    $data = "Thời gian: " . date("Y-m-d H:i:s") . "\n";
    $data .= "Họ và tên: " . $name . "\n";
    $data .= "Email: " . $email . "\n";
    $data .= "Số điện thoại: " . $phone . "\n";
    $data .= "Nội dung tin nhắn: " . $message . "\n";
    $data .= "----------------------------------------\n\n";
    
    // Lưu dữ liệu vào file
    file_put_contents("Email_contact.txt", $data, FILE_APPEND);
    
    // Chuyển hướng người dùng sau khi lưu thành công
    header("Location: contact.html?success=1");
    exit();
}
else {
    // Nếu không phải POST request, chuyển hướng về trang liên hệ
    header("Location: contact.html");
    exit();
}
?>