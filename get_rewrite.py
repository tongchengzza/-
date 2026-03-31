#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Get rewrite rules
stdin, stdout, stderr = ssh.exec_command('cat /www/server/panel/vhost/rewrite/113.45.204.225.conf')
print('Rewrite rules:\n', stdout.read().decode().strip())

ssh.close()
