import asyncio, sys, os
BASE=os.path.dirname(os.path.abspath(__file__))
from playwright.async_api import async_playwright
async def main():
    async with async_playwright() as p:
        b = await p.chromium.launch(executable_path='/usr/bin/google-chrome', args=['--allow-file-access-from-files'])
        errs=[]
        for w,h,name in [(1440,900,'desk'),(390,844,'mob')]:
            pg = await b.new_page(viewport={'width':w,'height':h})
            pg.on('pageerror', lambda e: errs.append(str(e)))
            pg.on('console', lambda m: m.type=='error' and errs.append(m.text))
            await pg.goto('file://'+os.path.join(BASE,'page.html'))
            await pg.wait_for_timeout(1200); await pg.screenshot(path=os.path.join(BASE,f'{name}-loader.png'))
            await pg.wait_for_timeout(2800)
            r = await pg.evaluate('''()=>({done:document.getElementById('inversa-loader').classList.contains('is-done'),
              seen:sessionStorage.getItem('inv-loader-seen'), ov:document.documentElement.style.overflow,
              hdr:document.querySelector('#inv-header-seal [data-fig]')?.getAttribute('d')?.slice(0,20)})''')
            print(name,'loader',r)
            await pg.screenshot(path=os.path.join(BASE,f'{name}-top.png'))
            if name=='desk':
                c = pg.locator('.inv-card').first
                await c.hover(); await pg.wait_for_timeout(500)
                op = await pg.evaluate("getComputedStyle(document.querySelector('.inv-card [data-flow]')).opacity")
                await pg.wait_for_timeout(1800)
                op2 = await pg.evaluate("getComputedStyle(document.querySelector('.inv-card [data-flow]')).opacity")
                print('hover flow opacity mid/end', op, op2)
            await pg.evaluate('window.scrollTo(0, 500)'); await pg.wait_for_timeout(2500)
            cp = await pg.evaluate("getComputedStyle(document.querySelector('.inv-sep')).clipPath")
            rot = await pg.evaluate("document.querySelector('.inv-invert').style.transform")
            print(name,'sep clip',cp,'| invert',rot)
            await pg.screenshot(path=os.path.join(BASE,f'{name}-scroll.png'), full_page=True)
            await pg.reload(); await pg.wait_for_timeout(400)
            print(name,'reload skips loader:', await pg.evaluate("document.documentElement.classList.contains('inv-loader-skip') || document.getElementById('inversa-loader').classList.contains('is-done')"))
        print('ERRORS', errs)
        await b.close()
asyncio.run(main())
