#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Delete all is_time=1 records
stdin, stdout, stderr = ssh.exec_command('mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "DELETE FROM qf_source WHERE is_time=1;"')
result = stdout.read().decode('utf-8', errors='ignore')
err = stderr.read().decode('utf-8', errors='ignore')
print('DELETE result:', result.strip() or err.strip())

# Verify count
stdin, stdout, stderr = ssh.exec_command('mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT COUNT(*) as remaining FROM qf_source WHERE is_time=1;"')
print('Remaining is_time=1:', stdout.read().decode('utf-8', errors='ignore').strip())

ssh.close()
print('Done!')
