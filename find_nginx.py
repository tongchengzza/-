#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Find nginx config
stdin, stdout, stderr = ssh.exec_command("find /www -name '*.conf' -path '*nginx*' 2>/dev/null | head -10")
print('Nginx configs:', stdout.read().decode().strip())

# Get nginx main config to see include paths
stdin, stdout, stderr = ssh.exec_command('cat /www/server/nginx/conf/nginx.conf | head -50')
print('\nMain nginx.conf:\n', stdout.read().decode().strip())

ssh.close()
