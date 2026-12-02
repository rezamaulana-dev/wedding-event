import {
    Activity,
    AlertCircle,
    AlertTriangle,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    BadgeCheck,
    Ban,
    Building2,
    Calendar,
    CalendarCheck,
    CalendarClock,
    CalendarDays,
    Camera,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronFirst,
    ChevronLast,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    CircleCheck,
    CircleHelp,
    CircleX,
    ClipboardList,
    Clock,
    Copy,
    CreditCard,
    Download,
    ExternalLink,
    Eye,
    FileBarChart,
    FileDown,
    FileSpreadsheet,
    Filter,
    Gift,
    GlassWater,
    Heart,
    HeartHandshake,
    History,
    Image,
    Inbox,
    Info,
    KeyRound,
    LayoutDashboard,
    LayoutGrid,
    LayoutList,
    List,
    Loader2,
    Lock,
    LogIn,
    LogOut,
    Mail,
    MailOpen,
    Map,
    MapPin,
    MapPinned,
    Menu,
    MoreHorizontal,
    PanelLeftClose,
    PanelLeftOpen,
    Pencil,
    Phone,
    Play,
    Plus,
    Printer,
    QrCode,
    Quote,
    RefreshCw,
    RotateCcw,
    Save,
    Scan,
    ScanLine,
    Search,
    Send,
    Settings,
    ShieldCheck,
    Sparkles,
    Square,
    Trash2,
    TriangleAlert,
    Upload,
    UserCheck,
    UserCog,
    UserRound,
    Users,
    UsersRound,
    UserX,
    Wallet,
    X,
    XCircle,
} from 'lucide';

const icons = {
    Activity,
    AlertCircle,
    AlertTriangle,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    BadgeCheck,
    Ban,
    Building2,
    Calendar,
    CalendarCheck,
    CalendarClock,
    CalendarDays,
    Camera,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronFirst,
    ChevronLast,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    CircleCheck,
    CircleHelp,
    CircleX,
    ClipboardList,
    Clock,
    Copy,
    CreditCard,
    Download,
    ExternalLink,
    Eye,
    FileBarChart,
    FileDown,
    FileSpreadsheet,
    Filter,
    Gift,
    GlassWater,
    Heart,
    HeartHandshake,
    History,
    Image,
    Inbox,
    Info,
    KeyRound,
    LayoutDashboard,
    LayoutGrid,
    LayoutList,
    List,
    Loader2,
    Lock,
    LogIn,
    LogOut,
    Mail,
    MailOpen,
    Map,
    MapPin,
    MapPinned,
    Menu,
    MoreHorizontal,
    PanelLeftClose,
    PanelLeftOpen,
    Pencil,
    Phone,
    Play,
    Plus,
    Printer,
    QrCode,
    Quote,
    RefreshCw,
    RotateCcw,
    Save,
    Scan,
    ScanLine,
    Search,
    Send,
    Settings,
    ShieldCheck,
    Sparkles,
    Square,
    Trash2,
    TriangleAlert,
    Upload,
    UserCheck,
    UserCog,
    UserRound,
    Users,
    UsersRound,
    UserX,
    Wallet,
    X,
    XCircle,
};

export function refreshIcons() {
    createIcons({
        icons,
        attrs: {
            'stroke-width': 1.8,
            'aria-hidden': 'true',
        },
        nameAttr: 'data-lucide',
    });
}

import { createIcons } from 'lucide';

const TOAST_TONES = {
    success: { container: 'toast-success', icon: 'check-circle-2', color: 'text-success' },
    error: { container: 'toast-error', icon: 'circle-x', color: 'text-danger' },
    info: { container: 'toast-info', icon: 'info', color: 'text-info' },
};

export function toast(message, type = 'success', title = null) {
    const stack = document.getElementById('toast-stack');

    if (!stack || !message) {
        return;
    }

    const tone = TOAST_TONES[type] ?? TOAST_TONES.info;
    const node = document.createElement('div');
    node.className = `toast ${tone.container} animate-fade-up`;
    node.setAttribute('role', 'status');

    const iconWrap = document.createElement('span');
    iconWrap.className = `mt-0.5 shrink-0 ${tone.color}`;
    const icon = document.createElement('i');
    icon.setAttribute('data-lucide', tone.icon);
    icon.className = 'h-5 w-5';
    iconWrap.appendChild(icon);

    const content = document.createElement('div');
    content.className = 'min-w-0 flex-1';
    if (title) {
        const heading = document.createElement('p');
        heading.className = 'text-sm font-semibold text-ink';
        heading.textContent = title;
        content.appendChild(heading);
    }
    const text = document.createElement('p');
    text.className = 'text-sm leading-snug text-cocoa';
    text.textContent = message;
    content.appendChild(text);

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'text-muted transition hover:text-ink';
    close.setAttribute('aria-label', 'Tutup notifikasi');
    const closeIcon = document.createElement('i');
    closeIcon.setAttribute('data-lucide', 'x');
    closeIcon.className = 'h-4 w-4';
    close.appendChild(closeIcon);

    node.append(iconWrap, content, close);
    stack.appendChild(node);
    refreshIcons();

    const remove = () => {
        node.style.opacity = '0';
        node.style.transform = 'translateY(-6px)';
        node.style.transition = 'all .2s ease';
        window.setTimeout(() => node.remove(), 200);
    };

    close.addEventListener('click', remove);
    window.setTimeout(remove, 6000);
}

async function apiRequest(url, options = {}) {
    const { method = 'GET', body = null, headers = {} } = options;
    const requestHeaders = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...headers,
    };

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (token) {
        requestHeaders['X-CSRF-TOKEN'] = token;
    }

    const config = { method, headers: requestHeaders, credentials: 'same-origin' };

    if (body instanceof FormData) {
        config.body = body;
    } else if (body !== null && body !== undefined) {
        requestHeaders['Content-Type'] = 'application/json';
        config.body = JSON.stringify(body);
    }

    let response;
    try {
        response = await fetch(url, config);
    } catch {
        const error = new Error('Koneksi gagal. Periksa jaringan Anda lalu coba lagi.');
        error.status = 0;
        throw error;
    }

    let data = null;
    const contentType = response.headers.get('content-type') ?? '';
    if (contentType.includes('application/json')) {
        try {
            data = await response.json();
        } catch {
            data = null;
        }
    }

    if (!response.ok) {
        const message =
            data?.message ||
            (response.status === 419
                ? 'Sesi Anda telah berakhir. Muat ulang halaman lalu coba lagi.'
                : 'Terjadi kesalahan. Silakan coba lagi.');

        const error = new Error(message);
        error.status = response.status;
        error.errors = data?.errors ?? {};
        error.data = data;
        throw error;
    }

    return data;
}

function setLoading(button, loading, loadingLabel = 'Memproses...') {
    if (!button) {
        return;
    }

    if (loading) {
        if (!button.dataset.originalHtml) {
            button.dataset.originalHtml = button.innerHTML;
        }
        button.disabled = true;
        button.classList.add('opacity-70');
        button.innerHTML = `<span class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"></span><span>${loadingLabel}</span>`;
    } else {
        button.disabled = false;
        button.classList.remove('opacity-70');
        if (button.dataset.originalHtml) {
            button.innerHTML = button.dataset.originalHtml;
            delete button.dataset.originalHtml;
            refreshIcons();
        }
    }
}

function clearFormErrors(form) {
    form.querySelectorAll('.error-text[data-generated]').forEach((node) => node.remove());
    form.querySelectorAll('.border-danger').forEach((node) => {
        node.classList.remove('border-danger', 'focus:border-danger', 'focus:ring-danger/20');
    });
    form.querySelectorAll('[data-error-box]').forEach((node) => {
        node.classList.add('hidden');
        node.textContent = '';
    });
}

function applyFormErrors(form, errors = {}, fallbackMessage = null) {
    let firstField = null;

    Object.entries(errors).forEach(([field, messages]) => {
        const input = form.querySelector(`[name="${CSS.escape(field)}"]`);
        const message = Array.isArray(messages) ? messages[0] : messages;

        if (input) {
            input.classList.add('border-danger', 'focus:border-danger', 'focus:ring-danger/20');
            const error = document.createElement('p');
            error.className = 'error-text';
            error.dataset.generated = 'true';
            error.textContent = message;
            (input.closest('[data-field]') ?? input.parentElement).appendChild(error);
            firstField ??= input;
        }
    });

    const box = form.querySelector('[data-error-box]');
    if (box && fallbackMessage && Object.keys(errors).length === 0) {
        box.textContent = fallbackMessage;
        box.classList.remove('hidden');
    }

    firstField?.focus();
    refreshIcons();
}

function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    modal.dispatchEvent(new CustomEvent('modal:open'));
    refreshIcons();
}

function closeModal(id) {
    const modal = id ? document.getElementById(id) : document.querySelector('[data-modal].flex');
    if (!modal) {
        return;
    }
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    if (!document.querySelector('[data-modal].flex')) {
        document.body.classList.remove('overflow-hidden');
    }
    modal.dispatchEvent(new CustomEvent('modal:close'));
}

let confirmResolver = null;

function confirmAction({
    title = 'Konfirmasi tindakan',
    message = 'Apakah Anda yakin ingin melanjutkan?',
    confirmLabel = 'Ya, lanjutkan',
    cancelLabel = 'Batal',
    tone = 'danger',
} = {}) {
    const modal = document.getElementById('confirm-modal');
    if (!modal) {
        return Promise.resolve(window.confirm(message));
    }

    modal.querySelector('[data-confirm-title]').textContent = title;
    modal.querySelector('[data-confirm-message]').textContent = message;
    const confirmButton = modal.querySelector('[data-confirm-accept]');
    confirmButton.textContent = confirmLabel;
    confirmButton.className = tone === 'danger' ? 'btn-danger' : 'btn-primary';
    modal.querySelector('[data-confirm-cancel]').textContent = cancelLabel;

    openModal('confirm-modal');

    return new Promise((resolve) => {
        confirmResolver = resolve;
    });
}

function settleConfirm(value) {
    if (confirmResolver) {
        confirmResolver(value);
        confirmResolver = null;
    }
    closeModal('confirm-modal');
}

function setupSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    const main = document.getElementById('app-main');
    if (!sidebar || !main) {
        return;
    }

    const collapseKey = 'wedding.sidebar.collapsed';
    const collapsed = localStorage.getItem(collapseKey) === '1';

    const applyCollapsed = (value) => {
        sidebar.classList.toggle('lg:w-[84px]', value);
        sidebar.classList.toggle('lg:w-[272px]', !value);
        main.classList.toggle('lg:pl-[84px]', value);
        main.classList.toggle('lg:pl-[272px]', !value);
        sidebar.querySelectorAll('[data-sidebar-label], [data-sidebar-brand]').forEach((node) => {
            node.classList.toggle('lg:hidden', value);
        });
        sidebar.querySelectorAll('[data-sidebar-link]').forEach((node) => {
            node.classList.toggle('lg:justify-center', value);
        });
        const icon = document.querySelector('[data-collapse-icon]');
        if (icon) {
            icon.setAttribute('data-lucide', value ? 'panel-left-open' : 'panel-left-close');
            refreshIcons();
        }
    };

    applyCollapsed(collapsed);

    document.querySelectorAll('[data-sidebar-collapse]').forEach((button) => {
        button.addEventListener('click', () => {
            const isCollapsed = sidebar.classList.contains('lg:w-[84px]');
            localStorage.setItem(collapseKey, isCollapsed ? '0' : '1');
            applyCollapsed(!isCollapsed);
        });
    });

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-open');
        });
    });

    document.querySelectorAll('[data-sidebar-backdrop]').forEach((button) => {
        button.addEventListener('click', () => document.body.classList.remove('sidebar-open'));
    });

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => document.body.classList.remove('sidebar-open'));
    });
}

function setupFlashMessages() {
    const holder = document.getElementById('flash-messages');
    if (!holder) {
        return;
    }

    ['success', 'error', 'info'].forEach((type) => {
        const message = holder.dataset[type];
        if (message) {
            toast(message, type);
        }
    });
}

function setupDelegatedEvents() {
    document.addEventListener('click', async (event) => {
        const openTrigger = event.target.closest('[data-modal-open]');
        if (openTrigger) {
            event.preventDefault();
            openModal(openTrigger.getAttribute('data-modal-open'));
        }

        const closeTrigger = event.target.closest('[data-modal-close]');
        if (closeTrigger) {
            event.preventDefault();
            closeModal(closeTrigger.closest('[data-modal]')?.id);
        }

        if (event.target.matches('[data-modal]')) {
            closeModal(event.target.id);
        }

        const copyTrigger = event.target.closest('[data-copy]');
        if (copyTrigger) {
            event.preventDefault();
            const value =
                copyTrigger.getAttribute('data-copy') ||
                document.querySelector(copyTrigger.getAttribute('data-copy-target'))?.textContent?.trim();

            if (value) {
                try {
                    await navigator.clipboard.writeText(value);
                    toast('Berhasil disalin ke clipboard.', 'success');
                } catch {
                    toast('Gagal menyalin. Salin teks secara manual.', 'error');
                }
            }
        }

        const passwordTrigger = event.target.closest('[data-password-toggle]');
        if (passwordTrigger) {
            const input = document.querySelector(passwordTrigger.getAttribute('data-password-toggle'));
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }

        const dropdownTrigger = event.target.closest('[data-dropdown-toggle]');
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
            if (!dropdownTrigger || !dropdownTrigger.parentElement.contains(menu)) {
                menu.classList.add('hidden');
            }
        });
        if (dropdownTrigger) {
            const menu = dropdownTrigger.parentElement.querySelector('[data-dropdown-menu]');
            menu?.classList.toggle('hidden');
        }

        const confirmAccept = event.target.closest('[data-confirm-accept]');
        if (confirmAccept) {
            settleConfirm(true);
        }

        const confirmCancel = event.target.closest('[data-confirm-cancel]');
        if (confirmCancel) {
            settleConfirm(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-modal].flex').forEach((modal) => closeModal(modal.id));
            document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => menu.classList.add('hidden'));
        }
    });

    document.addEventListener('change', (event) => {
        const input = event.target.closest('input[type="file"][data-preview-target]');
        if (!input) {
            return;
        }
        const target = document.querySelector(input.getAttribute('data-preview-target'));
        if (target && input.files?.[0]) {
            target.src = URL.createObjectURL(input.files[0]);
            target.classList.remove('hidden');
        }
    });

    document.querySelectorAll('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', () => {
            clearFormErrors(form);
            const submit = form.querySelector('[type="submit"]');
            if (submit && !form.dataset.submitting) {
                form.dataset.submitting = '1';
                window.setTimeout(() => delete form.dataset.submitting, 1500);
            }
        });
    });
}

window.api = apiRequest;
window.toast = toast;
window.confirmAction = confirmAction;
window.setLoading = setLoading;
window.applyFormErrors = applyFormErrors;
window.clearFormErrors = clearFormErrors;
window.refreshIcons = refreshIcons;
window.openModal = openModal;
window.closeModal = closeModal;

document.addEventListener('DOMContentLoaded', () => {
    refreshIcons();
    setupSidebar();
    setupDelegatedEvents();
    setupFlashMessages();
});
