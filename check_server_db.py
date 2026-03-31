#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Check counts
stdin, stdout, stderr = ssh.exec_command('mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT COUNT(*) as total FROM qf_source; SELECT COUNT(*) as is_time1 FROM qf_source WHERE is_time=1; SELECT COUNT(*) as has_my_url FROM qf_source WHERE my_url IS NOT NULL AND my_url != \'\';"')
output = stdout.read().decode('utf-8', errors='ignore')
print('Database stats:')
print(output)

# Show sample is_time=1 records
stdin, stdout, stderr = ssh.exec_command('mysql -u113_45_204_225 -pce4Ay6sf3DJN9K3D 113_45_204_225 -e "SELECT source_id, title, LEFT(url, 60) as url, LEFT(my_url, 60) as my_url, is_time FROM qf_source WHERE is_time=1 LIMIT 5;"')
output = stdout.read().decode('utf-8', errors='ignore')
print('\nSample is_time=1 records:')
print(output)

ssh.close()
