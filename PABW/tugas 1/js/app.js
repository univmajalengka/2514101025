document.addEventListener("DOMContentLoaded", function () {
    const menuButton = document.querySelector(".menu-toggle");
    const navigation = document.querySelector(".site-nav");

    function closeMenu() {
        if (!menuButton || !navigation) {
            return;
        }

        menuButton.setAttribute("aria-expanded", "false");
        navigation.classList.remove("is-open");
    }

    if (menuButton && navigation) {
        menuButton.addEventListener("click", function () {
            const isExpanded = menuButton.getAttribute("aria-expanded") === "true";
            menuButton.setAttribute("aria-expanded", String(!isExpanded));
            navigation.classList.toggle("is-open", !isExpanded);
        });

        navigation.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", closeMenu);
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && menuButton.getAttribute("aria-expanded") === "true") {
                closeMenu();
                menuButton.focus();
            }
        });
    }

    const form = document.querySelector("[data-booking-form]");

    if (!form) {
        return;
    }

    const serviceInputs = Array.from(form.querySelectorAll("[data-service-price]"));
    const daysInput = form.querySelector('[name="waktu_perjalanan"]');
    const participantsInput = form.querySelector('[name="jumlah_peserta"]');
    const packagePrice = document.getElementById("calculated-package-price");
    const totalPrice = document.getElementById("calculated-total");
    const currency = new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0
    });

    function updatePrice() {
        const selected = serviceInputs.filter(function (input) {
            return input.checked;
        });
        const price = selected.reduce(function (sum, input) {
            return sum + Number(input.dataset.servicePrice);
        }, 0);
        const days = Number(daysInput.value);
        const participants = Number(participantsInput.value);
        const validQuantity = Number.isSafeInteger(days)
            && days > 0
            && Number.isSafeInteger(participants)
            && participants > 0;
        const total = validQuantity ? BigInt(days) * BigInt(participants) * BigInt(price) : 0n;

        packagePrice.textContent = currency.format(price);
        totalPrice.textContent = currency.format(total);
        serviceInputs.forEach(function (input, index) {
            input.setCustomValidity(selected.length === 0 && index === 0
                ? "Pilih minimal satu pelayanan paket perjalanan."
                : "");
        });
    }

    serviceInputs.forEach(function (input) {
        input.addEventListener("change", updatePrice);
    });
    daysInput.addEventListener("input", updatePrice);
    participantsInput.addEventListener("input", updatePrice);
    updatePrice();
});
