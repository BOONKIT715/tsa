<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dental_system');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("❌ 数据库连接失败: " . mysqli_connect_error());
} else {
    echo "✅ 数据库连接成功！<br><hr>";
}

// 测试查询
$sql = "SELECT s.*, c.category_name 
        FROM services s 
        LEFT JOIN categories c ON s.category_id = c.category_id";

$result = mysqli_query($conn, $sql);

if ($result) {
    $count = mysqli_num_rows($result);
    echo "✅ 查询成功！找到了 $count 个服务。<br>";
    
    if ($count > 0) {
        echo "<h3>数据预览：</h3>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "服务名: " . $row['service_name'] . " | 价格: " . $row['price'] . " | 时长: " . $row['duration'] . "<br>";
        }
    } else {
        echo "⚠️ 查询没报错，但是没有数据 (0 rows)。请去数据库添加服务。";
    }
} else {
    echo "❌ 查询失败: " . mysqli_error($conn);
}
?>