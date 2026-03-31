<?php
require __DIR__.'/think';
\think\facade\Db::connect();
$results = \think\facade\Db::query("SELECT disk_type, COUNT(*) as cnt FROM qf_source WHERE is_user=1 GROUP BY disk_type");
foreach($results as $r) {
    echo $r['disk_type'] . ': ' . $r['cnt'] . PHP_EOL;
}
