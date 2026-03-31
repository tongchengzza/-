# -*- coding: utf-8 -*-
from playwright.sync_api import sync_playwright
import json
import time
import sys

def get_baidu_cookie():
    with sync_playwright() as p:
        # 启动无痕模式的 Chromium
        context = p.chromium.launch_persistent_context(
            user_data_dir=None,  # 无痕模式
            headless=False,
            slow_mo=100,
            args=['--disable-blink-features=AutomationControlled']
        )
        
        page = context.pages[0] if context.pages else context.new_page()
        
        print("[INFO] Opening Baidu Netdisk login page...")
        page.goto('https://pan.baidu.com', timeout=60000)
        page.wait_for_timeout(2000)
        
        # 检查是否需要登录
        current_url = page.url
        print(f"[INFO] Current URL: {current_url}")
        
        if 'pan.baidu.com' in current_url and 'login' not in current_url:
            print("[OK] Already logged in to Baidu Netdisk!")
        else:
            print("[INFO] Please login to Baidu Netdisk in the browser...")
            print("[INFO] Waiting for login (max 60 seconds)...")
            
            try:
                page.wait_for_url(lambda url: 'pan.baidu.com' in url and 'login' not in url, timeout=60000)
                print("[OK] Login successful!")
            except:
                print("[WARNING] Login timeout, trying to get current cookies")
        
        # 获取所有 Cookie
        cookies = context.cookies()
        
        # 提取百度相关的 Cookie
        baidu_cookies = [c for c in cookies if 'baidu' in c['domain'].lower()]
        
        print(f"\n[INFO] Got {len(baidu_cookies)} Baidu-related cookies:")
        for c in baidu_cookies:
            val = c['value']
            if len(val) > 50:
                print(f"  {c['name']} = {val[:50]}...")
            else:
                print(f"  {c['name']} = {val}")
        
        # 保存完整 Cookie 字符串
        cookie_str = '; '.join([f"{c['name']}={c['value']}" for c in baidu_cookies])
        with open('baidu_cookie_str.txt', 'w', encoding='utf-8') as f:
            f.write(cookie_str)
        
        # 保存 JSON 格式
        with open('baidu_cookies.json', 'w', encoding='utf-8') as f:
            json.dump(baidu_cookies, f, indent=2, ensure_ascii=False)
        
        print(f"\n[OK] Cookies saved:")
        print(f"   baidu_cookie_str.txt - Full cookie string")
        print(f"   baidu_cookies.json - JSON format")
        
        print("\nBrowser will close in 5 seconds...")
        time.sleep(5)
        
        context.close()

if __name__ == '__main__':
    get_baidu_cookie()
