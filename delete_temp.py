#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

cmd = 'mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "DELETE FROM qf_source WHERE is_time=1;"'
stdin, stdout, stderr = ssh.exec_command(cmd)
result = stdout.read().decode('utf-8', errors='ignore')
err = stderr.read().decode('utf-8', errors='ignore')
print('DELETE result:', result.strip() or err.strip())

# Check remaining
stdin, stdout, stderr = ssh.exec_command('mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT COUNT(*) as cnt FROM qf_source;"')
print('Remaining records:', stdout.read().decode('utf-8', errors='ignore').strip())

ssh.close()
