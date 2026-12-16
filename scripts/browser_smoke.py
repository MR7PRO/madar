"""Optional E2E test. Uses a disposable SQLite file and a loopback-only server."""
import os
import base64
import socket
import subprocess
import tempfile
import time
import urllib.request
from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parents[1]


def exercise(page, url, output):
    def capture(label):
        page.evaluate("document.fonts.ready")
        page.evaluate("Promise.all(document.getAnimations().map(a=>a.finished.catch(()=>{})))")
        assert page.evaluate("document.documentElement.scrollWidth<=innerWidth"), label
        if output:
            page.screenshot(path=str(output / (label+".png")), full_page=True)

    page.set_default_timeout(8000)
    errors = []
    page.on("pageerror", lambda error: errors.append(str(error)))
    page.on("response", lambda r: errors.append(str(r.status)+" "+r.url) if r.status >= 400 else None)
    charges = []
    page.on("request",lambda r: charges.append(r.method) if r.method=="POST" and r.url.endswith("/payments") else None)
    page.goto(url+"/login")
    page.focus("#theme")
    assert page.locator("#theme").evaluate("e=>e===document.activeElement")
    capture("login")
    page.fill('[name=email]', "admin@madar.test")
    page.fill('[name=password]', "Madar!684")
    page.click("button.primary")
    page.wait_for_selector(".stats")
    capture("dashboard")
    # Check declarations after settling, without depending on a frame deadline.
    normal_motion = page.evaluate("matchMedia('(prefers-reduced-motion: no-preference)').matches")
    if normal_motion:
        assert page.locator(".chart > svg").evaluate("e=>getComputedStyle(e).animationName") == "desk-draw"
        assert page.locator(".dot").first.evaluate("e=>getComputedStyle(e).animationName") == "none"
    page.emulate_media(reduced_motion="reduce")
    assert page.evaluate("""() => [...document.querySelectorAll('.card, .chart svg, .heading h1')]
        .every(el => getComputedStyle(el).animationName === 'none')""")
    page.emulate_media(reduced_motion="no-preference" if normal_motion else "reduce")
    page.select_option("[name=range]", "7")
    page.wait_for_url("**/?range=7")
    assert page.locator(".dot").count() == 7
    # A breakpoint change must not move focus from the chart to a closed drawer.
    last_point = page.locator(".dot").last
    last_point.focus()
    page.set_viewport_size({"width":320,"height":844})
    page.locator("#side[inert]").wait_for(state="attached")
    assert last_point.evaluate("el=>document.activeElement===el"), "chart focus lost on resize"
    page.locator(".dot").last.focus()
    assert page.locator(".dot").last.evaluate("""el=>{
        const tip=getComputedStyle(el,"::after"), r=el.getBoundingClientRect();
        return tip.content!=="none" && r.right-parseFloat(tip.right)<=innerWidth &&
            r.right-parseFloat(tip.right)-parseFloat(tip.width)>=0;
    }""")
    capture("tip")
    page.set_viewport_size({"width":1440,"height":960})
    page.click("header a.primary")
    page.fill("[name=name]", "سارة سالم")
    page.fill("[name=phone]","123")
    assert "056" in page.locator("[name=phone]").evaluate("e=>e.validationMessage")
    assert page.locator("[name=phone]").evaluate("e=>e.validationMessage===document.querySelector('#phone-help').textContent")
    page.fill("[name=phone]", "0560000099")
    page.check('[name=plan_id][value="2"]')
    capture("create")
    page.click(".formcard button.primary")
    page.wait_for_selector(".paybox")
    member_url = page.url
    page.fill("[name=amount]", "120")
    page.click(".paybox button")
    page.wait_for_selector(".receipt")
    page.click(".actions a")
    page.wait_for_selector(".paybox")
    assert page.input_value("[name=amount]") == "60"
    assert not page.locator('[name=purpose][value=renew]').count()
    capture("debt")
    page.click(".paybox button")
    page.wait_for_selector("[data-review-renewal]")
    paid_url = page.url
    capture("settled")
    page.emulate_media(media="print")
    assert not page.is_visible(".handoff") and page.is_visible(".receipt")
    page.emulate_media(media="screen")
    page.set_viewport_size({"width":390,"height":844})
    capture("settled-mobile")
    page.click("[data-review-renewal]")
    page.wait_for_selector(".review-panel")
    capture("review-mobile")
    page.set_viewport_size({"width":1440,"height":960})
    capture("review")
    page.click("[data-language] button")
    page.wait_for_selector('html[lang="en"]')
    assert "Review renewal" in page.inner_text(".review-panel")
    page.click("#theme")
    capture("review-dark")
    page.click("#theme")
    page.click("[data-language] button")
    page.wait_for_selector('html[lang="ar"]')
    assert page.input_value("[name=amount]") == "180"
    page.select_option("[name=method]", "transfer")
    page.locator(".review-panel button").evaluate("b=>{b.click(); if(!b.disabled)throw Error('repeat enabled');b.click()}")

    page.wait_for_selector(".receipt")
    assert "تجديد" in page.inner_text(".receipt")
    capture("receipt")
    page.emulate_media(media="print")
    assert not page.is_visible(".actions")
    assert page.evaluate("document.getAnimations().length === 0")
    page.emulate_media(media="screen")
    page.click(".actions a")
    page.goto(paid_url)
    assert not page.locator("[data-review-renewal]").count()
    page.goto(member_url)
    page.click("summary")
    page.click("details button")
    page.wait_for_selector(".chip.frozen")
    assert not page.locator(".paybox button").count()
    capture("frozen")
    page.click('form[action$="/resume"] button')
    page.wait_for_selector(".chip.active")
    assert page.locator(".history tbody tr").count() == 3
    page.set_viewport_size({"width":390,"height":844})
    for name, target in [("phone",url),("profile",member_url),("list",url+"/subscriptions"),("ledger",url+"/payments")]:
        page.goto(target)
        capture(name)
    page.goto(url+"/members/create")
    page.fill("[name=name]", "Do not discard")
    page.once("dialog", lambda dialog: dialog.dismiss())
    page.click("[data-language] button")
    assert page.input_value("[name=name]") == "Do not discard"
    page.click("#toggle")
    assert page.locator("#toggle").get_attribute("aria-expanded") == "true"
    page.keyboard.press("Escape")
    assert page.evaluate("document.activeElement.id==='toggle' && document.querySelector('#side').inert")
    page.click("#toggle")
    page.click('form[action$="/logout"] button')
    page.wait_for_url("**/login")
    page.click("#theme")
    page.click("[data-language] button")
    page.wait_for_selector('html[lang="en"][dir="ltr"][data-theme="dark"]')
    capture("dark-login")
    page.fill('[name=email]', "admin@madar.test")
    page.fill('[name=password]', "Madar!684")
    page.click(".loginform button.primary")
    page.wait_for_selector(".stats")
    capture("phone-en")
    page.set_viewport_size({"width":1440,"height":960})
    capture("night")
    page.click('.queues a[href*="queue=soon"]')
    page.wait_for_url("**/?range=14&queue=soon")
    page.select_option("[name=range]", "30")
    page.wait_for_url("**/?queue=soon&range=30")
    assert page.locator('.queues [aria-current]').inner_text().startswith("Ending soon")
    page.keyboard.press("Control+k")
    page.fill("#finder input", "0560000099")
    capture("search")
    page.click("#finder [formaction]")
    page.wait_for_url("**/payments?q=0560000099")
    assert page.locator(".payrows tbody tr").count() == 3
    page.keyboard.press("/")
    assert page.is_visible("#finder")
    page.keyboard.press("Escape")
    assert not page.is_visible("#finder")
    page.click(".topsearch")
    page.fill("#finder input", "0560000099")
    page.click("#finder .primary")
    page.wait_for_url("**/members?q=0560000099")
    assert page.locator(".membersrows tbody tr").count() == 1
    page.goto(paid_url)
    assert "Payment receipt" in page.inner_text(".receipt")
    page.emulate_media(media="print")
    assert page.locator(".receipt").evaluate("el=>getComputedStyle(el).backgroundColor") == "rgb(255, 255, 255)"
    assert not page.is_visible(".actions")
    assert page.evaluate("document.getAnimations().length === 0")
    page.emulate_media(media="screen")
    for width in [320,390,768,1024]:
        page.set_viewport_size({"width":width,"height":844})
        for name, target in [("home",url), ("new",url+"/members/create"),("profile",member_url),("list",url+"/subscriptions"),("ledger",url+"/payments"),("paid",paid_url)]:
            page.goto(target)
            capture(f"en-{name}-{width}")
            assert page.locator("html").get_attribute("dir") == "ltr"
    page.click("#theme")
    page.click("[data-language] button")
    page.wait_for_selector('html[lang="ar"][dir="rtl"]')
    assert page.locator("html").get_attribute("data-theme") != "dark"
    print("PASS EN login, dark persistence, queue + range, dialog keyboard and both searches, print, six views at 320/390/768/1024, return to AR light")
    assert charges==["POST"]*3, charges
    print("PASS chart focus across 1440 to 320 / Chromium", page.context.browser.version)
    print("PASS focused chart edge 320 / local phone feedback / repeat click produced one renewal / exactly three charges")
    assert not errors, errors
    print("PASS login / chart / create / partial / settle / separate review / renew / stale link / print / freeze / resume / mobile / logout")


def main():
    os.chdir(ROOT)
    if os.getenv("APP_CONFIG_CACHE") or (ROOT/"bootstrap/cache/config.php").exists():
        raise RuntimeError("Clear cached config to isolate SQLite before running")
    with tempfile.TemporaryDirectory() as scratch, socket.socket() as sock:
        sock.bind(("127.0.0.1",0))
        port=sock.getsockname()[1]
        sock.close()
        db=Path(scratch).resolve()/"madar-smoke.sqlite"
        db.touch()
        url=f"http://127.0.0.1:{port}"
        env=dict(os.environ,APP_KEY="base64:"+base64.b64encode(os.urandom(32)).decode(),
                 APP_ENV="testing",APP_URL=url,DB_CONNECTION="sqlite",DB_DATABASE=str(db),
                 DB_URL="",SESSION_DRIVER="database",SESSION_CONNECTION="sqlite",CACHE_STORE="database",
                 DB_CACHE_CONNECTION="sqlite",DB_CACHE_LOCK_CONNECTION="sqlite",QUEUE_CONNECTION="sync",BCRYPT_ROUNDS="4")
        subprocess.run(["php","scripts/fixture.php",str(db)],env=env,check=True)
        env["APP_CONFIG_CACHE"]=str(ROOT/"bootstrap/cache/config.php")
        router=ROOT/"vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php"
        server=subprocess.Popen(["php","-S",f"127.0.0.1:{port}",str(router)],cwd=ROOT/"public",
                                env=env,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
        try:
            for _ in range(50):
                try:
                    urllib.request.urlopen(url+"/up",timeout=2).close()
                    break
                except OSError:
                    time.sleep(.1)
            with sync_playwright() as pw:
                browser=pw.chromium.launch(executable_path=os.getenv("CHROME_BIN") or None)
                page=browser.new_page(viewport={"width":1440,"height":960})
                output=Path(os.environ["CAPTURE_DIR"]) if os.getenv("CAPTURE_DIR") else None
                if output:
                    output.mkdir(exist_ok=True,parents=True)
                exercise(page,url,output)
                browser.close()
        finally:
            server.terminate()
            server.wait(timeout=10)


if __name__=="__main__":
    main()
