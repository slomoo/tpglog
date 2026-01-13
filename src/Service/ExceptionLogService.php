<?php
namespace Tpglog\TpExceptionLog\Service;

use Exception;
use think\facade\Config;
use think\facade\Request;
use Tpglog\TpExceptionLog\Model\ExceptionLogModel;

class ExceptionLogService
{
    /**
     * 异常日志模型实例
     * @var ExceptionLogModel
     */
    protected $logModel;

    public function __construct()
    {
        $this->logModel = new ExceptionLogModel();
        // 自动清理过期日志（每次收集日志时触发，也可通过命令行单独执行）
        if (Config::get('exception_log.clean.auto_clean')) {
            $this->logModel->cleanExpireLog();
        }
    }

    /**
     * 收集并入库异常日志
     * @param Exception $e 异常实例
     * @return bool
     */
    public function collect(Exception $e)
    {
        // 功能关闭则直接返回
        if (!Config::get('exception_log.enable')) {
            return false;
        }

        // 组装异常日志数据
        $logData = $this->buildLogData($e);
        
        // 调用模型入库
        return $this->logModel->addLog($logData);
    }

    /**
     * 组装异常日志数据
     * @param Exception $e
     * @return array
     */
    private function buildLogData(Exception $e)
    {
        $collectConfig = Config::get('exception_log.collect');
        $request = Request::instance();

        return [
            // 异常基础信息
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'code' => $e->getCode(),
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(), // 异常追踪栈
            // 请求信息
            'url' => $request->url(true),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->header('user-agent', ''),
            // 请求参数（按需收集）
            'get_params' => $collectConfig['get_params'] ? json_encode($request->get()) : '',
            'post_params' => $collectConfig['post_params'] ? json_encode($request->post()) : '',
            'cookie' => $collectConfig['cookie'] ? json_encode($request->cookie()) : '',
            'session' => $collectConfig['session'] ? json_encode($request->session()) : '',
            'server' => $collectConfig['server'] ? json_encode($request->server()) : '',
        ];
    }

    /**
     * 手动清理过期日志（供外部调用）
     * @return int
     */
    public function cleanExpireLog()
    {
        return $this->logModel->cleanExpireLog();
    }

    /**
     * 分页查询异常日志（供后台分析使用）
     * @param array $where 查询条件（如：file、message、create_time等）
     * @param int $page 页码
     * @param int $limit 每页条数
     * @return \think\Paginator
     */
    public function getLogList(array $where = [], int $page = 1, int $limit = 20)
    {
        return $this->logModel->getLogList($where, $page, $limit);
    }
}