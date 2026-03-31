#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Test curl from server to public IP
stdin, stdout, stderr = ssh.exec_command('curl -s -X POST http://113.45.204.225/api/other/save_url -d "title=test&url=https://pan.quark.cn/s/5b73bfbe58e9" 2>&1 | head -200')
print('Server to public IP test:', stdout.read().decode().strip()[:500])

# Test curl from server to localhost
stdin, stdout, stderr = ssh.exec_command('curl -s -X POST http://127.0.0.1/api/other/save_url -d "title=test&url=https://pan.quark.cn/s/5b73bfbe58e9" 2>&1 | head -200')
print('\nServer to localhost test:', stdout.read().decode().strip()[:500])

ssh.close()
