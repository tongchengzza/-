<?php
// Test if Quark links are accessible
$quarkLinks = [
    'id 280' => 'https://pan.quark.cn/s/0043966e17db',
    'id 262' => 'https://pan.quark.cn/s/7f1985bc3558',
    'id 260' => 'https://pan.quark.cn/s/70095bf38029',
];

foreach ($quarkLinks as $id => $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36'
    ]);
    
    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    echo "$id: $url\n";
    echo "HTTP: $httpcode, Error: $error\n";
    
    if ($httpcode == 200) {
        $isValid = strpos($response, '文件已失效') === false && 
                   strpos($response, '已失效') === false &&
                   strpos($response, '不存在') === false;
        echo "Valid: " . ($isValid ? 'YES' : 'NO/EXPIRED') . "\n";
    }
    echo "\n";
}
