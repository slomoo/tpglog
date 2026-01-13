<?php
// 扩展包服务注册文件，确保路由和配置正常加载
use think\Facade\App;

// 加载异常日志路由文件
$routeFile = App::getRootPath() . 'vendor/tpglog/tp-exception-log/src/route/exception_log.php';
if (file_exists($routeFile)) {
    require $routeFile;
}

// 返回服务提供者（后续扩展可用）
return [
    'providers' => [
        // 若有自定义服务提供者，可在此注册，示例：
        // Tpglog\TpExceptionLog\Service\ExceptionLogService::class,
    ],
];