#!/usr/bin/env python3
import paramiko
import os

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong86228339'
LOCAL_BASE = r'D:\phpstudy_pro\WWW'
REMOTE_BASE = '/www/wwwroot/113.45.204.225/xinyue-search-main'

# Files to skip (test/debug files)
SKIP_PREFIXES = ('test_', 'check_', 'debug_', 'clear_', 'create_', 'download_',
                 'fix_', 'update_', 'import_', 'diagnose_', 'disable_', 'refresh_',
                 'config_', 'force_', 'use_', 'try_', 'full_transfer_')

def should_skip(name):
    return name.startswith(SKIP_PREFIXES) or name in {
        'simple.php', 'index_new.php', 'index_image.php',
        'phpMyAdmin4.8.5', 'install', 'uploads', 'runtime', 'vendor', '.git'
    }

print(f'Connecting to {HOST}...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=15)
print('Connected!')

sftp = ssh.open_sftp()

def sync_recursive(local_base, remote_base, subdir=''):
    local_path = os.path.join(local_base, subdir) if subdir else local_base
    remote_path = f'{remote_base}/{subdir}' if subdir else remote_base
    
    for entry in os.scandir(local_path):
        if entry.is_dir():
            if should_skip(entry.name):
                print(f'  SKIP dir: {entry.name}/')
                continue
            try:
                sftp.stat(f'{remote_path}/{entry.name}')
            except:
                try:
                    sftp.mkdir(f'{remote_path}/{entry.name}')
                except:
                    pass
            sync_recursive(local_base, remote_base, f'{subdir}/{entry.name}' if subdir else entry.name)
        else:
            if should_skip(entry.name):
                print(f'  SKIP: {entry.name}')
                continue
            local_file = entry.path
            remote_file = f'{remote_path}/{entry.name}'
            size = entry.stat().st_size
            try:
                sftp.put(local_file, remote_file)
                rel = f'{subdir}/{entry.name}' if subdir else entry.name
                print(f'  {rel} ({size}b)')
            except Exception as e:
                print(f'  ERR {entry.name}: {e}')

# Sync app, route, extend, config
for sub in ['app', 'route', 'extend', 'config']:
    local_sub = os.path.join(LOCAL_BASE, sub)
    if os.path.exists(local_sub):
        print(f'\n=== /{sub}/ ===')
        sync_recursive(LOCAL_BASE, REMOTE_BASE, sub)

# Sync public/ with filter
print(f'\n=== /public/ ===')
sync_recursive(LOCAL_BASE, REMOTE_BASE, 'public')

sftp.close()
ssh.close()
print('\nDone!')
