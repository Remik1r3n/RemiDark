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
})();
