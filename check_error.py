#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Check PHP error log
stdin, stdout, stderr = ssh.exec_command('tail -50 /www/server/php/74var/log/php-fpm.log 2>/dev/null')
print('PHP-FPM log:', stdout.read().decode().strip())

# Or check if there's a php-fpm error log elsewhere
stdin, stdout, stderr = ssh.exec_command('find /www/server/php -name "*.log" 2>/dev/null | head -5')
print('PHP logs:', stdout.read().decode().strip())

ssh.close()
