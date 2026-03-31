# 剧悦搜索 API 增强文档

**更新日期**: 2026-03-29  
**版本**: v2.1  
**改进**: 修复搜索逻辑 + 新增TG资源 + 多源API聚合

---

## 📋 概述

本次更新解决了以下问题：

1. **搜索返回为空** → ✅ 修复：现在返回转存失败的原始链接
2. **资源不足** → ✅ 新增：TG资源爬虫 + 多源API聚合
3. **单一数据源** → ✅ 改进：支持8+个免费API源并行搜索

---

## 🔧 核心改进

### 1. 搜索逻辑修复

**问题**: `all_search()` 方法中，转存失败的链接被直接跳过，导致搜索结果为空。

**修复**:
```php
// 修改前（只返回已转存的）
if (empty($transferredUrl) || $transferredUrl === $item['url']) {
    continue;  // ❌ 跳过转存失败的
}

// 修改后（返回转存失败的原始链接）
$finalUrl = !empty($transferredUrl) ? $transferredUrl : $originalUrl;  // ✅ 总是返回链接

// 标记转存状态，客户端可根据需要处理
'transfer_status' => !empty($transferredUrl) ? 'success' : 'pending'
```

**文件**: `D:\phpstudy_pro\WWW\app\api\controller\Other.php`

---

### 2. TG资源爬虫

**新增文件**: `D:\phpstudy_pro\WWW\app\api\controller\TgResource.php`

**功能**:
- 从Telegram公开频道抓取资源链接
- 从公开API聚合资源
- 支持结果缓存（30-60分钟）

**支持的TG频道**:
- https://t.me/s/shortdrama_resources
- https://t.me/s/dramamovie
- https://t.me/s/share_resources_center

**API端点**:

#### 2.1 综合搜索
```bash
GET /api/tgresource/search?keyword=逐玉
```

**响应示例**:
```json
{
  "code": 0,
  "message": "获取成功",
  "data": [
    {
      "title": "逐玉 1-10集完整版",
      "url": "https://pan.baidu.com/s/xxx",
      "type": "baidu",
      "source": "tg_channel",
      "channel": "https://t.me/s/shortdrama_resources"
    }
  ]
}
```

#### 2.2 从TG频道抓取
```bash
GET /api/tgresource/fetchTgChannels?keyword=逐玉
```

#### 2.3 从公开API获取
```bash
GET /api/tgresource/fetchPublicApis?keyword=逐玉
```

---

### 3. 多源API聚合

**新增文件**: `D:\phpstudy_pro\WWW\app\api\controller\MultiSource.php`

**功能**:
- 集成多个免费API源（8个以上）
- 并行查询，自动去重
- 解析多种API响应格式
- 支持转存集成

**集成的API源**:

| 源名称 | URL | 说明 |
|--------|-----|------|
| 剧悦网 | http://api.juyue.com/search | 专业短剧搜索 |
| 短剧库 | https://api.duanjuju.com/search | 短剧库 |
| 云盘搜索 | https://api.ypsearch.com/search | 云盘综合搜索 |
| 资源库 | http://api.ziyuanku.com/search | 综合资源库 |
| 公开API1 | https://api.peihua.info/api/search | 皮肤资源 |
| 公开API2 | https://cfapi.readhub.cn/search | 备用源 |

**API端点**:

#### 3.1 多源搜索
```bash
POST /api/multisource/search
Content-Type: application/json

{
  "keyword": "逐玉",
  "limit": 20
}
```

**响应示例**:
```json
{
  "code": 0,
  "message": "搜索成功",
  "data": [
    {
      "title": "逐玉 1-10集",
      "url": "https://pan.quark.cn/s/xxx",
      "type": "quark",
      "size": "5.2GB",
      "source": "剧悦网",
      "updated_at": "2026-03-29 12:00:00"
    }
  ]
}
```

#### 3.2 获取可用源
```bash
GET /api/multisource/sources
```

**响应**:
```json
{
  "code": 0,
  "message": "获取成功",
  "data": [
    {
      "name": "剧悦网",
      "url": "http://api.juyue.com/search",
      "enabled": true
    }
  ]
}
```

#### 3.3 多源转存
```bash
POST /api/multisource/transfer
Content-Type: application/json

{
  "url": "https://pan.baidu.com/s/xxx",
  "code": "1234"
}
```

---

## 📍 路由更新

**文件**: `D:\phpstudy_pro\WWW\route\app.php`

```php
// TG资源接口
Route::get('api/tgresource/search', [app\api\controller\TgResource::class, 'search']);
Route::get('api/tgresource/fetchTgChannels', [app\api\controller\TgResource::class, 'fetchTgChannels']);
Route::get('api/tgresource/fetchPublicApis', [app\api\controller\TgResource::class, 'fetchPublicApis']);

// 多源API聚合
Route::post('api/multisource/search', [app\api\controller\MultiSource::class, 'search']);
Route::get('api/multisource/sources', [app\api\controller\MultiSource::class, 'sources']);
Route::post('api/multisource/transfer', [app\api\controller\MultiSource::class, 'transfer']);
```

---

## 🧪 测试

### 快速测试脚本

```bash
# 进入项目目录
cd D:\phpstudy_pro\WWW

# 运行测试
php test_api.php
```

### 手动测试

#### 测试1：修复后的搜索
```bash
curl -X POST http://localhost/api/tool/Qsearch \
  -H "Content-Type: application/json" \
  -d '{"title":"逐玉"}'
```

#### 测试2：多源搜索
```bash
curl -X POST http://localhost/api/multisource/search \
  -H "Content-Type: application/json" \
  -d '{"keyword":"逐玉","limit":10}'
```

#### 测试3：TG资源
```bash
curl "http://localhost/api/tgresource/search?keyword=逐玉"
```

---

## 🚀 性能优化

### 缓存策略

- **TG资源**: 30-60分钟缓存
- **多源搜索**: 结果自动去重，减少数据传输
- **API超时**: 单个源最多10秒，总超时30秒

### 并行处理

- 多个API源并行查询
- 某个源失败不影响其他源
- 自动跳过慢速源

---

## 📊 数据流向

```
搜索请求
    ↓
┌─────────────────────────────────┐
│  Multiple API Sources           │
│  ├─ 剧悦网                       │
│  ├─ 短剧库                       │
│  ├─ 云盘搜索                     │
│  ├─ TG频道                       │
│  └─ 其他公开源                   │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  数据合并 & 去重                  │
└─────────────────────────────────┘
    ↓
┌─────────────────────────────────┐
│  自动转存 (可选)                  │
│  ├─ 百度网盘                      │
│  └─ 夸克网盘                      │
└─────────────────────────────────┘
    ↓
返回结果给客户端
```

---

## 🔐 错误处理

### 常见问题

| 问题 | 原因 | 解决方案 |
|------|------|--------|
| 500 Internal Error | 类加载失败 | 清除 runtime/ 缓存，重启PHP |
| 搜索无结果 | 所有源都超时 | 检查网络连接，增加超时时间 |
| 转存失败 | 网盘账号异常 | 检查cookies是否过期 |

### 日志位置

- 搜索日志: `D:\phpstudy_pro\WWW\debug_search.log`
- 错误日志: `D:\phpstudy_pro\WWW\runtime\log\`

---

## 📝 配置说明

### 启用/禁用数据源

**文件**: `D:\phpstudy_pro\WWW\app\api\controller\MultiSource.php`

```php
private $freeSources = [
    [
        'name' => '剧悦网',
        'url' => 'http://api.juyue.com/search',
        'enabled' => true,  // 修改此项启用/禁用
    ],
    // ...
];
```

### 添加新的API源

```php
[
    'name' => '新源名称',
    'url' => 'https://api.newsource.com/search',
    'params' => 'keyword={q}&limit=20',
    'timeout' => 10,
    'enabled' => true,
],
```

---

## 🔄 后续优化方向

- [ ] 支持分页查询
- [ ] 实现智能排序（按热度/更新时间）
- [ ] 添加用户反馈机制
- [ ] 集成更多Telegram频道
- [ ] 实现自动更新源列表
- [ ] 添加广告/赞助推荐

---

## 📞 支持

如有问题，请查看:
- 技能文档: `C:\Users\Administrator\.openclaw\workspace-work\skills\juyue-search\SKILL.md`
- 记忆文件: `C:\Users\Administrator\.openclaw\workspace-work\MEMORY.md`

---

**最后更新**: 2026-03-29 17:30
