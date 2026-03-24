<?php
// 文件上传配置
$uploadDir = 'uploads/';
$allowedTypes = ['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
$maxSize = 5 * 1024 * 1024; // 5MB

// 创建上传目录
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// 处理上传
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['data_file'])) {
    $file = $_FILES['data_file'];
    
    // 验证文件
    if ($file['error'] === UPLOAD_ERR_OK) {
        if (!in_array($file['type'], $allowedTypes)) {
            die("只允许上传CSV/Excel文件");
        }
        
        if ($file['size'] > $maxSize) {
            die("文件大小不能超过5MB");
        }
        
        // 移动文件
        $destination = $uploadDir . time() . '_' . basename($file['name']);
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            echo "文件上传成功: " . $destination;
        } else {
            echo "文件上传失败";
        }
    }
}
?>