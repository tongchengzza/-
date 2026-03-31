#!/usr/bin/env python3
import paramiko
import os
import sys

# Server config
HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong13337687927'

# Files to upload: (local_path, remote_path)
FILES = [
    (r'D:\phpstudy_pro\WWW\app\api\controller\Other.php', '/www/wwwroot/xinyue/app/api/controller/Other.php'),
    (r'D:\phpstudy_pro\WWW\public\api\15v5.php', '/www/wwwroot/xinyue/public/api/15v5.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\Transfer.php', '/www/wwwroot/xinyue/extend/netdisk/Transfer.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduPan.php', '/www/wwwroot/xinyue/extend/netdisk/pan/BaiduPan.php'),
    (r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduWork.php', '/www/wwwroot/xinyue/extend/netdisk/pan/BaiduWork.php'),
    (r'D:\phpstudy_pro\WWW\route\app.php', '/www/wwwroot/xinyue/route/app.php'),
]

def main():
    # First, try to find the correct remote path
    print(f'Connecting to {HOST}...')
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    
    try:
        ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=10)
        print('Connected!')
    except Exception as e:
        print(f'Connection failed: {e}')
        sys.exit(1)
    
    # Find the correct project path
    print('Finding project directory...')
    stdin, stdout, stderr = ssh.exec_command('ls /www/wwwroot/ 2>/dev/null || ls /www/ 2>/dev/null')
    output = stdout.read().decode('utf-8', errors='ignore').strip()
    print(f'/www/wwwroot/ contents: {output}')
    
    # Try common paths
    paths_to_try = [
        '/www/wwwroot/xinyue',
        '/www/wwwroot/xinyue_search', 
        '/www/wwwroot/juyue',
        '/www/wwwroot/113_45_204_225',
    ]
    
    found_path = None
    for path in paths_to_try:
        stdin, stdout, stderr = ssh.exec_command(f'test -d {path} && echo EXISTS || echo NOTFOUND')
        result = stdout.read().decode().strip()
        if result == 'EXISTS':
            found_path = path
            print(f'Found project at: {path}')
            break
    
    if not found_path:
        # List more directories
        stdin, stdout, stderr = ssh.exec_command('find /www -maxdepth 2 -type d -name "*xinyue*" -o -name "*juyue*" -o -name "*search*" 2>/dev/null | head -20')
        dirs = stdout.read().decode('utf-8', errors='ignore').strip()
        print(f'Possible project dirs: {dirs}')
        
        stdin, stdout, stderr = ssh.exec_command('ls /www/wwwroot/')
        dirs = stdout.read().decode('utf-8', errors='ignore').strip()
        print(f'All /www/wwwroot/: {dirs}')
        sys.exit(1)
    
    # Upload files
    sftp = ssh.open_sftp()
    for local_path, remote_path in FILES:
        remote_dir = '/'.join(remote_path.split('/')[:-1])
        remote_file = remote_path.split('/')[-1]
        final_remote = f'{found_path}{remote_path.replace("/www/wwwroot/xinyue", "")}'
        
        if not os.path.exists(local_path):
            print(f'⚠ Local file not found: {local_path}')
            continue
        
        # Ensure remote dir exists
        try:
            sftp.stat(final_remote.rsplit('/', 1)[0])
        except:
            print(f'Creating dir: {final_remote.rsplit("/", 1)[0]}')
            ssh.exec_command(f'mkdir -p "{final_remote.rsplit("/", 1)[0]}"')
        
        print(f'Uploading {local_path} -> {final_remote}')
        sftp.put(local_path, final_remote)
        print(f'✅ Done: {final_remote}')
    
    sftp.close()
    ssh.close()
    print('\nAll files uploaded successfully!')

if __name__ == '__main__':
    main()
