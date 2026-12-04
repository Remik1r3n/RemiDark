<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$hasHero = !$this->hidden && $this->options->postshowthumb === 'able';
$contact = remiWebUrl($this->options->contactPage, true);
$share = ['url' => html_entity_decode($this->permalink, ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'text' => html_entity_decode($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8')];
?>
<main id="main-content" tabindex="-1">
    <article itemscope itemtype="https://schema.org/Article">
        <header class="<?php echo $hasHero ? 'post-header-thumb ' . remiPostColor($this) : 'main-content page-page post-page-heading'; ?>">
            <?php if ($hasHero): ?>
            <img class="post-header-thumb-op" src="<?php echo remiEscape(remiPostThumb($this)); ?>" alt="" fetchpriority="high">
            <?php endif; ?>
            <div class="<?php echo $hasHero ? 'post-header-thumb-cover' : 'post-header'; ?>">
                <div<?php if ($hasHero): ?> class="post-header-thumb-container"<?php endif; ?>>
                    <h1 class="<?php echo $hasHero ? 'post-header-thumb-title' : 'post-title'; ?>" itemprop="headline"><?php echo remiEscape($this->title); ?></h1>
                    <div class="<?php echo $hasHero ? 'post-header-thumb-meta' : 'post-data'; ?>">
                        <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"> <?php $this->date('Y/m/d'); ?></time><?php if (!$this->hidden): ?>, Categories: <?php $this->category(','); ?>, <a href="#comments"><?php $this->commentsNum(_t(' 0 comment'), _t(' 1 comment'), _t(' %d comments')); ?></a><?php endif; ?>
                    </div>
                    <?php if (!$this->hidden): ?><div class="post-tags"><?php $this->tags(' ', true, ''); ?></div><?php endif; ?>
                </div>
            </div>
        </header>
        <div class="article-layout">
            <div class="main-content post-page article-inner">
                <div id="post-content" class="post-content" itemprop="articleBody"><?php parseContent($this); ?></div>
                <?php if (!$this->hidden): ?>
                <p class="post-info">本站文章除注明转载/出处外，<br>均为本站原创或翻译，<br>并在 <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="external nofollow noopener">知识共享署名 4.0</a> 国际许可协议下提供。<br>若有相关的疑问或质疑，请留下评论<?php if ($contact !== ''): ?>，或<a href="<?php echo remiEscape($contact); ?>">联系我</a><?php endif; ?>。</p>
                <nav class="article-actions">
                    <div class="article-share">
                        <span>🔁 Share</span>
                        <a class="share-x" href="https://twitter.com/intent/tweet?<?php echo remiEscape(http_build_query($share, '', '&', PHP_QUERY_RFC3986)); ?>" target="_blank" rel="nofollow noopener" title="<?php echo remiEscape($this->title); ?>">Twitter (X)</a>
                        <a class="share-weibo" href="https://service.weibo.com/share/share.php?<?php echo remiEscape(http_build_query(['url' => $share['url'], 'title' => $share['text']], '', '&', PHP_QUERY_RFC3986)); ?>" target="_blank" rel="nofollow noopener" title="<?php echo remiEscape($this->title); ?>">Weibo</a>
                        <a class="share-qrcode" href="https://api.qrserver.com/v1/create-qr-code/?size=300x300&amp;data=<?php echo rawurlencode($share['url']); ?>" target="_blank" rel="nofollow noopener">QR Code</a>
                    </div>
                    <div class="article-jump">
                        <?php theNext($this); thePrev($this); ?>
                    </div>
                </nav>
                <?php endif; ?>
            </div>
            <?php if (!$this->hidden && $this->options->tableOfContents === 'able'): ?>
            <nav class="article-toc" aria-label="文章目录" hidden><ol></ol></nav>
            <?php endif; ?>
        </div>
    </article>
    <?php if (!$this->hidden): ?>
    <?php if ($this->options->relatedPosts === 'able'): ?>
        <?php $this->related(6)->to($relatedPosts); ?>
        <?php if ($relatedPosts->have()): ?>
        <div class="main-content related-articles">
            <ul>
                <?php while ($relatedPosts->next()): ?>
                <li><a href="<?php echo remiEscape($relatedPosts->permalink); ?>"><?php echo remiEscape($relatedPosts->title); ?></a></li>
                <?php endwhile; ?>
            </ul>
        </div>
        <?php endif; ?>
    <?php endif; ?>
    <?php $this->need('comments.php'); ?>
    <?php endif; ?>
</main>
<?php $this->need('footer.php'); ?>