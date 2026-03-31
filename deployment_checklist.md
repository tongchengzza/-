# 广泛影视网站 - 服务器部署检查清单

## 📋 部署前准备

### 1. 服务器环境要求
- [ ] PHP 7.2.0 - 7.3.0
- [ ] MySQL 5.6+ 或 MariaDB 10.0+
- [ ] Web服务器 (Apache/Nginx)
- [ ] 开启以下PHP扩展：
  - [ ] pdo_mysql
  - [ ] mbstring
  - [ ] json
  - [ ] curl
  - [ ] gd (用于图片处理)

### 2. 文件上传
- [ ] 上传整个项目到服务器
- [ ] 确保文件结构完整

## 🔧 配置文件修改

### 1. 数据库配置 (.env文件)
**修改前：**
```env
[DATABASE]
TYPE = mysql
HOSTNAME = 127.0.0.1
DATABASE = root
USERNAME = root
PASSWORD = Xinyue@2026!db
HOSTPORT = 3306
```

**修改后（根据服务器实际情况）：**
```env
[DATABASE]
TYPE = mysql
HOSTNAME = localhost           # 或远程数据库地址
DATABASE = guangfan_movie      # 您的数据库名
USERNAME = guangfan_user       # 数据库用户名
PASSWORD = 您的密码            # 数据库密码
HOSTPORT = 3306
```

### 2. 调试模式
```env
APP_DEBUG = false              # 生产环境关闭调试
```

### 3. 时区设置（如果需要）
```env
[APP]
DEFAULT_TIMEZONE = Asia/Shanghai
```

## 🗄️ 数据库操作

### 1. 导出本地数据库
```bash
# 在本地执行
mysqldump -u root -pXinyue@2026!db xinyue_search > xinyue_search.sql
```

### 2. 在服务器创建数据库
```sql
CREATE DATABASE guangfan_movie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'guangfan_user'@'localhost' IDENTIFIED BY '您的密码';
GRANT ALL PRIVILEGES ON guangfan_movie.* TO 'guangfan_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. 导入数据库
```bash
# 在服务器执行
mysql -u guangfan_user -p guangfan_movie < xinyue_search.sql
```

## 📁 文件权限设置

### 1. 关键目录权限
```bash
# 在服务器项目根目录执行
chmod -R 755 runtime/
chmod -R 755 public/uploads/
chmod -R 755 public/static/
chmod -R 755 public/data/
```

### 2. 配置文件权限
```bash
chmod 644 .env
chmod 644 config/*
```

## 🌐 Web服务器配置

### Apache配置示例 (.htaccess已在public目录)
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/html/guangfan/public
    
    <Directory /var/www/html/guangfan/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/guangfan_error.log
    CustomLog ${APACHE_LOG_DIR}/guangfan_access.log combined
</VirtualHost>
```

### Nginx配置示例
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/html/guangfan/public;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.ht {
        deny all;
    }
}
```

## 🔍 部署后检查

### 1. 网站功能测试
- [ ] 首页访问正常
- [ ] 搜索功能正常
- [ ] 分类浏览正常
- [ ] 图片加载正常
- [ ] 后台管理可访问

### 2. 性能优化建议
- [ ] 开启Gzip压缩
- [ ] 配置浏览器缓存
- [ ] 开启OPcache
- [ ] 配置CDN（如果需要）

### 3. 安全设置
- [ ] 修改后台默认路径（如果使用默认后台）
- [ ] 设置强密码
- [ ] 定期备份数据库
- [ ] 安装SSL证书（HTTPS）

## 🐛 常见问题解决

### 1. 数据库连接失败
- 检查数据库配置是否正确
- 检查数据库用户权限
- 检查防火墙设置

### 2. 文件权限问题
- 确保runtime目录可写
- 确保上传目录可写

### 3. 页面显示异常
- 检查PHP错误日志
- 检查Nginx/Apache错误日志
- 检查是否缺少PHP扩展

## 📞 紧急联系方式
- 服务器提供商技术支持
- 数据库管理员
- 开发团队

---

**最后更新：** 2026-03-23
**版本：** 广泛影视 v1.0