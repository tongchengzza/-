#!/usr/bin/env python3
import paramiko
import os

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong86228339'
LOCAL_BASE = r'D:\phpstudy_pro\WWW'
REMOTE_BASE = '/www/wwwroot/113.45.204.225/xinyue-search-main'

# Skip these files/dirs when uploading
SKIP = {'.env', 'runtime', 'vendor', '.git', 'node_modules', '__pycache__', '.DS_Store', 'Thumbs.db'}

def should_skip(path):
    parts = path.replace(LOCAL_BASE, '').split(os.sep)
    for part in parts:
        if part in SKIP:
            return True
    return False

def upload_dir(sftp, ssh, local_path, remote_path):
    """Recursively upload directory"""
    for root, dirs, files in os.walk(local_path):
        rel_path = os.path.relpath(root, LOCAL_BASE)
        if rel_path == LOCAL_BASE:
            remote_curr = remote_path
        else:
            remote_curr = remote_path + '/' + rel_path.replace('\\', '/')
        
        # Create remote directories
        for d in dirs:
            if d in SKIP:
                dirs.remove(d)  # Don't descend
            else:
                try:
                    sftp.stat(remote_curr + '/' + d)
                except:
                    try:
                        sftp.mkdir(remote_curr + '/' + d)
                    except:
                        pass
        
        # Upload files
        for f in files:
            local_file = os.path.join(root, f)
            remote_file = (remote_curr + '/' + f).replace('\\', '/')
            
            if should_skip(local_file):
                continue
            
            local_size = os.path.getsize(local_file)
            try:
                sftp.put(local_file, remote_file)
                print(f'  UP: {rel_path}/{f} ({local_size}b)')
            except Exception as e:
                print(f'  FAIL: {rel_path}/{f} - {e}')

print(f'Connecting to {HOST}...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=15)
print('Connected!')

sftp = ssh.open_sftp()

print('\nUploading all files...')
upload_dir(sftp, ssh, LOCAL_BASE, REMOTE_BASE)

sftp.close()
ssh.close()
print('\nFull sync complete!')
