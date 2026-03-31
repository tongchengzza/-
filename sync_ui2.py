#!/usr/bin/env python3
import paramiko
import os

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong86228339'
LOCAL_BASE = r'D:\phpstudy_pro\WWW'
REMOTE_BASE = '/www/wwwroot/113.45.204.225/xinyue-search-main'

# Skip these entirely
SKIP_DIRS = {'runtime', 'vendor', 'node_modules', '.git', 'uploads', 'phpMyAdmin4.8.5', 'install', '__pycache__', '.DS_Store'}
SKIP_FILES = {'.env'}

def upload_dir(sftp, ssh, local_path, remote_path):
    for root, dirs, files in os.walk(local_path):
        rel = os.path.relpath(root, LOCAL_BASE).replace('\\', '/')
        if rel == '.':
            rel = ''
        remote_curr = f'{REMOTE_BASE}/{rel}' if rel else REMOTE_BASE
        
        # Prune dirs we want to skip
        dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
        
        # Create remote dirs
        for d in dirs:
            rd = f'{remote_curr}/{d}'
            try:
                sftp.stat(rd)
            except:
                try:
                    sftp.mkdir(rd)
                except:
                    pass
        
        # Upload files
        for f in files:
            if f in SKIP_FILES:
                continue
            local_file = os.path.join(root, f)
            remote_file = f'{remote_curr}/{f}'
            size = os.path.getsize(local_file)
            try:
                sftp.put(local_file, remote_file)
                print(f'{rel}/{f} ({size}b)')
            except Exception as e:
                print(f'ERR {rel}/{f}: {e}')

print(f'Connecting to {HOST}...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=15)
print('Connected!')

sftp = ssh.open_sftp()

# Sync app, route, extend, config
for sub in ['app', 'route', 'extend', 'config']:
    local_path = os.path.join(LOCAL_BASE, sub)
    if os.path.exists(local_path):
        print(f'\n=== Syncing /{sub}/ ===')
        upload_dir(sftp, ssh, local_path, f'{REMOTE_BASE}/{sub}')

# Sync public/ but skip uploads, phpMyAdmin, install
print('\n=== Syncing /public/ ===')
upload_dir(sftp, ssh, os.path.join(LOCAL_BASE, 'public'), f'{REMOTE_BASE}/public')

sftp.close()
ssh.close()
print('\nDone!')
