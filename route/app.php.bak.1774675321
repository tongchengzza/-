<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;

Route::get('think', function () {
    return 'hello,ThinkPHP6!';
});

// 直接搜索接口
Route::post('api/direct/search', 'api.direct.Search/search');

// 转存接口
Route::post('api/transfer/save', [app\api\controller\Transfer::class, 'save']);

// 自动清理百度网盘
Route::post('api/transfer/cleanup', [app\api\controller\Transfer::class, 'cleanup']);

// 工具接口（搜索）
Route::post('api/tool/Qsearch', [app\api\controller\Tool::class, 'Qsearch']);

// 转存接口
Route::post('api/other/save_url', [app\api\controller\Other::class, 'save_url']);



