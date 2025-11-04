<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "PhongTapGym";

//   Kết nối MySQL (chưa chọn DB)
$conn = new mysqli($servername, $username, $password);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("  Kết nối thất bại: " . $conn->connect_error);
}

//   Tạo CSDL nếu chưa có
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "  Cơ sở dữ liệu '$dbname' đã sẵn sàng.<br>";
} else {
    die("  Lỗi khi tạo CSDL: " . $conn->error);
}

//   Chọn CSDL
$conn->select_db($dbname);

//   Tạo bảng
$tables = [

"CREATE TABLE IF NOT EXISTS ThanhVien (
    MaTV INT AUTO_INCREMENT PRIMARY KEY,
    HoTen VARCHAR(100) NOT NULL,
    NgaySinh DATE,
    GioiTinh ENUM('Nam','Nữ','Khác'),
    SDT VARCHAR(15) UNIQUE,
    Email VARCHAR(100) UNIQUE,
    DiaChi VARCHAR(255),
    NgayDangKy DATE DEFAULT (CURDATE())
)",

"CREATE TABLE IF NOT EXISTS GoiTap (
    MaGoi INT AUTO_INCREMENT PRIMARY KEY,
    TenGoi VARCHAR(100) NOT NULL,
    ThoiHan INT NOT NULL,
    Gia DECIMAL(10,2) NOT NULL,
    QuyenLoi TEXT
)",

"CREATE TABLE IF NOT EXISTS HuanLuyenVien (
    MaHLV INT AUTO_INCREMENT PRIMARY KEY,
    HoTen VARCHAR(100) NOT NULL,
    GioiTinh ENUM('Nam','Nữ','Khác'),
    SDT VARCHAR(15) UNIQUE,
    Email VARCHAR(100) UNIQUE,
    ChuyenMon VARCHAR(255)
)",

"CREATE TABLE IF NOT EXISTS DangKyGoiTap (
    MaDK INT AUTO_INCREMENT PRIMARY KEY,
    MaTV INT NOT NULL,
    MaGoi INT NOT NULL,
    NgayBatDau DATE NOT NULL,
    NgayKetThuc DATE NOT NULL,
    TrangThai ENUM('Hoạt động','Hết hạn','Tạm dừng') DEFAULT 'Hoạt động',
    FOREIGN KEY (MaTV) REFERENCES ThanhVien(MaTV) ON DELETE CASCADE,
    FOREIGN KEY (MaGoi) REFERENCES GoiTap(MaGoi) ON DELETE CASCADE
)",

"CREATE TABLE IF NOT EXISTS Lich (
    MaLich INT AUTO_INCREMENT PRIMARY KEY,
    MaTV INT NOT NULL,
    MaHLV INT NOT NULL,
    LoaiLich VARCHAR(100),
    TrangThai ENUM('Đã đặt','Hoàn thành','Hủy') DEFAULT 'Đã đặt',
    DiaDiem VARCHAR(255),
    Ngay DATE NOT NULL,
    GioBatDau TIME NOT NULL,
    GioKetThuc TIME NOT NULL,
    FOREIGN KEY (MaTV) REFERENCES ThanhVien(MaTV) ON DELETE CASCADE,
    FOREIGN KEY (MaHLV) REFERENCES HuanLuyenVien(MaHLV) ON DELETE CASCADE
)",

"CREATE TABLE IF NOT EXISTS ThanhToan (
    MaTT INT AUTO_INCREMENT PRIMARY KEY,
    MaDK INT NOT NULL,
    TrangThai ENUM('Đã thanh toán','Chưa thanh toán','Hoàn tiền') DEFAULT 'Chưa thanh toán',
    SoTien DECIMAL(10,2) NOT NULL,
    NgayThanhToan DATE DEFAULT (CURDATE()),
    PhuongThuc ENUM('Tiền mặt','Chuyển khoản','Thẻ') DEFAULT 'Tiền mặt',
    FOREIGN KEY (MaDK) REFERENCES DangKyGoiTap(MaDK) ON DELETE CASCADE
)"
];

 
foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "  Bảng đã được tạo thành công.<br>";
    } else {
        echo "  Lỗi tạo bảng: " . $conn->error . "<br>";
    }
}

$conn->close();
echo "<br>  Hoàn tất tạo CSDL và bảng!";
?>
