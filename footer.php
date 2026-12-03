<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$socialLinks = [
    ['微博', 'weibo', $this->options->socialweibo],
    ['知乎', 'zhihu', $this->options->socialzhihu],
    ['RSS', 'rss', $this->options->feedUrl],
    ['GitHub', 'github', $this->options->socialgithub],
    ['X (Twitter)', 'twitter', $this->options->socialtwitter],
];
?>

<footer id="footer" class="footer bg-white">
    <div class="footer-social">
        <div class="footer-container clearfix">
            <div class="social-list">
                <?php foreach ($socialLinks as [$label, $class, $url]): ?>
                    <?php if (($url = remiWebUrl($url, true)) !== ''): ?>
                    <a class="social <?php echo $class; ?>" href="<?php echo remiEscape($url); ?>"><?php echo $label; ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="footer-meta">
        <div class="footer-container clearfix">
            <?php if (remiWebUrl($this->options->searchPage, true) === ''): ?>
            <form id="footer-search" class="search-page" method="get" action="<?php echo remiEscape($this->options->siteUrl); ?>" role="search" tabindex="-1">
                <span class="search-box clearfix">
                    <input type="search" name="s" class="input" aria-label="Search..." placeholder="Search..." maxlength="30" autocomplete="off" required>
                    <button type="submit" class="spsubmit" aria-label="Search..."><i class="icon-search" aria-hidden="true"></i></button>
                </span>
            </form>
            <?php endif; ?>
            <div class="meta-item meta-copyright">
                <div class="meta-copyright-info">
                    <a href="<?php echo remiEscape($this->options->siteUrl); ?>" class="info-logo"><?php echo remiEscape($this->options->title); ?></a>
                    <div class="info-text">
                        <p>Powered by Typecho</p>
                        <p>Theme RemiDark by <a href="https://remiki.ren/">Remi</a></p>
                        <p>Based on <a href="https://github.com/chakhsu/pinghsu">Pinghsu</a> by <a href="https://www.linpx.com/">Chakhsu</a></p>
                        <?php if ($this->options->MoeICPRecordNumber): ?>
                        <p><a href="https://icp.gov.moe/?keyword=<?php echo rawurlencode((string) $this->options->MoeICPRecordNumber); ?>">萌ICP备<?php echo remiEscape($this->options->MoeICPRecordNumber); ?>号</a></p>
                        <?php endif; ?>
                        <?php if ($this->options->ICPRecordNumber): ?>
                        <p><a href="https://beian.miit.gov.cn/"><?php echo remiEscape($this->options->ICPRecordNumber); ?></a></p>
                        <?php endif; ?>
                        <p>&copy; 2023-<?php echo date('Y'); ?> <a href="<?php echo remiEscape($this->options->siteUrl); ?>"><?php echo remiEscape($this->options->title); ?></a></p>
                        <?php if ($this->options->notByAi === 'able'): ?>
                            <?php $badgePath = trim((string) $this->options->notByAiBadge); ?>
                            <?php if (preg_match('~\A(?:[a-z0-9_-][a-z0-9_.-]*/)*[a-z0-9_-][a-z0-9_.@-]*\.(?:svg|png)\z~i', $badgePath)): ?>
                            <a class="not-by-ai-badge" href="https://notbyai.fyi/"><img src="<?php echo remiEscape(rtrim($this->options->siteUrl, '/') . '/' . $badgePath); ?>" alt="Not By AI" height="42" loading="lazy"></a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="meta-item meta-posts">
                <h2 class="meta-title">📰 Recent Posts..</h2>
                <ul><?php getRecentPosts($this, 8); ?></ul>
            </div>
            <div class="meta-item meta-tags">
                <h2 class="meta-title">🏷 Hot Tags..</h2>
                <ul><?php getHotTags($this, 20); ?></ul>
            </div>
        </div>
    </div>
</footer>
<?php $this->footer(); ?>
<?php if ($this->options->GoogleAnalytics) $this->options->GoogleAnalytics(); ?>
</body>
</html>