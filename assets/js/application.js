(() => {
    "use strict";

    const navToggle = document.querySelector(".c-nav__toggle");
    const navMenu = document.querySelector(".c-header__menu");

    if (navToggle && navMenu) {
        navToggle.addEventListener("click", () => {
            const isOpen = navToggle.getAttribute("aria-expanded") === "true";
            navToggle.setAttribute("aria-expanded", String(!isOpen));
            navMenu.classList.toggle("c-header__menu--open", !isOpen);
        });
    }

    const modalTriggers = document.querySelectorAll("[data-open-modal]");
    let lastModalTrigger = null;

    if (new URLSearchParams(window.location.search).get("login") === "1") {
        const loginModal = document.getElementById("login-modal");
        if (loginModal && typeof loginModal.showModal === "function") {
            loginModal.showModal();
            lastModalTrigger = document.querySelector('[data-open-modal="login-modal"]');
        }
    }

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

        modal.addEventListener("keydown", (event) => {
            if (event.key !== "Tab") {
                return;
            }
            const focusable = Array.from(modal.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            ));
            if (focusable.length === 0) {
                event.preventDefault();
                return;
            }
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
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
    const consentCookieName = consentBanner ? consentBanner.dataset.cookieName : "";
    const consentCookieDays = consentBanner ? Number(consentBanner.dataset.cookieDays) : 7;
    const consentCookieSecure = consentBanner && consentBanner.dataset.cookieSecure === "true";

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
            expires.setDate(expires.getDate() + consentCookieDays);
            const secure = consentCookieSecure || window.location.protocol === "https:" ? "; Secure" : "";
            document.cookie = `${consentCookieName}=${choice}; expires=${expires.toUTCString()}; path=/; SameSite=Lax${secure}`;
            consentBanner.hidden = true;
        });
    });
})();
