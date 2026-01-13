<?php
namespace Tpglog\TpExceptionLog\Controller;

// 替换：TP6 无 think\Controller，改用 think\facade\View + 原生控制器逻辑
use think\facade\View;
use think\facade\Config;
use think\facade\Request; // 新增：TP6 推荐用门面获取请求
use Tpglog\TpExceptionLog\Facade\ExceptionLog;

// 移除继承 think\Controller，改为普通类
class ExceptionLogController 
{
    /**
     * 异常日志列表页
     * @return string
     */
    public function index()
    {
        // 获取查询条件：改用 Request 门面替代 $this->request
        $where = [];
        $file = Request::get('file', '');
        $message = Request::get('message', '');
        $startTime = Request::get('start_time', '');
        $endTime = Request::get('end_time', '');
        
        // 组装查询条件（逻辑不变）
        if (!empty($file)) {
            $where[] = ['file', 'like', "%{$file}%"];
        }
        if (!empty($message)) {
            $where[] = ['message', 'like', "%{$message}%"];
        }
        if (!empty($startTime) && !empty($endTime)) {
            $where[] = ['create_time', 'between', [$startTime, $endTime]];
        }
        
        // 分页查询日志（逻辑不变）
        $page = Request::get('page', 1);
        $limit = Request::get('limit', 20);
        $logList = ExceptionLog::getLogList($where, $page, $limit);
        
        // 赋值模板变量（逻辑不变）
        View::assign([
            'logList' => $logList,
            'total' => $logList->total(),
            'page' => $logList->currentPage(),
            'limit' => $limit,
            'searchParams' => Request::get() // 替换 $this->request->get()
        ]);
        
        return View::fetch('exception_log/index');
    }

    /**
     * 查看异常日志详情
     * @param int $id 日志ID
     * @return string
     */
    public function detail($id)
    {
        $logModel = new \Tpglog\TpExceptionLog\Model\ExceptionLogModel();
        $logInfo = $logModel->find($id);
        
        if (empty($logInfo)) {
            // TP6 无 $this->error，改用直接抛出异常（或返回提示）
            throw new \Exception('日志记录不存在', 404);
        }
        
        // 解析JSON格式的参数（逻辑不变）
        foreach (['get_params', 'post_params', 'cookie', 'session', 'server'] as $paramKey) {
            if (!empty($logInfo[$paramKey])) {
                $logInfo[$paramKey] = json_decode($logInfo[$paramKey], true);
            }
        }
        
        View::assign('logInfo', $logInfo);
        return View::fetch('exception_log/detail');
    }

    /**
     * 手动清理过期日志
     * @return \think\response\Json
     */
    public function cleanExpire()
    {
        try {
            $delCount = ExceptionLog::cleanExpireLog();
            return json([ // TP6 全局函数 json() 可直接用
                'code' => 0,
                'msg' => "成功清理{$delCount}条过期日志",
                'data' => []
            ]);
        } catch (\Exception $e) {
            return json([
                'code' => 1,
                'msg' => '清理失败：'.$e->getMessage(),
                'data' => []
            ]);
        }
    }

    /**
     * 批量删除日志
     * @return \think\response\Json
     */
    public function batchDelete()
    {
        $ids = Request::post('ids', ''); // 替换 $this->request->post()
        if (empty($ids)) {
            return json([
                'code' => 1,
                'msg' => '请选择要删除的日志',
                'data' => []
            ]);
        }
        
        $ids = explode(',', $ids);
        $logModel = new \Tpglog\TpExceptionLog\Model\ExceptionLogModel();
        $delCount = $logModel->whereIn('id', $ids)->delete();
        
        return json([
            'code' => 0,
            'msg' => "成功删除{$delCount}条日志",
            'data' => []
        ]);
    }
}