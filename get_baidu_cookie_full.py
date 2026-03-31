# -*- coding: utf-8 -*-
from playwright.sync_api import sync_playwright
import json
import time

def get_full_baidu_cookie():
    with sync_playwright() as p:
        print("[INFO] Launching browser in incognito mode...")
        context = p.chromium.launch_persistent_context(
            user_data_dir=None,
            headless=False,
            slow_mo=50
        )
        
        page = context.new_page()
        
        print("[INFO] Opening Baidu Netdisk login page...")
        page.goto('https://pan.baidu.com', timeout=60000)
        page.wait_for_timeout(2000)
        
        print(f"[INFO] Current URL: {page.url}")
        
        # 检查是否已登录
        if 'login' not in page.url:
            print("[OK] Page loaded, checking login status...")
            # 点击登录按钮看是否已登录
            try:
                page.wait_for_selector('.user-avatar, .username, [class*="user"]', timeout=5000)
                print("[OK] User appears to be logged in")
            except:
                print("[INFO] User not logged in, please login manually...")
        else:
            print("[INFO] Login page detected, please login...")
        
        print("\n" + "="*50)
        print("[IMPORTANT] Please login to Baidu Netdisk in the browser")
        print("[IMPORTANT] If already logged in, refresh the page")
        print("[IMPORTANT] Then wait 10 seconds for cookies to be saved")
        print("="*50 + "\n")
        
        # 等待最多60秒让用户操作
        max_wait = 60
        for i in range(max_wait):
            time.sleep(1)
            if i % 10 == 0 and i > 0:
                print(f"[INFO] Waiting... {i}/{max_wait} seconds")
        
        # 刷新页面确保获取最新 Cookie
        print("[INFO] Refreshing page to get cookies...")
        page.reload()
        page.wait_for_timeout(3000)
        
        # 获取所有 Cookie
        cookies = context.cookies()
        
        # 打印所有域名
        domains = set(c['domain'] for c in cookies)
        print(f"\n[INFO] Found cookies from {len(domains)} domains:")
        for d in domains:
            print(f"  - {d}")
        
        # 提取百度的 Cookie
        baidu_cookies = [c for c in cookies if 'baidu' in c['domain'].lower()]
        
        print(f"\n[INFO] Got {len(baidu_cookies)} Baidu cookies:")
        for c in baidu_cookies:
            val = c['value']
            if len(val) > 60:
                print(f"  {c['name']} = {val[:60]}...")
            else:
                print(f"  {c['name']} = {val}")
        
        # 检查关键 Cookie
        cookie_names = [c['name'] for c in baidu_cookies]
        print(f"\n[INFO] Cookie names: {cookie_names}")
        
        has_bdupside = any('BDUPSID' in c['name'] for c in baidu_cookies)
        has_baiduid = any('BAIDUID' in c['name'] for c in baidu_cookies)
        
        print(f"\n[CHECK] Has BDUPSID: {has_bdupside}")
        print(f"[CHECK] Has BAIDUID: {has_baiduid}")
        
        if not has_bdupside and not has_baiduid:
            print("\n[WARNING] No login cookies found! Please login properly.")
        
        # 保存 Cookie
        cookie_str = '; '.join([f"{c['name']}={c['value']}" for c in baidu_cookies])
        with open('baidu_cookie_full.txt', 'w', encoding='utf-8') as f:
            f.write(cookie_str)
        
        with open('baidu_cookies_full.json', 'w', encoding='utf-8') as f:
            json.dump(baidu_cookies, f, indent=2, ensure_ascii=False)
        
        print(f"\n[OK] Cookies saved:")
        print(f"   baidu_cookie_full.txt")
        print(f"   baidu_cookies_full.json")
        
        print("\n[INFO] Browser will close in 5 seconds...")
        time.sleep(5)
        
        context.close()

if __name__ == '__main__':
    get_full_baidu_cookie()
