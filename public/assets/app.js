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
