"""016–017 interaction regressions on the original disposable server."""
import browser_smoke


def exercise(page, url, output):
    errors = []

    def monitor(p):
        p.set_default_timeout(10000)
        p.on("pageerror", lambda e: errors.append(str(e)))
        p.on("console", lambda m: errors.append(m.text) if m.type == "error" else None)

    def login(p):
        p.fill("[name=email]", "admin@madar.test")
        p.fill("[name=password]", "Madar!684")
        p.click(".loginform button.primary")
        p.wait_for_selector(".stats")

    def fits(p):
        p.evaluate("document.fonts.ready")
        assert p.evaluate("document.documentElement.scrollWidth <= innerWidth"), p.url

    def still(p):
        assert p.evaluate("""() => [...document.querySelectorAll('.trajectory i,.chart svg,.heading h1,.dot')]
            .every(e => getComputedStyle(e).animationName === 'none')""")

    monitor(page)
    page.emulate_media(reduced_motion="no-preference")
    page.goto(url + "/login")
    assert not page.is_visible("#motion-limit")
    assert page.get_attribute("#motion", "aria-describedby") is None
    page.click(".loginform button.primary")
    assert page.locator("[name=email]:invalid").count() and not page.inner_text("#post-status")
    page.click("#eye")
    assert page.get_attribute("#password", "type") == "text"
    page.click("#eye")
    assert page.get_attribute("#password", "type") == "password"
    page.select_option("#motion", "reduce")
    page.reload()
    assert page.input_value("#motion") == "reduce"
    still(page)
    login(page)
    still(page)
    page.select_option("#motion", "full")
    page.emulate_media(reduced_motion="reduce")
    page.wait_for_selector("#motion-limit")
    assert page.get_attribute("#motion", "aria-describedby") == "motion-limit"
    still(page)
    page.emulate_media(reduced_motion="no-preference")
    page.wait_for_selector("#motion-limit", state="hidden")
    assert page.locator(".chart svg").evaluate("e=>getComputedStyle(e).animationName") == "desk-draw"
    page.emulate_media(media="print")
    still(page)
    assert not page.is_visible("#motion")
    page.emulate_media(media="screen")
    # A held edge must stay inside the hit area throughout the press.
    box = page.locator(".topsearch").bounding_box()
    page.mouse.move(box["x"] + 2, box["y"] + box["height"]/2)
    page.mouse.down()
    page.wait_for_function("!document.querySelector('.glint')")
    assert page.locator(".topsearch").bounding_box() == box
    page.mouse.up()
    page.wait_for_selector("#finder input:focus")
    for key, selector in [("ArrowDown", ".primary"), ("ArrowDown", "[formaction]"),
                          ("ArrowUp", ".primary"), ("ArrowUp", "input")]:
        page.keyboard.press(key)
        assert page.locator("#finder " + selector + ":focus-visible").count() == 1
    page.keyboard.press("Escape")
    assert page.locator(".topsearch:focus").count()
    page.locator(".income").hover(position={"x": 20, "y": 25})
    page.wait_for_function("getComputedStyle(document.querySelector('.income'),'::after').opacity>0")
    page.mouse.move(0, 0)
    page.wait_for_function("getComputedStyle(document.querySelector('.income'),'::after').opacity==='0'")
    page.evaluate("()=>{for(let i=0;i<8;i++) document.querySelector('#theme').click()}")
    page.wait_for_function("!document.querySelector('.dawn')")
    assert page.get_attribute("#theme", "aria-pressed") == "false"
    page.locator("nav a").nth(1).click()
    page.wait_for_selector(".filters")
    assert page.locator("nav a").nth(1).get_attribute("aria-current") == "page"
    page.go_back()
    page.wait_for_selector(".stats")
    page.go_forward()
    page.wait_for_selector(".filters")
    assert page.input_value("#motion") == "full"
    print("PASS choice, device priority, print, invalid form, edge press, arrows, pointer exit, rapid theme, history")

    for lang, direction in [("ar", "rtl"), ("en", "ltr")]:
        context = page.context.browser.new_context(has_touch=True, viewport={"width": 320, "height": 844})
        touch = context.new_page()
        monitor(touch)
        touch.goto(url + "/login")
        if lang == "en":
            touch.tap("[data-language] button")
            touch.wait_for_selector("html[lang=en]")
            touch.tap("#theme")
        fits(touch)
        login(touch)
        assert touch.get_attribute("html", "dir") == direction
        assert (touch.get_attribute("html", "data-theme") == "dark") == (lang == "en")
        for width in (320, 390, 768, 1024, 1440):
            touch.set_viewport_size(dict(width=width, height=844))
            fits(touch)
            if width < 1001:
                touch.tap("#toggle")
                touch.wait_for_selector("body.open .shell[inert]", state="attached")
                assert touch.get_attribute("#toggle", "aria-expanded") == "true"
                assert touch.locator("#side :focus").count()
                touch.select_option("#motion", "reduce" if width == 390 else "system")
                touch.keyboard.press("Escape")
                assert touch.locator("#toggle:focus").count() and touch.locator("#side[inert]").count()
            if width == 390:
                still(touch)
            touch.tap(".topsearch")
            touch.wait_for_selector("#finder input:focus")
            fits(touch)
            touch.keyboard.press("Escape")
            assert not touch.is_visible("#finder")
        context.close()
        print("PASS touch", lang, "320 390 768 1024 1440")

    fallback = page.context.browser.new_page()
    monitor(fallback)
    fallback.add_init_script("""delete window.IntersectionObserver; delete Element.prototype.animate;
        Object.defineProperty(window,'localStorage',{get(){throw new Error('storage refused')}});""")
    fallback.goto(url + "/login")
    fallback.click("#theme")
    assert fallback.get_attribute("#theme", "aria-pressed") == "true"
    login(fallback)
    fallback.keyboard.press("Control+k")
    fallback.wait_for_selector("#finder input:focus")
    fallback.close()
    assert not errors, errors
    print("PASS unavailable APIs, blocked storage, no console or script errors")


if __name__ == "__main__":
    browser_smoke.exercise = exercise
    browser_smoke.main()
