# -*- coding: utf-8 -*-
from playwright.sync_api import sync_playwright
import json
import time
import os

def get_baidu_cookie_with_existing_profile():
    # 使用用户现有的 Chrome 配置目录
    chrome_user_data = "C:/Users/Administrator/AppData/Local/Google/Chrome/User Data/Default"
    
    if not os.path.exists(chrome_user_data):
        print(f"[ERROR] Chrome profile not found: {chrome_user_data}")
        return
    
    print(f"[INFO] Using Chrome profile: {chrome_user_data}")
    
    with sync_playwright() as p:
        # 使用现有用户数据目录
        context = p.chromium.launch_persistent_context(
            user_data_dir=chrome_user_data,
            headless=False,
            slow_mo=100,
            args=['--disable-blink-features=AutomationControlled']
        )
        
        page = context.pages[0] if context.pages else context.new_page()
        
        print("[INFO] Opening Baidu Netdisk...")
        page.goto('https://pan.baidu.com', timeout=60000)
        page.wait_for_timeout(3000)
        
        current_url = page.url
        print(f"[INFO] Current URL: {current_url}")
        
        if 'pan.baidu.com' in current_url and 'login' not in current_url:
            print("[OK] Already logged in!")
        else:
            print("[INFO] Please login manually if needed...")
        
        # 等待确保页面完全加载
        page.wait_for_timeout(2000)
        
        # 获取所有 Cookie
        cookies = context.cookies()
        
        # 提取百度相关的 Cookie
        baidu_cookies = [c for c in cookies if 'baidu' in c['domain'].lower()]
        
        print(f"\n[INFO] Got {len(baidu_cookies)} Baidu-related cookies:")
        for c in baidu_cookies:
            val = c['value']
            if len(val) > 60:
                print(f"  {c['name']} = {val[:60]}...")
            else:
                print(f"  {c['name']} = {val}")
        
        # 检查是否有所需的关键 Cookie
        cookie_names = [c['name'] for c in baidu_cookies]
        print(f"\n[INFO] Cookie names: {cookie_names}")
        
        # 保存完整 Cookie 字符串
        cookie_str = '; '.join([f"{c['name']}={c['value']}" for c in baidu_cookies])
        with open('baidu_cookie_str.txt', 'w', encoding='utf-8') as f:
            f.write(cookie_str)
        
        # 保存 JSON 格式
        with open('baidu_cookies.json', 'w', encoding='utf-8') as f:
            json.dump(baidu_cookies, f, indent=2, ensure_ascii=False)
        
        print(f"\n[OK] Cookies saved to:")
        print(f"   baidu_cookie_str.txt")
        print(f"   baidu_cookies.json")
        
        print("\n[INFO] Keeping browser open for 10 seconds...")
        time.sleep(10)
        
        context.close()

if __name__ == '__main__':
    get_baidu_cookie_with_existing_profile()
