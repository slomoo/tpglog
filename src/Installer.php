<?php

namespace Tpglog\TpExceptionLog;

use Composer\Script\Event;

class Installer
{
    /**
     * 自动拷贝异常日志配置文件到ThinkPHP项目config目录
     *
     * @param \Composer\Script\Event $event
     */
    public static function copyConfigFile($event)
    {
        // 获取项目根目录（vendor目录的上层）
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        $projectRoot = dirname($vendorDir);
        
        // 检测是否为ThinkPHP项目（核心标识文件）
        $isThinkPHP = file_exists($projectRoot . '/think') 
            && file_exists($projectRoot . '/config') 
            && file_exists($projectRoot . '/vendor/topthink/framework');
        
        if (!$isThinkPHP) {
            $event->getIO()->write('<info>非ThinkPHP项目，跳过exception_log.php配置文件拷贝</info>');
            return;
        }

        // 定义源文件和目标文件路径
        $sourceFile = __DIR__ . '/Config/exception_log.php';
        $targetFile = $projectRoot . '/config/exception_log.php';

        // 拷贝文件（若目标文件已存在，可选择跳过/覆盖，此处默认覆盖）
        if (file_exists($sourceFile)) {
            if (copy($sourceFile, $targetFile)) {
                $event->getIO()->write('<info>✅ exception_log.php配置文件已成功拷贝到项目config目录</info>');
            } else {
                $event->getIO()->write('<error>❌ exception_log.php配置文件拷贝失败，请检查项目config目录写入权限</error>');
            }
        } else {
            $event->getIO()->write('<error>❌ 源配置文件不存在：' . $sourceFile . '</error>');
        }
    }
    /**
     * 自动拷贝迁移文件到ThinkPHP项目database/migrations目录
     *
     * @param \Composer\Script\Event $event
     */
    public static function copyMigrationFiles($event)
    {
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        $projectRoot = dirname($vendorDir);
        
        // 检测ThinkPHP项目
        $isThinkPHP = file_exists($projectRoot . '/think') && file_exists($projectRoot . '/database');
        // 检测ThinkPHP项目
        $isThinkPHP = file_exists($projectRoot . '/think') && file_exists($projectRoot . '/database');
        if (!$isThinkPHP) {
            $event->getIO()->write('<info>非ThinkPHP项目，跳过迁移文件拷贝</info>');
            return;
        }

        // 迁移文件源目录和目标目录
        $sourceDir = __DIR__ . '/database/migrations/';
        $targetDir = $projectRoot . '/database/migrations/';

        // 确保目标目录存在
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // 遍历拷贝所有迁移文件
        $files = glob($sourceDir . '*.php');
        if (empty($files)) {
            $event->getIO()->write('<info>未检测到迁移文件，跳过拷贝</info>');
            return;
        }

        foreach ($files as $file) {
            $fileName = basename($file);
            $targetFile = $targetDir . $fileName;
            
            if (copy($file, $targetFile)) {
                $event->getIO()->write("<info>✅ 迁移文件 {$fileName} 已拷贝到项目migrations目录</info>");
            } else {
                $event->getIO()->write("<error>❌ 迁移文件 {$fileName} 拷贝失败</error>");
            }
        }
    }
}