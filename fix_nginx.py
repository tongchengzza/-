#!/usr/bin/env python3
import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('113.45.204.225', username='root', password='Tong86228339', timeout=15)

# Get the current config
stdin, stdout, stderr = ssh.exec_command('cat /www/server/panel/vhost/nginx/113.45.204.225.conf')
config = stdout.read().decode('utf-8', errors='ignore')
print('Current config length:', len(config))

# Remove the incorrectly added line if it exists
config_lines = config.split('\n')
config_lines = [l for l in config_lines if 'location = /index' not in l]
config = '\n'.join(config_lines)

# Find the opening of server block and add redirect after the first few lines
# Look for "listen 80;" and add redirect after the server_name line
new_lines = []
for i, line in enumerate(config_lines):
    new_lines.append(line)
    if 'server_name' in line:
        new_lines.append('    # Redirect /index to /')
        new_lines.append('    location = /index {')
        new_lines.append('        return 302 /;')
        new_lines.append('    }')

new_config = '\n'.join(new_lines)

# Write back
cmd = f'echo """{new_config}""" > /www/server/panel/vhost/nginx/113.45.204.225.conf'
# Use a different approach - write to temp file and move
sftp = ssh.open_sftp()
with sftp.open('/tmp/nginx_new.conf', 'w') as f:
    f.write(new_config)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('mv /tmp/nginx_new.conf /www/server/panel/vhost/nginx/113.45.204.225.conf')
print('Config updated')

# Test nginx
stdin, stdout, stderr = ssh.exec_command('nginx -t 2>&1')
result = stdout.read().decode().strip() or stderr.read().decode().strip()
print('Nginx test:', result)

if 'syntax is ok' in result:
    stdin, stdout, stderr = ssh.exec_command('nginx -s reload 2>&1')
    print('Reloaded:', stdout.read().decode().strip() or stderr.read().decode().strip())
else:
    print('FAILED - check config manually')

ssh.close()
