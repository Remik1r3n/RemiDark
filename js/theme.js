(() => {
    'use strict';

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
        let index = 0;
        for (const heading of content.querySelectorAll('h2, h3, h4, h5, h6')) {
            const title = heading.textContent.trim();
            if (!title) continue;
            if (!heading.id) {
                do { index += 1; } while (usedIds.has(`section-${index}`));
                heading.id = `section-${index}`;
                usedIds.add(heading.id);
            }
            const item = document.createElement('li');
            item.className = `toc-level-${heading.tagName.slice(1)}`;
            const link = document.createElement('a');
            link.href = `#${encodeURIComponent(heading.id)}`;
            link.textContent = title;
            item.append(link);
            list.append(item);
        }
        toc.hidden = !list.children.length;
        if (/^#section-\d+$/.test(location.hash)) {
            document.getElementById(location.hash.slice(1))?.scrollIntoView();
        }
    }

    // Always present: the Turnstile script uses this name as its onload callback.
    window.remiTurnstileReady = () => {};

    const captcha = document.querySelector('[data-remi-turnstile]');
    const comments = document.getElementById('comments');
    if (captcha && comments && captcha.dataset.sitekey) {
        let widgetId;
        const render = () => {
            if (!window.turnstile) return;
            try {
                if (widgetId !== undefined) window.turnstile.remove(widgetId);
                widgetId = window.turnstile.render(captcha, {
                    sitekey: captcha.dataset.sitekey,
                    action: 'comment',
                    theme: 'dark',
                });
            } catch (error) {
                widgetId = undefined;
            }
        };
        // Turnstile may already be loaded, or may arrive later via the onload callback.
        window.remiTurnstileReady = () => { if (widgetId === undefined) render(); };
        if (window.turnstile) window.remiTurnstileReady();
        // Typecho moves the form for replies; moving it invalidates the challenge iframe.
        new MutationObserver((records) => {
            if (records.some((record) => Array.from(record.addedNodes).some((node) => node.contains(captcha)))) render();
        }).observe(comments, { childList: true, subtree: true });
    }
})();
