#!/usr/bin/env python3
import paramiko
import os
import sys

HOST = '113.45.204.225'
PORT = 22
USER = 'root'
PASS = 'Tong86228339'

print(f'Connecting to {HOST} with password...')
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())

try:
    ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=10)
    print('Connected!')
    
    # Find project path
    stdin, stdout, stderr = ssh.exec_command('ls /www/wwwroot/')
    dirs = stdout.read().decode('utf-8', errors='ignore').strip()
    print(f'/www/wwwroot/: {dirs}')
    
    # Try to find xinyue
    for guess in ['/www/wwwroot/xinyue', '/www/wwwroot/xinyue_search', '/www/wwwroot/113_45_204_225', '/www/wwwroot/juyue']:
        stdin, stdout, stderr = ssh.exec_command(f'test -d {guess} && echo EXISTS || echo NOTFOUND')
        result = stdout.read().decode().strip()
        if result == 'EXISTS':
            print(f'FOUND: {guess}')
            # List contents
            stdin, stdout, stderr = ssh.exec_command(f'ls {guess}/')
            print(stdout.read().decode().strip())
            break
    
    ssh.close()
except Exception as e:
    print(f'Error: {e}')
