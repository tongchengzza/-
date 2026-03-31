#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Show all remaining records
cmd = 'mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT source_id, title, is_time, LEFT(url, 50) as url FROM qf_source;"'
stdin, stdout, stderr = ssh.exec_command(cmd)
print('Remaining records:')
print(stdout.read().decode('utf-8', errors='ignore').strip())

ssh.close()
