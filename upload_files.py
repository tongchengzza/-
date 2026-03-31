#!/usr/bin/env python3
import paramiko
import os

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong86228339'
REMOTE_BASE = '/www/wwwroot/113.45.204.225/xinyue-search-main'

FILES = [
    (r'D:\phpstudy_pro\WWW\app\api\controller\Other.php', f'{REMOTE_BASE}/app/api/controller/Other.php'),
    (r'D:\phpstudy_pro\WWW\public\api\15v5.php', f'{REMOTE_BASE}/public/api/15v5.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\Transfer.php', f'{REMOTE_BASE}/extend/netdisk/Transfer.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduPan.php', f'{REMOTE_BASE}/extend/netdisk/pan/BaiduPan.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduWork.php', f'{REMOTE_BASE}/extend/netdisk/pan/BaiduWork.php'),
    (r'D:\phpstudy_pro\WWW\route\app.php', f'{REMOTE_BASE}/route/app.php'),
]

print(f'Connecting to {HOST}...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=15)
print('Connected!')

sftp = ssh.open_sftp()
for local_path, remote_path in FILES:
    if not os.path.exists(local_path):
        print(f'WARNING: Local file not found: {local_path}')
        continue
    local_size = os.path.getsize(local_path)
    print(f'Uploading {os.path.basename(local_path)} ({local_size} bytes) -> {remote_path}')
    sftp.put(local_path, remote_path)
    print(f'  Done!')

sftp.close()
ssh.close()
print('\nAll files uploaded!')
