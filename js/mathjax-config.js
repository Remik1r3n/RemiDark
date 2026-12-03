// MathJax 3 configuration. Loaded (defer) before tex-chtml.js by header.php.
window.MathJax = {
    tex: {
        inlineMath: [['$', '$'], ['\\(', '\\)']],
        displayMath: [['$$', '$$'], ['\\[', '\\]']],
        // Allows \$ to be written literally, so prices such as "$5 ... $10" are not parsed as math.
        processEscapes: true,
    },
    options: {
        ignoreHtmlClass: 'tex2jax_ignore|comment-container',
        skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code', 'a'],
    },
};
