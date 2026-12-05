(() => {
    'use strict';

    const tokenLifetime = 5 * 60 * 1000;
    let apiRequest;

    function loadApi() {
        if (apiRequest) return apiRequest;
        if (window.turnstile && typeof window.turnstile.render === 'function') {
            return Promise.resolve(window.turnstile);
        }

        apiRequest = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            let settled = false;
            const finish = (api) => {
                if (settled) return;
                settled = true;
                clearTimeout(timeout);
                delete window.remiTurnstileApiReady;
                if (api) {
                    resolve(api);
                } else {
                    script.remove();
                    reject(new Error('Unable to load Turnstile'));
                }
            };
            const timeout = setTimeout(() => finish(null), 10000);

            window.remiTurnstileApiReady = () => finish(window.turnstile);
            script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?onload=remiTurnstileApiReady&render=explicit';
            script.async = true;
            script.addEventListener('error', () => finish(null), { once: true });
            document.head.appendChild(script);
        }).catch((error) => {
            apiRequest = undefined;
            throw error;
        });

        return apiRequest;
    }

    function init(widget) {
        const form = widget.closest('form');
        if (!form) return;

        const container = widget.closest('.remi-turnstile');
        const slot = widget.closest('.remi-turnstile-slot');
        const feedback = slot.querySelector('.remi-turnstile-feedback');
        const response = container.querySelector('input[name="cf-turnstile-response"]');
        const status = container.querySelector('.remi-turnstile-status');
        const retry = container.querySelector('.remi-turnstile-retry');
        const submitButtons = Array.from(form.elements).filter((control) => control.type === 'submit');
        const disabledByWidget = new Set();
        let expiresAt = 0;
        let expiryTimer;
        let submitting = false;
        let attempt = 0;
        let api;
        let widgetId;

        function update(message, state = '', canRetry = false) {
            status.textContent = message;
            status.dataset.kind = state;
            slot.dataset.state = state;
            retry.hidden = !canRetry;
            feedback.hidden = !message && !canRetry;

            if (hasToken() && !submitting) {
                disabledByWidget.forEach((button) => { button.disabled = false; });
                disabledByWidget.clear();
                return;
            }
            submitButtons.forEach((button) => {
                if (!button.disabled) {
                    button.disabled = true;
                    disabledByWidget.add(button);
                }
            });
        }

        function hasToken() {
            return response.value !== '' && Date.now() < expiresAt;
        }

        function clearToken() {
            clearTimeout(expiryTimer);
            response.value = '';
            expiresAt = 0;
        }

        function verify(token) {
            clearToken();
            response.value = token;
            expiresAt = Date.now() + tokenLifetime;
            expiryTimer = setTimeout(() => {
                if (!submitting) render();
            }, tokenLifetime);
            update('', 'verified');
        }

        function removeWidget() {
            if (widgetId == null) return;

            const previousId = widgetId;
            widgetId = undefined;
            try {
                api.remove(previousId);
            } catch {
                widget.replaceChildren();
            }
        }

        async function render() {
            const currentAttempt = ++attempt;
            const handle = (callback) => (...args) => {
                if (currentAttempt === attempt && widget.isConnected && !submitting) {
                    return callback(...args);
                }
            };
            const invalidate = (message, state, canRetry) => {
                clearToken();
                update(message, state, canRetry);
            };
            widget.hidden = true;
            slot.dataset.size = slot.clientWidth < 300 ? 'compact' : 'normal';
            invalidate('正在加载验证码…', 'loading');

            try {
                api = await loadApi();
                if (currentAttempt !== attempt || !widget.isConnected) return;

                removeWidget();
                const size = slot.clientWidth < 300 ? 'compact' : 'normal';
                slot.dataset.size = size;
                widget.hidden = false;
                widgetId = api.render(widget, {
                    sitekey: widget.dataset.sitekey,
                    action: widget.dataset.action,
                    theme: widget.dataset.theme,
                    size,
                    'response-field': false,
                    'refresh-expired': 'auto',
                    'refresh-timeout': 'auto',
                    callback: handle(verify),
                    'before-interactive-callback': handle(() => {
                        if (status.dataset.kind === 'loading') update('');
                    }),
                    'expired-callback': handle(() => invalidate('验证已过期，正在重新验证…', 'expired', true)),
                    'timeout-callback': handle(() => invalidate('验证超时，正在重新验证…', 'expired', true)),
                    'unsupported-callback': handle(() => invalidate('此浏览器无法完成验证，请换用其他浏览器。', 'error')),
                    'error-callback': handle(() => {
                        invalidate('验证遇到问题，可点击重新验证。', 'error', true);
                        return true;
                    }),
                });
                if (typeof widgetId !== 'string') throw new Error('Unable to render Turnstile');
            } catch {
                if (currentAttempt === attempt) {
                    widget.hidden = true;
                    update('验证码加载失败，请重试。', 'error', true);
                }
            }
        }

        function recoverAfterMove() {
            if (submitting) return;
            if (!hasToken()) {
                render();
                return;
            }

            // 普通 DOM 移动会重载 iframe，表单仍可提交已签发的令牌。
            ++attempt;
            removeWidget();
            widget.hidden = true;
            slot.dataset.size = slot.clientWidth < 300 ? 'compact' : 'normal';
            update('验证已通过。', 'verified');
        }

        form.addEventListener('submit', (event) => {
            if (submitting || !hasToken()) {
                event.preventDefault();
                if (!submitting) {
                    if (expiresAt) render();
                    else if (!status.textContent) update('请先完成人机验证。');
                }
                return;
            }

            submitting = true;
            const submissionAttempt = attempt;
            setTimeout(() => {
                if (!submitting || submissionAttempt !== attempt) return;
                if (event.defaultPrevented) {
                    submitting = false;
                    if (!hasToken()) render();
                    return;
                }
                // 表单已读取令牌，阻止同一页面重复提交。
                clearToken();
                update('正在提交评论…', 'submitting');
            }, 0);
        });

        retry.addEventListener('click', render);

        const moveObserver = new MutationObserver((records) => {
            const moved = records.some(({ addedNodes }) =>
                Array.from(addedNodes).some((node) => node.contains(widget)));
            if (moved && widget.isConnected) recoverAfterMove();
        });
        moveObserver.observe(document.body, { childList: true, subtree: true });

        // RemiDark 会同步通知移动方式，其他主题继续由观察器处理。
        document.addEventListener('remi:comment-form-moved', (event) => {
            if (!event.target.contains(widget)) return;
            moveObserver.takeRecords();
            if (!event.detail.preserved) recoverAfterMove();
        });

        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                submitting = false;
                render();
            }
        });

        render();
    }

    document.querySelectorAll('[data-remi-turnstile]').forEach(init);
})();
