#!/bin/bash

# 剧悦搜索 - API增强部署脚本
# 用于快速部署和验证新增功能

PROJECT_DIR="D:\phpstudy_pro\WWW"

echo "=================================================="
echo "  剧悦搜索 API 增强部署"
echo "  日期: 2026-03-29"
echo "=================================================="
echo ""

# 步骤1: 清除缓存
echo "[1/4] 清除 ThinkPHP 缓存..."
if [ -d "$PROJECT_DIR/runtime" ]; then
    rm -rf "$PROJECT_DIR/runtime/cache"
    rm -rf "$PROJECT_DIR/runtime/log"
    echo "✅ 缓存已清除"
else
    echo "⚠️  Runtime目录不存在"
fi

# 步骤2: 验证文件
echo ""
echo "[2/4] 验证新增文件..."

FILES=(
    "$PROJECT_DIR/app/api/controller/TgResource.php"
    "$PROJECT_DIR/app/api/controller/MultiSource.php"
    "$PROJECT_DIR/route/app.php"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "✅ $file"
    else
        echo "❌ $file (缺失!)"
    fi
done

# 步骤3: 检查PHP语法
echo ""
echo "[3/4] 检查 PHP 语法..."

if command -v php &> /dev/null; then
    php -l "$PROJECT_DIR/app/api/controller/TgResource.php" > /dev/null 2>&1 && \
        echo "✅ TgResource.php 语法正确" || \
        echo "❌ TgResource.php 语法错误"
    
    php -l "$PROJECT_DIR/app/api/controller/MultiSource.php" > /dev/null 2>&1 && \
        echo "✅ MultiSource.php 语法正确" || \
        echo "❌ MultiSource.php 语法错误"
else
    echo "⚠️  PHP 命令未找到"
fi

# 步骤4: 建议信息
echo ""
echo "[4/4] 部署完成"
echo "=================================================="
echo ""
echo "✅ 新增功能："
echo "  • TG资源爬虫: GET /api/tgresource/search?keyword=xxx"
echo "  • 多源API搜索: POST /api/multisource/search"
echo "  • 获取数据源: GET /api/multisource/sources"
echo ""
echo "🔧 修复内容："
echo "  • 搜索返回转存失败的原始链接"
echo "  • 添加 transfer_status 字段标记转存状态"
echo ""
echo "📝 建议操作："
echo "  1. 清除浏览器缓存"
echo "  2. 重启 PHP-FPM 或 Apache"
echo "  3. 重新加载 http://localhost/"
echo ""
echo "🧪 测试方式："
echo "  1. 运行: php $PROJECT_DIR/test_api.php"
echo "  2. 或使用 curl 测试各个端点"
echo ""
echo "📖 文档位置："
echo "  • $PROJECT_DIR/API_ENHANCEMENT.md"
echo "  • $PROJECT_DIR/test_api.php"
echo ""
echo "=================================================="

# 可选: 自动重启 PHP
if command -v service &> /dev/null; then
    echo ""
    read -p "是否重启 PHP-FPM? (y/n): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        echo "重启中..."
        service php-fpm restart 2>&1 | grep -q "OK" && \
            echo "✅ PHP-FPM 已重启" || \
            echo "⚠️  重启可能失败，请手动检查"
    fi
fi

echo ""
echo "✨ 部署脚本执行完成！"
