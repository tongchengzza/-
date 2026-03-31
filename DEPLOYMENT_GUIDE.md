# 广泛影视网站 - 服务器部署指南

## 📦 项目概述
- **项目名称**：广泛影视
- **技术栈**：ThinkPHP 6.x + MySQL + HTML/CSS/JS
- **本地路径**：`D:\phpstudy_pro\WWW`
- **当前状态**：已从"心悦搜索"更名为"广泛影视"

## 🚀 快速部署步骤

### 第1步：准备服务器环境
```bash
# 1. 安装必要软件
sudo apt update
sudo apt install -y nginx mysql-server php7.3 php7.3-fpm php7.3-mysql php7.3-mbstring php7.3-curl php7.3-gd php7.3-xml

# 2. 检查PHP版本
php -v  # 需要 PHP 7.2.0 - 7.3.0

# 3. 启动服务
sudo systemctl start nginx
sudo systemctl start mysql
sudo systemctl start php7.3-fpm
```

### 第2步：上传项目文件
```bash
# 1. 创建项目目录
sudo mkdir -p /var/www/guangfan
sudo chown -R $USER:$USER /var/www/guangfan

# 2. 上传所有文件到 /var/www/guangfan/
# 可以使用FTP、SCP或Git
```

### 第3步：配置数据库
```bash
# 1. 登录MySQL
sudo mysql

# 2. 创建数据库和用户
CREATE DATABASE guangfan_movie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'guangfan_user'@'localhost' IDENTIFIED BY '你的强密码';
GRANT ALL PRIVILEGES ON guangfan_movie.* TO 'guangfan_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 3. 导入本地数据库
# 先在本地导出：mysqldump -u root -p xinyue_search > xinyue_search.sql
# 然后上传到服务器并导入：
mysql -u guangfan_user -p guangfan_movie < xinyue_search.sql
```

### 第4步：配置环境变量
```bash
# 1. 复制生产环境配置模板
cd /var/www/guangfan
cp .env.production.example .env

# 2. 编辑 .env 文件，修改数据库配置
nano .env

# 需要修改的内容：
[DATABASE]
HOSTNAME = localhost
DATABASE = guangfan_movie      # 你的数据库名
USERNAME = guangfan_user       # 你的数据库用户
PASSWORD = 你的密码            # 你的数据库密码

# 3. 设置文件权限
chmod 644 .env
chmod -R 755 runtime/
chmod -R 755 public/uploads/
chmod -R 755 public/static/
```

### 第5步：配置Web服务器

#### Nginx配置（推荐）
```bash
# 创建Nginx站点配置
sudo nano /etc/nginx/sites-available/guangfan
```

粘贴以下内容：
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;  # 修改为你的域名
    root /var/www/guangfan/public;
    index index.php index.html index.htm;

    # 防止访问隐藏文件
    location ~ /\. {
        deny all;
    }

    # 防止访问敏感文件
    location ~* (\.git|\.env|composer\.json|composer\.lock|README\.md|LICENSE) {
        deny all;
    }

    # 静态文件缓存
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
        try_files $uri $uri/ =404;
    }

    # PHP处理
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php7.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # 重写规则（ThinkPHP）
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # 限制上传大小
    client_max_body_size 100M;

    # 访问日志
    access_log /var/log/nginx/guangfan_access.log;
    error_log /var/log/nginx/guangfan_error.log;
}
```

启用站点：
```bash
sudo ln -s /etc/nginx/sites-available/guangfan /etc/nginx/sites-enabled/
sudo nginx -t  # 测试配置
sudo systemctl reload nginx
```

#### Apache配置（如果需要）
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/guangfan/public
    
    <Directory /var/www/guangfan/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/guangfan_error.log
    CustomLog ${APACHE_LOG_DIR}/guangfan_access.log combined
</VirtualHost>
```

### 第6步：安装SSL证书（HTTPS）
```bash
# 使用Certbot安装Let's Encrypt证书
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### 第7步：性能优化

#### 1. 开启PHP OPcache
```bash
sudo nano /etc/php/7.3/fpm/php.ini
```
修改：
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

#### 2. 配置MySQL优化
```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```
添加：
```ini
[mysqld]
innodb_buffer_pool_size = 256M
query_cache_type = 1
query_cache_size = 64M
max_connections = 100
```

### 第8步：部署后检查

#### 1. 功能测试
```bash
# 测试PHP配置
php -m | grep -E "pdo_mysql|mbstring|curl|gd"

# 测试数据库连接
cd /var/www/guangfan
php -r "require 'config/db_config.php'; \$pdo = getDbConnection(); echo '数据库连接成功！';"

# 测试网站访问
curl -I http://localhost/
```

#### 2. 安全检查
- [ ] 修改后台管理路径（默认：/qfadmin）
- [ ] 设置强密码
- [ ] 定期备份数据库
- [ ] 安装防火墙
- [ ] 监控日志文件

### 第9步：日常维护

#### 1. 备份数据库
```bash
# 创建备份脚本
sudo nano /usr/local/bin/backup_guangfan.sh
```

内容：
```bash
#!/bin/bash
BACKUP_DIR="/var/backups/guangfan"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="guangfan_movie"
DB_USER="guangfan_user"

mkdir -p $BACKUP_DIR
mysqldump -u $DB_USER -p你的密码 $DB_NAME | gzip > $BACKUP_DIR/${DB_NAME}_${DATE}.sql.gz
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete
```

设置定时任务：
```bash
sudo crontab -e
# 添加：0 2 * * * /usr/local/bin/backup_guangfan.sh
```

#### 2. 监控日志
```bash
# 查看Nginx访问日志
tail -f /var/log/nginx/guangfan_access.log

# 查看错误日志
tail -f /var/log/nginx/guangfan_error.log

# 查看PHP错误日志
tail -f /var/log/php7.3-fpm.log
```

## 🔧 故障排除

### 常见问题1：数据库连接失败
```bash
# 检查MySQL服务
sudo systemctl status mysql

# 检查用户权限
mysql -u guangfan_user -p -e "SHOW DATABASES;"

# 检查防火墙
sudo ufw status
```

### 常见问题2：文件权限问题
```bash
# 修复文件权限
sudo chown -R www-data:www-data /var/www/guangfan
sudo chmod -R 755 /var/www/guangfan/runtime
sudo chmod -R 755 /var/www/guangfan/public/uploads
```

### 常见问题3：PHP扩展缺失
```bash
# 安装缺失的扩展
sudo apt install -y php7.3-mysql php7.3-mbstring php7.3-curl php7.3-gd
sudo systemctl restart php7.3-fpm
```

### 常见问题4：Nginx 404错误
```bash
# 检查Nginx配置
sudo nginx -t
sudo systemctl reload nginx

# 检查文件路径
ls -la /var/www/guangfan/public/index.php
```

## 📞 紧急恢复

### 1. 网站无法访问
```bash
# 重启所有服务
sudo systemctl restart nginx
sudo systemctl restart mysql
sudo systemctl restart php7.3-fpm

# 检查端口
sudo netstat -tulpn | grep -E ":80|:443|:3306"
```

### 2. 数据库损坏
```bash
# 从备份恢复
gunzip < /var/backups/guangfan/guangfan_movie_最新日期.sql.gz | mysql -u guangfan_user -p guangfan_movie
```

### 3. 被攻击
```bash
# 立即备份
/usr/local/bin/backup_guangfan.sh

# 检查异常IP
grep "POST /qfadmin" /var/log/nginx/guangfan_access.log | awk '{print $1}' | sort | uniq -c | sort -nr

# 封禁IP
sudo ufw deny from 攻击者IP
```

## 🎯 部署完成检查清单

- [ ] 网站可通过域名访问
- [ ] HTTPS证书已安装
- [ ] 数据库连接正常
- [ ] 图片上传功能正常
- [ ] 搜索功能正常
- [ ] 后台管理可登录
- [ ] 错误日志无严重错误
- [ ] 备份脚本已设置
- [ ] 监控已配置

---

**最后更新**：2026-03-23  
**版本**：广泛影视 v1.0  
**技术支持**：如有问题，请检查日志文件或联系开发团队