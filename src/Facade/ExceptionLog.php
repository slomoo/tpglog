<?php
namespace Tpglog\TpExceptionLog\Facade;

use think\Facade;

// 门面类的作用是让 TP 项目中可以通过Tpglog\TpExceptionLog\Facade\ExceptionLog::collect($e)快速调用服务类，无需手动实例化。
/**
 * @method static bool collect(\Exception $e) 收集并入库异常日志
 * @method static int cleanExpireLog() 手动清理过期日志
 * @method static \think\Paginator getLogList(array $where = [], int $page = 1, int $limit = 20) 分页查询异常日志
 */
class ExceptionLog extends Facade
{
    /**
     * 获取当前Facade对应类名（或已经绑定的容器标识）
     * @return string
     */
    protected static function getFacadeClass()
    {
        return \Tpglog\TpExceptionLog\Service\ExceptionLogService::class;
    }
}