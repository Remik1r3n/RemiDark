(() => {
    'use strict';

    // 全站搜索面板（未配置独立搜索页时）：click 切换，桌面/移动端统一
    const searchRoot = document.querySelector('[data-remi-search]');
    if (searchRoot) {
        const toggle = searchRoot.querySelector('.site-search-toggle');
        const panel = searchRoot.querySelector('.site-search-panel');
        const input = panel.querySelector('input[type="search"]');
        const isOpen = () => searchRoot.classList.contains('is-open');
        const setOpen = (open, restoreFocus) => {
            if (isOpen() === open) return;
            searchRoot.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? '关闭搜索' : '打开搜索');
            if (open) {
                // 面板刚从 visibility:hidden 切换，同一帧内元素尚不可聚焦；
                // 等下一帧样式生效后再聚焦，避免焦点滞留在 toggle 按钮上。
                requestAnimationFrame(() => {
                    if (isOpen()) input.focus({ preventScroll: true });
                });
            } else if (restoreFocus) {
                toggle.focus();
            }
        };
        toggle.addEventListener('click', () => setOpen(!isOpen(), true));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen()) setOpen(false, true);
        });
        document.addEventListener('pointerdown', (event) => {
            if (isOpen() && !searchRoot.contains(event.target)) setOpen(false, false);
        });
        // 键盘 Tab 移出搜索组件时收起，避免焦点留在不可见面板
        document.addEventListener('focusin', (event) => {
            if (isOpen() && !searchRoot.contains(event.target)) setOpen(false, false);
        });
    }

    if (window.hljs) {
        document.querySelectorAll('.post-content pre code').forEach((block) => {
            if (!block.dataset.highlighted) window.hljs.highlightElement(block);
        });
    }

    const toc = document.querySelector('.article-toc');
    const content = document.querySelector('#post-content');
    if (toc && content) {
        const list = toc.querySelector('ol');
        const usedIds = new Set(Array.from(document.querySelectorAll('[id]'), (element) => element.id));
        const entries = [];
        let index = 0;
        let minLevel = 6;
        for (const heading of content.querySelectorAll('h2, h3, h4, h5, h6')) {
            const title = heading.textContent.trim();
            if (!title) continue;
            if (!heading.id) {
                do { index += 1; } while (usedIds.has(`section-${index}`));
                heading.id = `section-${index}`;
                usedIds.add(heading.id);
            }
            const level = Number(heading.tagName.slice(1));
            if (level < minLevel) minLevel = level;
            entries.push({ heading, title, level });
        }
        if (entries.length) {
            for (const entry of entries) {
                const item = document.createElement('li');
                item.className = `toc-depth-${Math.min(entry.level - minLevel, 3)}`;
                const link = document.createElement('a');
                link.href = `#${encodeURIComponent(entry.heading.id)}`;
                link.textContent = entry.title;
                item.append(link);
                list.append(item);
                entry.link = link;
            }
            toc.hidden = false;
            if (/^#section-\d+$/.test(location.hash)) {
                document.getElementById(location.hash.slice(1))?.scrollIntoView();
            }

            let activeLink = null;
            let rafId = 0;
            const updateActive = () => {
                rafId = 0;
                if (!toc.getClientRects().length) return;
                let current = entries[0];
                for (const entry of entries) {
                    if (entry.heading.getBoundingClientRect().top <= 100) {
                        current = entry;
                    } else {
                        break;
                    }
                }
                if (current.link === activeLink) return;
                if (activeLink) activeLink.removeAttribute('aria-current');
                activeLink = current.link;
                activeLink.setAttribute('aria-current', 'location');
                if (toc.scrollHeight > toc.clientHeight) {
                    const tocRect = toc.getBoundingClientRect();
                    const linkRect = activeLink.getBoundingClientRect();
                    if (linkRect.top < tocRect.top) {
                        toc.scrollTop += linkRect.top - tocRect.top;
                    } else if (linkRect.bottom > tocRect.bottom) {
                        toc.scrollTop += linkRect.bottom - tocRect.bottom;
                    }
                }
            };
            const scheduleUpdate = () => {
                if (!rafId) rafId = requestAnimationFrame(updateActive);
            };
            updateActive();
            window.addEventListener('scroll', scheduleUpdate, { passive: true });
            window.addEventListener('resize', scheduleUpdate, { passive: true });
            window.addEventListener('hashchange', scheduleUpdate);
        }
    }

    // Turnstile 验证码：显式渲染，状态联动提交按钮
    const captcha = document.querySelector('[data-remi-turnstile]');
    const comments = document.getElementById('comments');
    const submitBtn = document.getElementById('misubmit');
    const statusEl = document.querySelector('.comment-turnstile-status');
    const setStatus = (text, kind) => {
        if (!statusEl) return;
        statusEl.textContent = text;
        statusEl.dataset.kind = kind || '';
    };
    const toggleSubmit = (enabled) => {
        if (submitBtn) submitBtn.disabled = !enabled;
    };

    // api.js 的 onload 回调名；未启用 Turnstile 时也会安全空转
    window.remiTurnstileReady = () => {};

    if (captcha && comments && captcha.dataset.sitekey) {
        let widgetId;
        // 立即禁用提交按钮，验证通过后由 callback 启用。
        // 不在 PHP 输出 disabled 是为了 theme.js 加载失败时按钮仍可点，
        // 降级到服务端校验，避免用户卡死无法提交。
        toggleSubmit(false);
        const render = () => {
            if (!window.turnstile) return;
            try {
                if (widgetId !== undefined) window.turnstile.remove(widgetId);
                // "加载中"只描述组件尚未就绪的阶段。重渲染（回复移动表单）
                // 时先归零 UI，避免旧状态与新 widget 错位。
                setStatus('验证码加载中…', '');
                toggleSubmit(false);
                const id = window.turnstile.render(captcha, {
                    sitekey: captcha.dataset.sitekey,
                    action: 'comment',
                    theme: 'dark',
                    callback: () => {
                        setStatus('', '');
                        toggleSubmit(true);
                    },
                    'expired-callback': () => {
                        setStatus('验证已过期，请重新验证', 'expired');
                        toggleSubmit(false);
                    },
                    'error-callback': () => {
                        setStatus('验证码出错，请刷新页面重试', 'error');
                        toggleSubmit(false);
                        return true;
                    },
                });
                widgetId = id;
                // render 成功即代表 widget 已可见，它自己就是状态提示，
                // 不必再挂"加载中"文字。状态文字只留给加载失败/过期/错误。
                if (id !== undefined && id !== null) setStatus('', '');
            } catch (error) {
                widgetId = undefined;
                setStatus('验证码渲染失败，请刷新页面', 'error');
            }
        };
        window.remiTurnstileReady = () => { if (widgetId === undefined) render(); };
        if (window.turnstile) window.remiTurnstileReady();
        // 回复时表单被移进评论内部，widget iframe 失效，需重新渲染
        new MutationObserver((records) => {
            if (records.some((record) => Array.from(record.addedNodes).some((node) => node.contains(captcha)))) render();
        }).observe(comments, { childList: true, subtree: true });
        // 从 bfcache 恢复（如服务端错误页返回）时重置 widget，避免 token 已失效
        window.addEventListener('pageshow', (event) => {
            if (event.persisted && widgetId !== undefined && window.turnstile) {
                // reset 是同步的，widget 立即可见：清掉旧提示、按钮回到未验证态
                setStatus('', '');
                toggleSubmit(false);
                window.turnstile.reset(widgetId);
            }
        });
        // api.js 加载失败 / onload 未触发兜底：只要 widget 没渲染出来就提示
        setTimeout(() => {
            if (widgetId === undefined) {
                setStatus('验证码加载超时，请刷新页面重试', 'error');
            }
        }, 10000);
    }
})();
