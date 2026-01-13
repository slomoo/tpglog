<?php
namespace Tpglog\TpExceptionLog\Model;

use think\Model;
use think\facade\Config;

class ExceptionLogModel extends Model
{
    // 定义数据表名（从配置中读取）
    protected $name;

    // 定义主键
    protected $pk = 'id';

    // 自动时间戳（创建/更新时间）
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    public function __construct(array $data = [])
    {
        parent::__construct($data);
        // 从扩展包配置中读取表名和前缀
        $logConfig = Config::get('exception_log');
        $this->name = $logConfig['database']['prefix'] . $logConfig['database']['table'];
        
        // 若配置了独立数据库连接，覆盖模型的连接配置
        $dbConfig = $logConfig['database'];
        if (!empty($dbConfig['hostname'])) {
            $this->connection = [
                'type' => 'mysql',
                'hostname' => $dbConfig['hostname'],
                'database' => $dbConfig['database'],
                'username' => $dbConfig['username'],
                'password' => $dbConfig['password'],
                'hostport' => $dbConfig['hostport'],
                'charset' => $dbConfig['charset'],
            ];
        }
    }

    /**
     * 新增异常日志
     * @param array $data 日志数据
     * @return bool
     */
    public function addLog(array $data)
    {
        if (!Config::get('exception_log.enable')) {
            return false;
        }
        // 过滤敏感字段
        $data = $this->filterSensitiveField($data);
        return $this->save($data);
    }

    /**
     * 过滤敏感字段
     * @param array $data
     * @return array
     */
    private function filterSensitiveField(array $data)
    {
        $sensitiveFields = Config::get('exception_log.collect.sensitive_fields', []);
        foreach (['get_params', 'post_params'] as $paramKey) {
            if (isset($data[$paramKey]) && is_array($data[$paramKey])) {
                foreach ($sensitiveFields as $field) {
                    if (isset($data[$paramKey][$field])) {
                        $data[$paramKey][$field] = '***';
                    }
                }
            }
        }
        return $data;
    }

    /**
     * 清理过期日志
     * @return int 清理的记录数
     */
    public function cleanExpireLog()
    {
        $expireDays = Config::get('exception_log.clean.expire_days', 90);
        $expireTime = date('Y-m-d H:i:s', strtotime("-$expireDays days"));
        return $this->where('create_time', '<', $expireTime)->delete();
    }

    /**
     * 分页查询异常日志
     * @param array $where 查询条件
     * @param int $page 页码
     * @param int $limit 每页条数
     * @return \think\Paginator
     */
    public function getLogList(array $where = [], int $page = 1, int $limit = 20)
    {
        return $this->where($where)->order('create_time', 'desc')->paginate([
            'page' => $page,
            'list_rows' => $limit
        ]);
    }
}