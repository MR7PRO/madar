const one = (s) => document.querySelector(s);
const menu = one("#toggle");
const side = one("#side");
const narrow = matchMedia("(max-width: 1000px)");
function toggleMenu(open) {
    const restoreFocus = document.body.classList.contains("open") || side?.contains(document.activeElement);
    document.body.classList.toggle("open", open);
    menu?.setAttribute("aria-expanded", String(open));
    if (!side) return;
    side.inert = narrow.matches && !open;
    one(".shell").inert = open;
    if (open) side.querySelector("a").focus();
    else if (narrow.matches && restoreFocus) menu.focus({ preventScroll: true });
}
if (side) side.inert = narrow.matches;
narrow.addEventListener("change", () => toggleMenu(false));
menu?.addEventListener("click", () => toggleMenu(true));
one("#shade")?.addEventListener("click", () => toggleMenu(false));
const finder = one("#finder");
one(".topsearch")?.addEventListener("click", () => finder.showModal());
one("[data-close]")?.addEventListener("click", () => finder.close());
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && document.body.classList.contains("open"))
        toggleMenu(false);
    if (!finder || finder.open || document.body.classList.contains("open"))
        return;
    const shortcut = (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k";
    const slash = e.key === "/" && !e.target.matches("input,textarea,select");
    if (shortcut || slash) {
        e.preventDefault();
        finder.showModal();
    }
});
const theme = one("#theme");
const root = document.documentElement;
theme.setAttribute("aria-pressed", String(root.dataset.theme === "dark"));
theme.addEventListener("click", () => {
    const next = root.dataset.theme === "dark" ? "light" : "dark";
    root.classList.add("theme-switch");
    root.dataset.theme = next;
    theme.setAttribute("aria-pressed", String(next === "dark"));
    try {
        localStorage.setItem("madar.theme", next);
    } catch {}
});
let edited = false;
document.addEventListener("input", (e) => {
    if (e.target.form?.method === "post") edited = true;
});
one("[data-language]").addEventListener("submit", (e) => {
    if (edited && !confirm(e.currentTarget.dataset.warning)) e.preventDefault();
});
const eye = one("#eye");
const label = eye?.getAttribute("aria-label");
eye?.addEventListener("click", () => {
    const p = one("#password");
    p.type = p.type === "password" ? "text" : "password";
    eye.setAttribute("aria-pressed", String(p.type === "text"));
    eye.setAttribute(
        "aria-label",
        p.type === "password" ? label : eye.dataset.hide,
    );
});
one("[data-print]")?.addEventListener("click", () => window.print());
one("[data-submit]")?.addEventListener("change", (e) =>
    e.target.form.requestSubmit(),
);
const postStatus = one("#post-status");
document.querySelectorAll('form[method="post"]:not([data-language])').forEach((form) => {
    form.addEventListener("submit", (event) => {
        if (event.defaultPrevented) return;
        form.querySelectorAll("button:not([type=button])").forEach((b) => (b.disabled = true));
        postStatus.textContent = postStatus.dataset.message;
    });
});
window.addEventListener("pageshow", () => {
    document.querySelectorAll("button:disabled").forEach((b) => (b.disabled = false));
    postStatus.textContent = "";
});

const phone = one('[aria-describedby="phone-help"]');
if (phone) {
    const updatePhone = () => {
        phone.setCustomValidity("");
        if (phone.validity.patternMismatch || phone.validity.valueMissing)
            phone.setCustomValidity(one("#phone-help").textContent.trim());
    };
    phone.addEventListener("input", updatePhone);
    phone.addEventListener("invalid", updatePhone);
}
one('.notice[role="alert"]')?.focus();

// A shared device can always request less motion than the saved setting.
const reduced = matchMedia("(prefers-reduced-motion: reduce)");
const fine = matchMedia("(hover: hover) and (pointer: fine)");
const printing = matchMedia("print");
const preference = one("#motion");
const effects = new Map();
const canMove = () => !document.hidden && !printing.matches &&
    !reduced.matches && root.dataset.motion !== "reduce";

function syncMotion() {
    preference.value = root.dataset.motion || "system";
    one("#motion-limit").hidden = !reduced.matches;
    if (reduced.matches) preference.setAttribute("aria-describedby", "motion-limit");
    else preference.removeAttribute("aria-describedby");
    if (!canMove()) {
        stopLight();
        for (const effect of effects.values()) effect.cancel();
    }
}
preference.addEventListener("change", () => {
    root.dataset.motion = preference.value;
    syncMotion();
    try { localStorage.setItem("madar.motion", preference.value); } catch {}
});
preference.closest("label").hidden = false;

// Only a disposable paint layer moves. Keep the clicked edge under the pointer.
function pulse(host, event, kind) {
    if (!canMove() || !Element.prototype.animate) return;
    const box = host.getBoundingClientRect();
    const wave = document.createElement("span");
    wave.className = kind;
    wave.setAttribute("aria-hidden", "true");
    const themePulse = kind === "dawn";
    const x = event.detail || event.pointerType ? event.clientX : box.left + box.width / 2;
    const y = event.detail || event.pointerType ? event.clientY : box.top + box.height / 2;
    wave.style.left = (themePulse ? x : x - box.left) + "px";
    wave.style.top = (themePulse ? y : y - box.top) + "px";
    effects.get(host)?.cancel();
    (themePulse ? document.body : host).append(wave);
    const effect = wave.animate([
        { opacity: .27, transform: "translate(-50%,-50%) scale(.06)" },
        { opacity: 0, transform: "translate(-50%,-50%) scale(1)" }
    ], { duration: themePulse ? 420 : 300, easing: "cubic-bezier(.2,.65,.3,1)" });
    effects.set(host, effect);
    effect.onfinish = effect.oncancel = () => {
        wave.remove();
        if (effects.get(host) === effect) effects.delete(host);
    };
}
document.addEventListener("pointerdown", event => {
    if (event.button !== 0 || !event.isPrimary) return;
    const host = event.target.closest("nav a, .queues a, .topsearch, .btn:not(:disabled), button.plain:not(:disabled)");
    if (host && host !== theme) pulse(host, event, "glint");
}, { passive: true });
document.addEventListener("pointercancel", () => {
    for (const effect of effects.values()) effect.cancel();
});
theme.addEventListener("click", event => pulse(theme, event, "dawn"));

// Only illustrated regions and metric tiles track a pointer. One pending frame.
let lit, frame;
function stopLight() {
    cancelAnimationFrame(frame);
    lit?.classList.remove("lit");
    lit = null;
}
for (const surface of document.querySelectorAll(".cover, .income, .balances a")) {
    surface.addEventListener("pointermove", event => {
        if (event.pointerType === "touch" || !fine.matches || !canMove()) return;
        lit = surface;
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => {
            const box = surface.getBoundingClientRect();
            const x = event.clientX - box.left, y = event.clientY - box.top;
            surface.style.setProperty("--light-x", x + "px");
            surface.style.setProperty("--light-y", y + "px");
            surface.style.setProperty("--tilt", (x / box.width - .5) * 8 + "deg");
            surface.classList.add("lit");
        });
    }, { passive: true });
    for (const type of ["pointerleave", "pointercancel"]) surface.addEventListener(type, stopLight);
}
for (const query of [reduced, printing]) query.addEventListener("change", syncMotion);
fine.addEventListener("change", stopLight);
document.addEventListener("visibilitychange", syncMotion);
window.addEventListener("pagehide", stopLight);
window.addEventListener("pageshow", syncMotion);
syncMotion();

// Native document navigation. Move only the active rail from the previous row.
const current = one("nav a[aria-current]");
if (current && document.referrer && canMove() && !narrow.matches) {
    const from = new URL(document.referrer);
    const prior = [...document.querySelectorAll("nav a")].find(link =>
        link.origin === from.origin && link.pathname === from.pathname);
    if (prior && prior !== current) {
        current.style.setProperty("--prior", prior.offsetTop - current.offsetTop + "px");
        current.classList.add("arriving");
    }
}
finder?.addEventListener("keydown", event => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
    const choices = [...finder.querySelectorAll("input, .duo button, a")];
    const i = choices.indexOf(event.target);
    if (i < 0 || !["ArrowDown", "ArrowUp"].includes(event.key)) return;
    event.preventDefault();
    choices[(i + (event.key === "ArrowDown" ? 1 : -1) + choices.length) % choices.length].focus();
});
const lower = one(".charts + .card h2");
if (lower && "IntersectionObserver" in window && canMove()) {
    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        if (canMove()) lower.classList.add("in-view");
        observer.disconnect();
    });
    observer.observe(lower);
}
