#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Check the specific Quark link record
cmd = '''mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT source_id, title, url, my_url, content, is_time FROM qf_source WHERE content LIKE '%pan.quark.cn%' LIMIT 5;"'''
stdin, stdout, stderr = ssh.exec_command(cmd)
output = stdout.read().decode('utf-8', errors='ignore')
err = stderr.read().decode('utf-8', errors='ignore')
print('Quark records:')
print(output or err)

ssh.close()
