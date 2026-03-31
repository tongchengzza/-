from playwright.sync_api import sync_playwright
import time

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    
    page.goto('http://localhost/')
    time.sleep(3)
    
    # Check if app has Vue instance
    app_mounted = page.evaluate('document.querySelector("#app").__vue_app__ !== undefined')
    print('Vue app mounted:', app_mounted)
    
    # Check keyword value
    try:
        kw = page.evaluate('document.querySelector("#app").__vue_app__._instance.proxy.keyword')
        print('Keyword value:', kw)
    except Exception as e:
        print('Error getting keyword:', e)
    
    browser.close()
