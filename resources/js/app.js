import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

document.addEventListener('DOMContentLoaded', () => {
    initTooltips();
    initFlashMessages();
    initCharacterCounters();
    initLikeButtons();
    initCopyButtons();
    initReportModal();
    initChat();
    initAutoResize();
    initIncomingCalls();
    initCallPage();
    initJitsi();
    initCompatibilityCheck();
    initKeyboardShortcuts();
});

function initTooltips() {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((element) => {
        new bootstrap.Tooltip(element);
    });
}

function initFlashMessages() {
    document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
        window.setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 5500);
    });
}

function initCharacterCounters() {
    document.querySelectorAll('[data-count-for]').forEach((counter) => {
        const field = document.getElementById(counter.dataset.countFor);
        if (!field) return;

        const update = () => {
            counter.textContent = `${field.value.length.toLocaleString('es')} / ${field.maxLength.toLocaleString('es')}`;
        };

        field.addEventListener('input', update);
        update();
    });
}

function initLikeButtons() {
    document.querySelectorAll('[data-like-thread]').forEach((button) => {
        button.addEventListener('click', async () => {
            button.disabled = true;

            try {
                const response = await fetch(button.dataset.likeThread, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (!response.ok) throw new Error('No se pudo registrar la reacción.');

                const data = await response.json();
                button.classList.toggle('liked', data.liked);
                const icon = button.querySelector('i');
                if (icon) {
                    icon.className = data.liked ? 'bi bi-heart-fill' : 'bi bi-heart';
                }
                const count = button.querySelector('[data-like-count]');
                if (count) count.textContent = data.count;
            } catch (error) {
                console.error(error);
            } finally {
                button.disabled = false;
            }
        });
    });
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
                const original = button.innerHTML;
                button.innerHTML = '<i class="bi bi-check2"></i> Copiado';
                window.setTimeout(() => {
                    button.innerHTML = original;
                }, 1800);
            } catch (error) {
                console.error(error);
            }
        });
    });
}

function initReportModal() {
    const modalElement = document.getElementById('reportModal');
    if (!modalElement) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    const typeInput = modalElement.querySelector('[name="reportable_type"]');
    const idInput = modalElement.querySelector('[name="reportable_id"]');
    const context = modalElement.querySelector('[data-report-context]');

    document.querySelectorAll('[data-report-type]').forEach((button) => {
        button.addEventListener('click', () => {
            if (typeInput) typeInput.value = button.dataset.reportType;
            if (idInput) idInput.value = button.dataset.reportId;
            if (context) context.textContent = button.dataset.reportLabel || 'este contenido';
            modal.show();
        });
    });
}

function initAutoResize() {
    document.querySelectorAll('textarea[data-auto-resize]').forEach((textarea) => {
        const resize = () => {
            textarea.style.height = 'auto';
            textarea.style.height = `${Math.min(textarea.scrollHeight, 140)}px`;
        };

        textarea.addEventListener('input', resize);
        resize();
    });
}

function initChat() {
    const shell = document.querySelector('[data-chat-shell]');
    if (!shell) return;

    const form = shell.querySelector('[data-chat-form]');
    const messagesContainer = shell.querySelector('[data-chat-messages]');
    if (!form || !messagesContainer) return;

    const textarea = form.querySelector('textarea[name="body"]');
    const submitButton = form.querySelector('button[type="submit"]');
    const errorBox = shell.querySelector('[data-chat-error]');
    let lastId = Number(shell.dataset.lastId || 0);
    let polling = false;

    const scrollToBottom = () => {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    };

    const append = (html) => {
        if (!html) return;
        messagesContainer.insertAdjacentHTML('beforeend', html);
        scrollToBottom();
    };

    const showError = (message) => {
        if (!errorBox) return;
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
        window.setTimeout(() => errorBox.classList.add('d-none'), 4500);
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const body = textarea.value.trim();
        if (!body) return;

        submitButton.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(form),
            });

            if (!response.ok) {
                const data = await response.json().catch(() => null);
                throw new Error(data?.message || 'No se pudo enviar el mensaje.');
            }

            const data = await response.json();
            append(data.html);
            lastId = data.id;
            shell.dataset.lastId = String(lastId);
            textarea.value = '';
            textarea.style.height = 'auto';
            textarea.focus();
        } catch (error) {
            showError(error.message);
        } finally {
            submitButton.disabled = false;
        }
    });

    textarea?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    const poll = async () => {
        if (document.hidden || polling) return;
        polling = true;

        try {
            const url = new URL(shell.dataset.feedUrl, window.location.origin);
            url.searchParams.set('after', lastId);

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (response.ok) {
                const data = await response.json();
                append(data.html);
                if (data.last_id > lastId) {
                    lastId = data.last_id;
                    shell.dataset.lastId = String(lastId);
                }
            }
        } catch (error) {
            console.error(error);
        } finally {
            polling = false;
        }
    };

    scrollToBottom();
    window.setInterval(poll, 6000);
}

function initIncomingCalls() {
    const widget = document.querySelector('[data-incoming-call]');
    if (!widget || widget.dataset.disabled === 'true') return;

    const modalElement = document.getElementById('incomingCallModal');
    if (!modalElement) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement, { backdrop: 'static' });
    const nameElement = modalElement.querySelector('[data-incoming-name]');
    const usernameElement = modalElement.querySelector('[data-incoming-username]');
    const avatarElement = modalElement.querySelector('[data-incoming-avatar]');
    const acceptElement = modalElement.querySelector('[data-incoming-accept]');
    const declineForm = modalElement.querySelector('[data-incoming-decline]');
    const avatarPreview = widget.querySelector('[data-incoming-preview]');
    let activeCallId = null;
    let presenting = false;

    const check = async () => {
        if (document.hidden || presenting) return;

        try {
            const response = await fetch(widget.dataset.incomingCall, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) return;

            const data = await response.json();
            const call = data.call;

            if (!call) return;
            if (sessionStorage.getItem('pv-dismissed-call') === String(call.id)) return;

            activeCallId = call.id;
            presenting = true;

            if (nameElement) nameElement.textContent = call.caller;
            if (usernameElement) usernameElement.textContent = `@${call.username}`;
            if (avatarElement) {
                avatarElement.textContent = call.initials;
                avatarElement.style.setProperty('--pv-avatar-color', call.avatar_color);
            }
            if (avatarPreview) {
                avatarPreview.textContent = call.initials;
                avatarPreview.style.setProperty('--pv-avatar-color', call.avatar_color);
            }
            if (acceptElement) acceptElement.href = call.call_url;
            if (declineForm) declineForm.action = call.decline_url;

            modal.show();
        } catch (error) {
            console.error(error);
        }
    };

    modalElement.addEventListener('hidden.bs.modal', () => {
        if (activeCallId) {
            sessionStorage.setItem('pv-dismissed-call', String(activeCallId));
        }
        presenting = false;
        activeCallId = null;
    });

    window.setInterval(check, 12000);
    window.setTimeout(check, 1500);
}

function initCallPage() {
    const page = document.querySelector('[data-call-status-url]');
    if (!page) return;

    const statusUrl = page.dataset.callStatusUrl;
    const redirectUrl = page.dataset.callsIndexUrl;

    const check = async () => {
        if (document.hidden) return;

        try {
            const response = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;

            const data = await response.json();
            if (['ended', 'declined'].includes(data.status)) {
                window.location.href = redirectUrl;
            }
        } catch (error) {
            console.error(error);
        }
    };

    window.setInterval(check, 6000);
}

function initJitsi() {
    const container = document.querySelector('[data-jitsi-room]');
    if (!container) return;

    const placeholder = document.querySelector('[data-jitsi-placeholder]');
    const room = container.dataset.jitsiRoom;
    const displayName = container.dataset.jitsiName || 'Jugador';
    const subject = container.dataset.jitsiSubject || 'PlayVerse';
    const script = document.createElement('script');

    script.src = 'https://meet.jit.si/external_api.js';
    script.async = true;
    script.onload = () => {
        if (!window.JitsiMeetExternalAPI) return;

        const api = new window.JitsiMeetExternalAPI('meet.jit.si', {
            roomName: room,
            parentNode: container,
            width: '100%',
            height: '100%',
            userInfo: { displayName },
            configOverwrite: {
                prejoinPageEnabled: false,
                startWithAudioMuted: false,
                startWithVideoMuted: false,
                disableDeepLinkRegistration: 'disable',
                subject,
                toolbarButtons: [
                    'microphone',
                    'camera',
                    'closedcaptions',
                    'desktop',
                    'fullscreen',
                    'fodeviceselection',
                    'hangup',
                    'chat',
                    'raisehand',
                    'tileview',
                    'select-background',
                    'settings',
                    'shortcuts',
                ],
            },
            interfaceConfigOverwrite: {
                DEFAULT_BACKGROUND: '#080b11',
                DISABLE_JOIN_LEAVE_NOTIFICATIONS: false,
                SHOW_JITSI_WATERMARK: false,
            },
        });

        placeholder?.classList.add('d-none');

        api.addEventListener('readyToClose', () => {
            const endForm = document.querySelector('[data-call-end-form]');
            if (endForm) endForm.requestSubmit();
        });
    };

    script.onerror = () => {
        if (placeholder) {
            placeholder.innerHTML =
                '<p class="text-muted small mb-0">No pudimos cargar la sala de video. Revisa tu conexión o abre la sala en una nueva pestaña.</p>';
        }
    };

    document.body.appendChild(script);
}

function initCompatibilityCheck() {
    document.querySelectorAll('[data-compat-check]').forEach((check) => {
        const items = [...check.querySelectorAll('[data-compat-item]')];
        const result = check.querySelector('[data-compat-result]');
        if (!items.length || !result) return;

        const update = () => {
            const done = items.filter((item) => item.checked).length;
            const total = items.length;
            const ready = done === total;

            result.hidden = false;
            result.classList.toggle('is-ready', ready);
            result.replaceChildren();

            const icon = document.createElement('i');
            icon.className = `bi ${ready ? 'bi-check2-circle' : 'bi-info-circle'} me-1`;
            result.appendChild(icon);
            result.appendChild(document.createTextNode(
                ready
                    ? 'Todo listo: según tu checklist, tu equipo cumple los requisitos mínimos.'
                    : `Llevas ${done} de ${total} comprobaciones. Revisa las especificaciones para confirmar que tu equipo es compatible.`,
            ));
        };

        items.forEach((item) => item.addEventListener('change', update));
    });
}

function initKeyboardShortcuts() {
    document.addEventListener('keydown', (event) => {
        const activeTag = document.activeElement?.tagName;
        if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(activeTag)) {
            const search = document.querySelector('[data-global-search]');
            if (search) {
                event.preventDefault();
                search.focus();
            }
        }
    });
}
