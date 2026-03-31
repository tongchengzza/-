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
    
    # Type in input
    page.fill('input', 'World')
    time.sleep(0.5)
    
    # Check if h1 updated
    h1_after = page.query_selector('h1')
    if h1_after:
        print('H1 after typing:', h1_after.inner_text())
    
    # Click search
    page.click('button')
    time.sleep(1.5)
    
    # Check result
    p_elem = page.query_selector('p')
    if p_elem:
        print('P text:', p_elem.inner_text())
    
    browser.close()
