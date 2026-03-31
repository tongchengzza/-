#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Append redirect rule to nginx config
cmd = 'echo "location = /index { return 302 /; }" >> /www/server/panel/vhost/nginx/113.45.204.225.conf'
stdin, stdout, stderr = ssh.exec_command(cmd)
print('Append:', stdout.read().decode().strip() or stderr.read().decode().strip())

# Test nginx config
stdin, stdout, stderr = ssh.exec_command('nginx -t 2>&1')
result = stdout.read().decode().strip() or stderr.read().decode().strip()
print('Nginx test:', result)

if 'syntax is ok' in result:
    # Reload nginx
    stdin, stdout, stderr = ssh.exec_command('nginx -s reload 2>&1')
    print('Reload:', stdout.read().decode().strip() or stderr.read().decode().strip())
else:
    print('Nginx config test failed, not reloading')

ssh.close()
