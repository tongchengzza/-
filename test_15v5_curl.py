#!/usr/bin/env python3
import subprocess
import json

shareLink = 'https://pan.quark.cn/s/5b73bfbe58e9'
title = '逐玉'

# Build the form data
data = f'title={title}&url={shareLink}&stoken='

print(f"Calling save_url with URL: {shareLink}\n")

# Use curl to call save_url
result = subprocess.run([
    'curl.exe', '-s', '-X', 'POST', 'http://127.0.0.1/api/other/save_url',
    '-d', data,
    '-H', 'Content-Type: application/x-www-form-urlencoded'
], capture_output=True, text=True, timeout=30)

print(f"HTTP Code: {result.returncode}")
print(f"Stdout: {result.stdout}")
print(f"Stderr: {result.stderr[:500] if result.stderr else 'none'}")

try:
    resp = json.loads(result.stdout)
    if resp.get('data', {}).get('url'):
        print(f"\nfinalUrl = {resp['data']['url']}")
    else:
        print(f"\nUsing original link (no url in response)")
        print(f"Response data: {resp.get('data')}")
except:
    print(f"\nFailed to parse JSON")
