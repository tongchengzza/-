<?php
// 测试各种路径计算

// 模拟 Tool.php 的位置
$toolDir = 'D:\phpstudy_pro\WWW\app\api\controller';
echo "__DIR__: $toolDir" . PHP_EOL;
echo "dirname(__DIR__): " . dirname($toolDir) . PHP_EOL;
echo "dirname(__DIR__, 2): " . dirname($toolDir, 2) . PHP_EOL;
echo "dirname(__DIR__, 3): " . dirname($toolDir, 3) . PHP_EOL;
echo "dirname(__DIR__, 4): " . dirname($toolDir, 4) . PHP_EOL;
echo PHP_EOL;
echo "我们需要的: D:\\phpstudy_pro\\WWW" . PHP_EOL;
?>