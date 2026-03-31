#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# List vhost configs
stdin, stdout, stderr = ssh.exec_command('ls /www/server/panel/vhost/nginx/')
print('Vhost configs:', stdout.read().decode().strip())

# Get the main site config
stdin, stdout, stderr = ssh.exec_command('cat /www/server/panel/vhost/nginx/0.113.45.204.225.conf 2>/dev/null || cat /www/server/panel/vhost/nginx/*.conf 2>/dev/null | head -100')
print('\nSite config:\n', stdout.read().decode().strip())

ssh.close()
