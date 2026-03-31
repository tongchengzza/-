# -*- coding: utf-8 -*-
from playwright.sync_api import sync_playwright
import json

def scrape_15v5_api():
    with sync_playwright() as p:
        context = p.chromium.launch(headless=True)
        page = context.new_page()
        
        # 监听网络请求
        api_requests = []
        
        def handle_request(request):
            url = request.url
            if 'api' in url.lower() or 'search' in url.lower() or 'v5' in url.lower():
                api_requests.append({
                    'url': url,
                    'method': request.method,
                    'post_data': request.post_data
                })
        
        page.on('request', handle_request)
        
        print("[INFO] Opening 15v5.com...")
        page.goto('https://www.15v5.com/', timeout=30000)
        page.wait_for_timeout(3000)
        
        # 输入搜索词
        print("[INFO] Searching for '战狼'...")
        page.fill('input[type="text"], input[name="search"], input[placeholder*="搜索"]', '战狼')
        page.wait_for_timeout(2000)
        
        # 点击搜索按钮
        try:
            page.click('button[type="submit"], .search-btn, .search button')
        except:
            pass
        
        page.wait_for_timeout(5000)
        
        print(f"\n[INFO] Found {len(api_requests)} API requests:")
        for req in api_requests[:20]:
            print(f"\n--- {req['method']} ---")
            print(f"URL: {req['url']}")
            if req['post_data']:
                print(f"POST: {req['post_data']}")
        
        # 保存结果
        with open('15v5_api_requests.json', 'w', encoding='utf-8') as f:
            json.dump(api_requests, f, indent=2, ensure_ascii=False)
        
        print("\n[OK] Saved to 15v5_api_requests.json")
        
        context.close()

if __name__ == '__main__':
    scrape_15v5_api()
