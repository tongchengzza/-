from playwright.sync_api import sync_playwright
import time
import json

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    
    page.goto('http://localhost/')
    time.sleep(3)
    
    # Type and search
    page.fill('.search-box input', 'test')
    page.click('.search-btn')
    time.sleep(5)
    
    # Get Vue app internal state
    results = page.evaluate('''
        document.querySelector("#app").__vue_app__._instance.proxy.results
    ''')
    print('Results from Vue:', json.dumps(results, ensure_ascii=False))
    
    keyword = page.evaluate('''
        document.querySelector("#app").__vue_app__._instance.proxy.keyword
    ''')
    print('Keyword from Vue:', keyword)
    
    browser.close()
