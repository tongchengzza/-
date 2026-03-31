#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Upload debug script
sftp = ssh.open_sftp()
sftp.put(r'D:\phpstudy_pro\WWW\debug_15v5.php', '/www/wwwroot/113.45.204.225/xinyue-search-main/public/debug_15v5.php')
sftp.close()
print('Uploaded debug script')

# Run it via curl on server
stdin, stdout, stderr = ssh.exec_command('curl -s -X POST http://127.0.0.1/debug_15v5.php')
output = stdout.read().decode('utf-8', errors='ignore')
err = stderr.read().decode('utf-8', errors='ignore')
print('Result:', output or err)

# Clean up
ssh.exec_command('rm /www/wwwroot/113.45.204.225/xinyue-search-main/public/debug_15v5.php')
ssh.close()
