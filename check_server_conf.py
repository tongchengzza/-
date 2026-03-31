#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Check baidu_cookie and baidu_file config
stdin, stdout, stderr = ssh.exec_command('mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN (\'baidu_cookie\', \'baidu_file\', \'quark_cookie\');"')
output = stdout.read().decode('utf-8', errors='ignore')
print('Server config:')
print(output)

ssh.close()
