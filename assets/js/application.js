(() => {
    "use strict";

    const navToggle = document.querySelector(".c-nav-toggle");
    const navMenu = document.querySelector(".c-header__menu");

    if (navToggle && navMenu) {
        navToggle.addEventListener("click", () => {
            const isOpen = navToggle.getAttribute("aria-expanded") === "true";
            navToggle.setAttribute("aria-expanded", String(!isOpen));
            navMenu.classList.toggle("is-open", !isOpen);
        });
    }

    const modalTriggers = document.querySelectorAll("[data-open-modal]");
    let lastModalTrigger = null;

    modalTriggers.forEach((trigger) => {
        trigger.addEventListener("click", () => {
            const modal = document.getElementById(trigger.dataset.openModal);
            if (!modal || typeof modal.showModal !== "function") {
                return;
            }

            lastModalTrigger = trigger;
            modal.showModal();
        });
    });

    document.querySelectorAll(".c-modal").forEach((modal) => {
        modal.addEventListener("cancel", (event) => {
            event.preventDefault();
            closeModal(modal);
        });

        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });

        modal.querySelectorAll("[data-close-modal]").forEach((button) => {
            button.addEventListener("click", () => closeModal(modal));
        });
    });

    function closeModal(modal) {
        modal.close();
        if (lastModalTrigger) {
            lastModalTrigger.focus();
        }
    }

    document.querySelectorAll("[data-auth-form]").forEach((form) => submitAuthForm(form));

    function submitAuthForm(form) {
        if (form.dataset.bound === "true") {
            return;
        }
        form.dataset.bound = "true";

        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            const status = form.querySelector("[data-auth-status]");
            const submitButton = form.querySelector('[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
            }

            try {
                const response = await fetch(form.action, {
                    method: "POST",
                    body: new FormData(form),
                    headers: { "Accept": "application/json" }
                });
                const result = await response.json();

                if (status) {
                    status.hidden = false;
                    status.textContent = result.message || "The request could not be completed.";
                    status.dataset.state = response.ok ? "success" : "error";
                }

                if (response.ok && form.dataset.authForm === "login") {
                    if (typeof result.csrf_token === "string") {
                        document.querySelectorAll('input[name="csrf_token"]').forEach((field) => {
                            field.value = result.csrf_token;
                        });
                        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        if (csrfMeta) {
                            csrfMeta.setAttribute("content", result.csrf_token);
                        }
                    }
                    window.location.reload();
                }
            } catch (error) {
                if (status) {
                    status.hidden = false;
                    status.textContent = "The request could not be completed.";
                    status.dataset.state = "error";
                }
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                }
            }
        });
    }

    const consentBanner = document.querySelector("[data-consent-banner]");
    const consentCookieName = "faithguard_consent";

    function readConsent() {
        return document.cookie
            .split("; ")
            .find((row) => row.startsWith(consentCookieName + "="));
    }

    if (consentBanner && !readConsent()) {
        consentBanner.hidden = false;
    }

    consentBanner?.querySelectorAll("[data-consent]").forEach((button) => {
        button.addEventListener("click", () => {
            const choice = button.dataset.consent === "all" ? "all" : "necessary";
            const expires = new Date();
            expires.setDate(expires.getDate() + 7);
            document.cookie = `${consentCookieName}=${choice}; expires=${expires.toUTCString()}; path=/; SameSite=Lax`;
            consentBanner.hidden = true;
        });
    });
})();
