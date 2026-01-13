<?php
// 异常日志后台路由配置
use think\facade\Route;

// 路由分组：前缀+中间件（可根据实际需求添加登录/权限中间件）
Route::group('exception-log', function () {
    // 日志列表页
    Route::get('index', 'Tpglog\TpExceptionLog\Controller\ExceptionLogController@index');
    // 日志详情页
    Route::get('detail/:id', 'Tpglog\TpExceptionLog\Controller\ExceptionLogController@detail');
    // 清理过期日志
    Route::post('clean-expire', 'Tpglog\TpExceptionLog\Controller\ExceptionLogController@cleanExpire');
    // 批量删除日志
    Route::post('batch-delete', 'Tpglog\TpExceptionLog\Controller\ExceptionLogController@batchDelete');
})->middleware([]); // 如需权限控制，可在此添加后台登录中间件，如：app\middleware\Auth::class