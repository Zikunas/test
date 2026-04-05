<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Bạn chưa đăng nhập'
    ]);
    exit;
}

if (!isset($_POST['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Thiếu ID bài viết'
    ]);
    exit;
}

$blogId = (int)$_POST['id'];
$userId = (int)$_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "banh_store");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi kết nối DB'
    ]);
    exit;
}

/* Xóa comments */
$stmt = $conn->prepare("DELETE FROM comments WHERE blog_id=?");
$stmt->bind_param("i", $blogId);
$stmt->execute();

/* Xóa likes */
$stmt = $conn->prepare("DELETE FROM likes WHERE blog_id=?");
$stmt->bind_param("i", $blogId);
$stmt->execute();

/* Xóa blog (chỉ chủ bài) */
$stmt = $conn->prepare("DELETE FROM blogs WHERE id=? AND author_id=?");
$stmt->bind_param("ii", $blogId, $userId);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode([
        'success' => true,
        'message' => 'Đã xóa bài viết thành công'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Không tìm thấy bài viết hoặc bạn không có quyền'
    ]);
}

$conn->close();
