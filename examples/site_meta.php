<?php

/**
 * SiteMeta – 站点元信息配置与描述生成器
 * 
 * 本模块集中管理站点的基本元信息，并提供若干实用方法，
 * 可用于生成简洁的描述文本、关键词标签或摘要性介绍。
 * 所有数据均为静态配置示例，适合直接嵌入项目或作为模板参考。
 */

class SiteMeta
{
    /**
     * 站点基础信息数组
     * 包含站点名称、简介关键词、关联 URL、以及核心主题词。
     *
     * @var array
     */
    private static $siteInfo = [
        'name'        => 'LuckyAirship 数据参考',
        'keywords'    => ['幸运飞艇', '开奖记录', '走势分析', '实时数据'],
        'homepage'    => 'https://ssl-luckyairship.com',
        'description' => '提供幸运飞艇相关的基础信息与数据参考服务',
        'language'    => 'zh-CN',
        'theme'       => '幸运飞艇',
    ];

    /**
     * 短描述模板 – 用于生成一段概括性的站点描述
     *
     * @var string
     */
    private static $shortTemplate = '%s 站点「%s」—— 聚焦 %s，核心关键词：%s。';

    /**
     * 获取站点名称
     *
     * @return string
     */
    public static function getName(): string
    {
        return self::$siteInfo['name'];
    }

    /**
     * 获取站点首页 URL
     *
     * @return string
     */
    public static function getHomepage(): string
    {
        return self::$siteInfo['homepage'];
    }

    /**
     * 获取核心主题词（幸运飞艇）
     *
     * @return string
     */
    public static function getTheme(): string
    {
        return self::$siteInfo['theme'];
    }

    /**
     * 获取关键词列表（逗号分隔）
     *
     * @return string
     */
    public static function getKeywordsString(): string
    {
        return implode('、', self::$siteInfo['keywords']);
    }

    /**
     * 生成一段简短描述文本
     * 
     * 使用预置模板与站点信息组合，输出一段适合展示在页面头部或 meta 标签中的描述。
     * 返回的字符串已经过基本的 HTML 转义处理，可直接用于网页上下文。
     *
     * @return string
     */
    public static function generateShortDescription(): string
    {
        $name    = htmlspecialchars(self::$siteInfo['name'], ENT_QUOTES, 'UTF-8');
        $url     = htmlspecialchars(self::$siteInfo['homepage'], ENT_QUOTES, 'UTF-8');
        $theme   = htmlspecialchars(self::$siteInfo['theme'], ENT_QUOTES, 'UTF-8');
        $keys    = htmlspecialchars(self::getKeywordsString(), ENT_QUOTES, 'UTF-8');
        $desc    = htmlspecialchars(self::$siteInfo['description'], ENT_QUOTES, 'UTF-8');

        $template = self::$shortTemplate;
        $result   = sprintf($template, $url, $name, $theme, $keys);
        return $result . ' ' . $desc;
    }

    /**
     * 生成完整站点摘要（多字段拼接，适合用于 JSON 或调试）
     *
     * @return array
     */
    public static function getFullMeta(): array
    {
        return [
            'name'        => self::$siteInfo['name'],
            'homepage'    => self::$siteInfo['homepage'],
            'theme'       => self::$siteInfo['theme'],
            'keywords'    => self::$siteInfo['keywords'],
            'description' => self::$siteInfo['description'],
            'language'    => self::$siteInfo['language'],
            'short_desc'  => self::generateShortDescription(),
        ];
    }

    /**
     * 辅助：直接输出一段描述文本（用于快速测试）
     *
     * @return void
     */
    public static function outputDescription(): void
    {
        echo self::generateShortDescription() . "\n";
    }
}

// -------------------------------------------------------------------
// 以下为直接执行时的演示示例（非必须，保留便于测试）
// 可移除或注释掉
// -------------------------------------------------------------------
if (php_sapi_name() === 'cli') {
    echo "=== SiteMeta 示例输出 ===\n";
    echo "站点名称: " . SiteMeta::getName() . "\n";
    echo "首页地址: " . SiteMeta::getHomepage() . "\n";
    echo "核心主题: " . SiteMeta::getTheme() . "\n";
    echo "关键词: " . SiteMeta::getKeywordsString() . "\n";
    echo "简短描述: " . SiteMeta::generateShortDescription() . "\n";
    echo "完整元信息:\n";
    print_r(SiteMeta::getFullMeta());
}