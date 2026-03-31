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
    
    # Get initial state
    print('=== Initial State ===')
    results_header = page.query_selector('.results-header h2')
    if results_header:
        print('Results header text:', results_header.inner_text())
    
    # Type in search box
    search_input = page.query_selector('.search-box input')
    search_input.fill('test')
    time.sleep(0.5)
    
    # Check keyword value
    print('Keyword after typing:', search_input.input_value())
    
    # Click search button
    page.click('.search-btn')
    time.sleep(3)
    
    print('=== After Click ===')
    print('Console errors:', errors)
    
    # Check results
    results_header = page.query_selector('.results-header h2')
    if results_header:
        print('Results header text:', results_header.inner_text())
    
    result_items = page.query_selector_all('.result-item')
    print('Number of result items:', len(result_items))
    
    browser.close()
