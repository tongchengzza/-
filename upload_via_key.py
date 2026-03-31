#!/usr/bin/env python3
import paramiko
import os

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
KEY_PATH = r'D:\phpstudy_pro\WWW\server_key'

FILES = [
    (r'D:\phpstudy_pro\WWW\app\api\controller\Other.php', '/www/wwwroot/xinyue/app/api/controller/Other.php'),
    (r'D:\phpstudy_pro\WWW\public\api\15v5.php', '/www/wwwroot/xinyue/public/api/15v5.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\Transfer.php', '/www/wwwroot/xinyue/extend/netdisk/Transfer.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduPan.php', '/www/wwwroot/xinyue/extend/netdisk/pan/BaiduPan.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduWork.php', '/www/wwwroot/xinyue/extend/netdisk/pan/BaiduWork.php'),
    (r'D:\phpstudy_pro\WWW\route\app.php', '/www/wwwroot/xinyue/route/app.php'),
]

print(f'Connecting to {HOST} with SSH key...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())

try:
    key = paramiko.RSAKey.from_private_key_file(KEY_PATH)
    ssh.connect(HOST, port=PORT, username=USER, pkey=key, timeout=10)
    print('✅ Connected!')
except Exception as e:
    print(f'❌ Connection failed: {e}')
    exit(1)

# Find project path
print('\nFinding project directory...')
stdin, stdout, stderr = ssh.exec_command('ls /www/wwwroot/')
dirs = stdout.read().decode('utf-8', errors='ignore').strip()
print(f'/www/wwwroot/: {dirs}')

# Try to find xinyue or similar
found_path = None
for guess in ['/www/wwwroot/xinyue', '/www/wwwroot/xinyue_search', '/www/wwwroot/113_45_204_225']:
    stdin, stdout, stderr = ssh.exec_command(f'test -d {guess} && echo EXISTS || echo NOTFOUND')
    if stdout.read().decode().strip() == 'EXISTS':
        found_path = guess
        print(f'✅ Found: {guess}')
        break

if not found_path:
    stdin, stdout, stderr = ssh.exec_command('ls /www/wwwroot/')
    print(f'Directories: {stdout.read().decode().strip()}')
    stdin, stdout, stderr = ssh.exec_command('find /www -maxdepth 3 -type d 2>/dev/null | head -30')
    print(f'All dirs: {stdout.read().decode().strip()}')
    ssh.close()
    exit(1)

# Update FILES with correct path prefix
def fix_path(remote_path):
    parts = remote_path.split('/')
    # Replace 'xinyue' in path with actual found path
    idx = None
    for i, p in enumerate(parts):
        if p == 'xinyue':
            idx = i
            break
    if idx is not None:
        rel = '/'.join(parts[idx+1:])
        return f'{found_path}/{rel}'
    return remote_path

# Upload
sftp = ssh.open_sftp()
for local_path, remote_path in FILES:
    final_remote = fix_path(remote_path)
    remote_dir = '/'.join(final_remote.split('/')[:-1])
    
    if not os.path.exists(local_path):
        print(f'⚠ Local not found: {local_path}')
        continue
    
    # Create remote dir if needed
    try:
        sftp.stat(remote_dir)
    except:
        print(f'  Creating dir: {remote_dir}')
        ssh.exec_command(f'mkdir -p "{remote_dir}"')
    
    print(f'  Uploading: {os.path.basename(local_path)} -> {final_remote}')
    sftp.put(local_path, final_remote)
    print(f'  ✅ Done')

sftp.close()
ssh.close()
print('\n🎉 All files uploaded!')
