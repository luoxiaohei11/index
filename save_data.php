<?php
// 设置响应头为JSON格式
header('Content-Type: application/json; charset=utf-8');

// 检查请求方法是否为POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => '只接受POST请求']);
    exit;
}

// 获取POST数据
$gender = isset($_POST['gender']) ? htmlspecialchars(trim($_POST['gender'])) : '';
$relationship = isset($_POST['relationship']) ? htmlspecialchars(trim($_POST['relationship'])) : '';
$description = isset($_POST['description']) ? htmlspecialchars(trim($_POST['description'])) : '';
$other_impression = isset($_POST['other_impression']) ? htmlspecialchars(trim($_POST['other_impression'])) : '';

// 处理印象数据
$impressions = [];
if (isset($_POST['impression']) && is_array($_POST['impression'])) {
    foreach ($_POST['impression'] as $impression) {
        $impressions[] = htmlspecialchars(trim($impression));
    }
}

// 验证必填字段
if (empty($gender) || empty($relationship)) {
    http_response_code(400);
    echo json_encode(['error' => '性别和关系是必填字段']);
    exit;
}

// 创建数据数组
$data = [
    'gender' => $gender,
    'relationship' => $relationship,
    'impressions' => $impressions,
    'other_impression' => $other_impression,
    'description' => $description,
    'timestamp' => date('Y-m-d H:i:s'),
    'ip_address' => $_SERVER['REMOTE_ADDR']
];

// 将数据转换为JSON格式
$jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// 生成文件名
$filename = 'evaluation_data_' . date('Y-m-d') . '.json';

// 确保目录存在
if (!is_dir('data')) {
    mkdir('data', 0755, true);
}

// 保存数据到文件
$filepath = 'data/' . $filename;
if (file_put_contents($filepath, $jsonData . PHP_EOL, FILE_APPEND | LOCK_EX)) {
    echo json_encode([
        'success' => true,
        'message' => '数据保存成功！',
        'data' => $data
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => '数据保存失败，请稍后重试']);
}
?>