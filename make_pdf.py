from playwright.sync_api import sync_playwright

url = 'http://127.0.0.1:8000/'
out = 'c:/xampp/htdocs/Laptop_website/storage/app/public/website.pdf'

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    page.goto(url, wait_until='networkidle', timeout=60000)
    page.emulate_media(media='screen')
    page.pdf(path=out, format='A4', print_background=True, margin={'top': '10mm', 'right': '10mm', 'bottom': '10mm', 'left': '10mm'})
    browser.close()

print(out)
