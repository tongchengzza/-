#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Add my_url column
cmd = 'mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "ALTER TABLE qf_source ADD COLUMN my_url VARCHAR(500) DEFAULT NULL COMMENT \'transfer_url\' AFTER url;"'
stdin, stdout, stderr = ssh.exec_command(cmd)
result = stdout.read().decode('utf-8', errors='ignore')
err = stderr.read().decode('utf-8', errors='ignore')
print('ALTER result:', result.strip() or err.strip())

# Verify
cmd2 = 'mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SHOW COLUMNS FROM qf_source LIKE \'my_url\';"'
stdin, stdout, stderr = ssh.exec_command(cmd2)
print('Verify:', stdout.read().decode('utf-8', errors='ignore').strip())

ssh.close()
