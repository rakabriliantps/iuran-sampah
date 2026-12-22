(() => {
    const iconPaths = {
        dashboard:
            '<rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect>',
        group: '<circle cx="9" cy="8" r="3"></circle><circle cx="17" cy="9" r="2.5"></circle><path d="M3 19c.5-4 3-6 6-6s5.5 2 6 6M14 14c4 0 6 2 6 5"></path>',
        groups: '<circle cx="9" cy="8" r="3"></circle><circle cx="17" cy="9" r="2.5"></circle><path d="M3 19c.5-4 3-6 6-6s5.5 2 6 6M14 14c4 0 6 2 6 5"></path>',
        person: '<circle cx="12" cy="8" r="4"></circle><path d="M4 21c.8-5 3.5-7 8-7s7.2 2 8 7"></path>',
        person_add:
            '<circle cx="9" cy="8" r="3"></circle><path d="M3 19c.5-4 3-6 6-6 2 0 3.7.7 4.8 2M18 8v6M15 11h6"></path>',
        payments:
            '<rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle><path d="M6 9h2M16 15h2"></path>',
        account_balance:
            '<path d="M3 10h18M5 10v8M9 10v8M15 10v8M19 10v8M3 18h18M12 3l9 5H3l9-5Z"></path>',
        account_balance_wallet:
            '<rect x="3" y="6" width="18" height="13" rx="2"></rect><path d="M3 9h18M16 13h5v4h-5a2 2 0 0 1 0-4Z"></path>',
        qr_code_2:
            '<rect x="3" y="3" width="6" height="6" rx="1"></rect><rect x="15" y="3" width="6" height="6" rx="1"></rect><rect x="3" y="15" width="6" height="6" rx="1"></rect><path d="M15 15h3v3h-3zM20 15h1v3h-1zM15 20h3v1h-3zM20 20h1v1h-1z"></path>',
        receipt_long:
            '<path d="M6 3v18l3-2 3 2 3-2 3 2V3l-3 2-3-2-3 2-3-2Z"></path><path d="M9 9h6M9 13h6"></path>',
        article:
            '<rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M9 8h6M9 12h6M9 16h4"></path>',
        assessment: '<path d="M4 20V10M10 20V4M16 20v-7M22 20V7"></path>',
        manage_accounts:
            '<circle cx="10" cy="8" r="3"></circle><path d="M4 20c.6-4 2.6-6 6-6 2 0 3.6.7 4.7 2M18 13l1 1 2-2M21 16a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path>',
        logout: '<path d="M10 4H5v16h5M14 8l4 4-4 4M8 12h10"></path>',
        check_circle:
            '<circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16.5 9"></path>',
        check: '<path d="m5 12 4 4L19 6"></path>',
        close: '<path d="M6 6l12 12M18 6 6 18"></path>',
        error: '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v6M12 17h.01"></path>',
        warning:
            '<path d="M10.3 3.7 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z"></path><path d="M12 9v4M12 17h.01"></path>',
        info: '<circle cx="12" cy="12" r="9"></circle><path d="M12 11v5M12 8h.01"></path>',
        progress_activity:
            '<circle cx="12" cy="12" r="9" opacity=".25"></circle><path d="M21 12a9 9 0 0 0-9-9"></path>',
        schedule:
            '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
        alarm: '<circle cx="12" cy="13" r="7"></circle><path d="M12 10v3l2 2M5 3l3 3M19 3l-3 3"></path>',
        arrow_forward: '<path d="M5 12h14M13 6l6 6-6 6"></path>',
        arrow_back: '<path d="M19 12H5M11 6l-6 6 6 6"></path>',
        edit: '<path d="M4 20h4l11-11-4-4L4 16v4ZM13 7l4 4"></path>',
        delete: '<path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"></path>',
        add: '<path d="M12 5v14M5 12h14"></path>',
        search: '<circle cx="10.5" cy="10.5" r="6.5"></circle><path d="m15.5 15.5 5 5"></path>',
        list_alt:
            '<path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"></path>',
    };

    async function applyFallback() {
        if (document.fonts?.ready) await document.fonts.ready;
        if (document.fonts?.check?.('24px "Material Symbols Outlined"')) return;

        document
            .querySelectorAll(".material-symbols-outlined")
            .forEach((element) => {
                if (element.dataset.sipasIconFallback === "true") return;
                const name = element.textContent.trim();
                const paths =
                    iconPaths[name] ||
                    '<circle cx="12" cy="12" r="9"></circle><path d="M12 8v8M8 12h8"></path>';
                element.dataset.sipasIconFallback = "true";
                element.setAttribute("aria-hidden", "true");
                element.innerHTML =
                    '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
                    paths +
                    "</svg>";
            });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", applyFallback);
    } else {
        applyFallback();
    }
})();
