from pathlib import Path
from playwright.sync_api import sync_playwright
import json,html
cats=[(1,0,'فیلم و سریال'),(2,1,'استیل‌بوک'),(3,1,'بلوری'),(4,0,'موسیقی'),(5,4,'صفحه وینیل'),(6,4,'سی‌دی'),(7,0,'اکشن فیگور'),(8,7,'فیگور سینمایی'),(9,0,'بازی و سرگرمی')]
items=html.escape(json.dumps([[i,p,n,'#demo'] for i,p,n in cats]))
page='''<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Salione Menu</title><style>body{background:#edf3fa;text-align:center;padding:12vh 0;font:16px Tahoma,sans-serif;color:#142c49}h1{font:bold 42px Arial;letter-spacing:-2px}'''+Path('menu.css').read_text()+'''</style><h1>Salione<span style="color:#0466c8">.</span></h1><p>پیش‌نمایش منوی فروشگاه</p><div class="slm" dir="rtl" data-fa="1" data-items="'''+items+'''"><button type="button">دسته‌بندی محصولات</button></div><p id="demo">دسته‌ها نمونه‌اند و به فروشگاه وصل نیستند.</p><script>'''+Path('menu.js').read_text()+'''
document.onclick=e=>{if(e.target.matches('a')){e.preventDefault();document.querySelector('#demo').textContent='انتخاب شما — '+e.target.textContent;document.querySelector('dialog').close()}}
</script></html>'''
Path('Salione-Preview.html').write_text(page)
with sync_playwright() as pw:
    browser=pw.chromium.launch()
    for width in [360,390,1280]:
        tab=browser.new_page(viewport={'width':width,'height':750})
        tab.set_default_timeout(2500)
        tab.set_content(page)
        tab.click('.slm>button')
        tab.click('nav div button')
        assert tab.locator('nav a').count()==3
        tab.click('nav>button')
        assert tab.locator('nav a').count()==4
        tab.fill('input','استيل بوك')
        assert tab.locator('nav a').inner_text()=='استیل‌بوک'
        tab.keyboard.press('Escape')
        if tab.locator('dialog').is_visible(): tab.keyboard.press('Escape')
        assert tab.evaluate("document.activeElement.matches('.slm>button')")
        tab.close()
