#!/usr/bin/env python3
import paramiko
import os

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong86228339'
LOCAL_BASE = r'D:\phpstudy_pro\WWW'
REMOTE_BASE = '/www/wwwroot/113.45.204.225/xinyue-search-main'

# Key dirs to sync for UI + API
SYNC_DIRS = ['app', 'public', 'route', 'extend', 'config', 'think']

print(f'Connecting to {HOST}...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=15)
print('Connected!')

sftp = ssh.open_sftp()

for dir_name in SYNC_DIRS:
    local_path = os.path.join(LOCAL_BASE, dir_name)
    remote_path = f'{REMOTE_BASE}/{dir_name}'
    
    if not os.path.exists(local_path):
        print(f'Skip (not found): {local_path}')
        continue
    
    print(f'\nSyncing /{dir_name}/ ...')
    
    for root, dirs, files in os.walk(local_path):
        rel = os.path.relpath(root, LOCAL_BASE).replace('\\', '/')
        remote_curr = f'{REMOTE_BASE}/{rel}'
        
        # Create remote dirs
        for d in dirs:
            try:
                sftp.stat(f'{remote_curr}/{d}')
            except:
                try:
                    sftp.mkdir(f'{remote_curr}/{d}')
                except:
                    pass
        
        # Upload files
        for f in files:
            local_file = os.path.join(root, f)
            remote_file = f'{remote_curr}/{f}'.replace('\\', '/')
            size = os.path.getsize(local_file)
            try:
                sftp.put(local_file, remote_file)
                print(f'  {rel}/{f} ({size}b)')
            except Exception as e:
                print(f'  ERROR {rel}/{f}: {e}')

sftp.close()
ssh.close()
print('\nUI sync complete!')
