from playwright.sync_api import sync_playwright
import time

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    
    page.goto('http://localhost/test_vue.html')
    time.sleep(3)
    
    # Check if Vue rendered
    h1 = page.query_selector('h1')
    if h1:
        print('H1 text:', h1.inner_text())
    
    # Check if message updates
    msg = page.evaluate('document.querySelector("#app").__vue_app__._instance.proxy.message')
    print('Message value:', msg)
    
    # Type in input
    page.fill('input', 'World')
    time.sleep(0.5)
    
    msg2 = page.evaluate('document.querySelector("#app").__vue_app__._instance.proxy.message')
    print('Message after typing:', msg2)
    
    browser.close()
