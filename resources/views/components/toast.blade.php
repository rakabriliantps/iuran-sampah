@props(['showErrors' => true])

<div id="toast-container" aria-live="polite" aria-atomic="true"></div>

<style>
    #toast-container {
        position: fixed;
        right: 24px;
        top: 24px;
        z-index: 1000;
        width: min(384px, calc(100vw - 48px));
        display: flex;
        flex-direction: column;
        gap: 12px;
        font-family: "Plus Jakarta Sans", system-ui, sans-serif;
        pointer-events: none;
    }

    #toast-container .sipas-toast {
        box-sizing: border-box;
        width: 100%;
        min-height: 64px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 14px;
        box-shadow: 0 12px 35px rgba(38, 53, 45, 0.16);
        pointer-events: auto;
        opacity: 0;
        transform: translateX(28px);
        transition: opacity 300ms ease, transform 300ms ease;
    }

    #toast-container .sipas-toast.is-visible {
        opacity: 1;
        transform: translateX(0);
    }

    #toast-container .sipas-toast-icon {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: grid;
        place-items: center;
        border-radius: 10px;
    }

    #toast-container .sipas-toast-content {
        min-width: 0;
        flex: 1;
    }

    #toast-container .sipas-toast-message {
        margin: 0;
        font-size: 14px;
        line-height: 20px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    #toast-container .sipas-toast-close {
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        display: grid;
        place-items: center;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: inherit;
        cursor: pointer;
        opacity: 0.75;
    }

    #toast-container .sipas-toast-close:hover {
        background: rgba(0, 0, 0, 0.06);
        opacity: 1;
    }

    @keyframes sipas-toast-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #toast-container .sipas-toast {
            transition: none !important;
        }
    }

    @media (max-width: 640px) {
        #toast-container {
            right: 12px;
            left: 12px;
            top: 12px;
            width: auto;
            max-width: none;
        }
    }
</style>

<script>
    window.SipasToast = (() => {
        const container = document.getElementById('toast-container');
        const activeToasts = new Set();

        const styles = {
            success: {
                icon: '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16.5 9"></path></svg>',
                shell: 'sipas-toast-success',
                iconShell: 'sipas-toast-icon-success'
            },
            error: {
                icon: '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v6"></path><path d="M12 17h.01"></path></svg>',
                shell: 'sipas-toast-error',
                iconShell: 'sipas-toast-icon-error'
            },
            warning: {
                icon: '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.7 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z"></path><path d="M12 9v4"></path><path d="M12 17h.01"></path></svg>',
                shell: 'sipas-toast-warning',
                iconShell: 'sipas-toast-icon-warning'
            },
            info: {
                icon: '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path></svg>',
                shell: 'sipas-toast-info',
                iconShell: 'sipas-toast-icon-info'
            },
            loading: {
                icon: '<svg class="sipas-toast-spinner" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="9" opacity=".25"></circle><path d="M21 12a9 9 0 0 0-9-9"></path></svg>',
                shell: 'sipas-toast-loading',
                iconShell: 'sipas-toast-icon-loading'
            }
        };

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = String(value);
            return div.innerHTML;
        }

        function show(message, type = 'info', options = {}) {
            if (!container || !message) return null;

            const toastKey = type + ':' + String(message);
            if (activeToasts.has(toastKey)) return null;
            activeToasts.add(toastKey);

            const style = styles[type] || styles.info;
            const duration = type === 'error' ? 7000 : (options.duration || 4500);
            const toast = document.createElement('div');

            toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
            toast.className = 'sipas-toast ' + style.shell;

            toast.innerHTML = '<span class="sipas-toast-icon ' + style.iconShell + '">' + style.icon + '</span>' +
                '<div class="sipas-toast-content"><p class="sipas-toast-message">' + escapeHtml(message) + '</p></div>' +
                (type !== 'loading' ?
                    '<button type="button" class="sipas-toast-close" aria-label="Tutup notifikasi"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg></button>' :
                    '');

            container.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('is-visible'));

            let timer = null;
            const dismiss = () => {
                if (timer) clearTimeout(timer);
                toast.classList.remove('is-visible');
                window.setTimeout(() => {
                    toast.remove();
                    activeToasts.delete(toastKey);
                }, 300);
            };

            toast.querySelector('.sipas-toast-close')?.addEventListener('click', dismiss);
            if (type !== 'loading') timer = window.setTimeout(dismiss, duration);

            return {
                element: toast,
                dismiss
            };
        }

        return {
            show
        };
    })();
</script>

@if(session('success'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.SipasToast?.show(@json(session('success')), 'success');
    });
</script>
@endif

@if(session('error'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.SipasToast?.show(@json(session('error')), 'error');
    });
</script>
@endif

@if(session('warning'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.SipasToast?.show(@json(session('warning')), 'warning');
    });
</script>
@endif

@if(session('info'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.SipasToast?.show(@json(session('info')), 'info');
    });
</script>
@endif

@if($showErrors && $errors->any())
@php($firstError = $errors->first())
<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.SipasToast?.show(@json($firstError), 'error');
    });
</script>
@endif