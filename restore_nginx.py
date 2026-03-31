#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Write the correct nginx config
nginx_conf = '''server
{
    listen 80;
    server_name 113.45.204.225;
    index index.php index.html index.htm default.php default.htm default.html;
    root /www/wwwroot/113.45.204.225/xinyue-search-main/public/;
    #CERT-APPLY-CHECK--START
    include /www/server/panel/vhost/nginx/well-known/113.45.204.225.conf;
    #CERT-APPLY-CHECK--END
    include /www/server/panel/vhost/nginx/extension/113.45.204.225/*.conf;
    
    # Redirect /index to /
    location = /index {
        return 302 /;
    }

    #PHP-INFO-START
    include enable-php-72.conf;
    #PHP-INFO-END

    #REWRITE-START
    include /www/server/panel/vhost/rewrite/113.45.204.225.conf;
    #REWRITE-END

    # Deny access to sensitive files
    location ~* (\\.user.ini|\\.htaccess|\\.htpasswd|\\.env.*|\\.project|\\.bashrc|\\.bash_profile|\\.bash_logout|\\.DS_Store|\\.gitignore|\\.gitattributes|LICENSE|README\\.md|composer\\.json|composer\\.lock|package(-lock)?\\.json|yarn\\.lock|pnpm-lock\\.yaml|\\.w+|\\.swp|\\.swo|\\.bak|\\.old|\\.tmp|\\.temp|\\.log|\\.sql|docker-compose\\.yml|docker\\.env|Dockerfile)$
    {
        return 404;
    }
    
    # Deny access to sensitive directories
    location ~* /(\\.git|\\.svn|\\.vscode|\\.claude|\\.idea|\\.ssh|\\.github|\\.npm|\\.yarn|\\.pnpm|\\.cache|\\.husky|\\.turbo|\\.next|\\.nuxt|node_modules|runtime)/ {
        return 404;
    }

    location ~ \\.well-known{
        allow all;
    }

    location ~ .*\\.(gif|jpg|jpeg|png|bmp|swf)$
    {
        expires      30d;
        error_log /dev/null;
        access_log /dev/null;
    }

    location ~ .*\\.(js|css)?$
    {
        expires      12h;
        error_log /dev/null;
        access_log /dev/null;
    }
    access_log  /www/wwwlogs/113.45.204.225.log;
    error_log  /www/wwwlogs/113.45.204.225.error.log;
}
'''

sftp = ssh.open_sftp()
with sftp.open('/www/server/panel/vhost/nginx/113.45.204.225.conf', 'w') as f:
    f.write(nginx_conf)
sftp.close()
print('Config written')

# Test nginx
stdin, stdout, stderr = ssh.exec_command('nginx -t 2>&1')
result = stdout.read().decode().strip() or stderr.read().decode().strip()
print('Nginx test:', result)

if 'syntax is ok' in result:
    stdin, stdout, stderr = ssh.exec_command('nginx -s reload 2>&1')
    print('Reloaded:', stdout.read().decode().strip() or stderr.read().decode().strip())
else:
    print('FAILED')

ssh.close()
