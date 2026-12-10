const themeButton = document.querySelector("[data-theme-toggle]");
const root = document.documentElement;
function updateThemeButton() {
    themeButton?.setAttribute(
        "aria-pressed",
        String(root.dataset.theme === "dark"),
    );
}
updateThemeButton();
themeButton?.addEventListener("click", () => {
    root.dataset.theme = root.dataset.theme === "dark" ? "light" : "dark";
    try {
        localStorage.setItem("laundry-theme", root.dataset.theme);
    } catch {}
    updateThemeButton();
});

const menu = document.querySelector("[data-menu]");
function setMenu(open) {
    document.body.classList.toggle("menu-open", open);
    menu?.setAttribute("aria-expanded", String(open));
}
menu?.addEventListener("click", () =>
    setMenu(menu.getAttribute("aria-expanded") !== "true"),
);
document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setMenu(false);
});

const orderForm = document.querySelector("[data-estimate]");
if (orderForm) {
    const area = orderForm.elements.location_id;
    const showFee = () => {
        const fee = area.selectedOptions[0]?.dataset.fee;
        orderForm.querySelector("[data-delivery]").textContent =
            fee === undefined
                ? "Pilih area"
                : "Rp" + Number(fee).toLocaleString("id-ID");
    };
    area.addEventListener("change", showFee);
    showFee();
    document.querySelectorAll("[data-choose-service]").forEach((link) =>
        link.addEventListener("click", () => {
            orderForm.elements.service_id.value = link.dataset.chooseService;
        }),
    );
}
document.querySelectorAll("[data-confirm]").forEach((form) =>
    form.addEventListener("submit", (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    }),
);

const counter = document.querySelector("[data-counter]");
if (counter) {
    const quantity = counter.elements.weight;
    const updateTotal = () => {
        const service = counter.elements.service_id.selectedOptions[0];
        quantity.step = service?.dataset.unit === "pcs" ? "1" : "0.01";
        quantity.min = quantity.step;
        const amount = Number(service?.dataset.rate) * quantity.valueAsNumber;
        counter.querySelector("[data-counter-total]").textContent =
            Number.isFinite(amount) && quantity.validity.valid
                ? "Rp" + Math.round(amount).toLocaleString("id-ID")
                : "Pilih layanan dan isi jumlah";
    };
    counter.addEventListener("input", updateTotal);
    updateTotal();
}
