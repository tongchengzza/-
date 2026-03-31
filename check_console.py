from playwright.sync_api import sync_playwright
import time

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    
    # Listen for console messages
    errors = []
    def on_console(msg):
        if msg.type == 'error':
            errors.append(msg.text)
    
    page.on('console', on_console)
    
    page.goto('http://localhost/')
    time.sleep(3)
    
    print('Console errors:', errors)
    
    # Check if there are any error elements
    error_elements = page.query_selector_all('.error')
    print('Error elements:', len(error_elements))
    
    browser.close()
