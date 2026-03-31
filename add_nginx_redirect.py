#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Add redirect rule for /index to / in nginx config
redirect_rule = '''
# Redirect /index to /
location = /index {
    return 302 /;
}
'''

# Get current rewrite config
stdin, stdout, stderr = ssh.exec_command('cat /www/server/panel/vhost/rewrite/113.45.204.225.conf')
current = stdout.read().decode('utf-8', errors='ignore')
print('Current rewrite config:', current[:500])

ssh.close()
