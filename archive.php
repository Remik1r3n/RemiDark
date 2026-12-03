<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$heading = $this->getArchiveTitle();
$titles = ['category' => _t('Category: %s'), 'search' => _t('Search: %s'), 'tag' => _t('Tag: %s'), 'author' => _t('Author: %s'), 'date' => _t('Date: %s')];
?>
<main id="main-content" tabindex="-1" class="main-content common-page clearfix">
    <div class="common-item">
        <h1 class="common-title"><?php echo sprintf(remiEscape($titles[$this->getArchiveType()] ?? '%s'), remiEscape($heading)); ?></h1>
        <?php if ($this->have()): ?>
        <div class="post-lists"><div class="post-lists-body">
            <?php while ($this->next()): $color = remiPostColor($this, ''); ?>
            <article class="post-list-item">
                <div class="post-list-item-container <?php echo $color; ?>">
                    <div class="item-label <?php echo $color; ?>">
                        <h2 class="item-title"><a href="<?php echo remiEscape($this->permalink); ?>"><?php echo remiEscape($this->title); ?></a></h2>
                        <div class="item-meta clearfix">
                            <div class="item-meta-ico bg-ico-<?php echo remiPostIcon($this); ?>" aria-hidden="true"></div>
                            <time class="item-meta-date" datetime="<?php $this->date('c'); ?>"><?php $this->date('Y/m/d'); ?></time>
                        </div>
                    </div>
                </div>
            </article>
            <?php endwhile; ?>
        </div></div>
        <?php else: ?>
        <div class="post-list-item"><?php _e('无结果。请尝试更换关键词。<br>No results. Try using different keywords.'); ?></div>
        <?php endif; ?>
    </div>
    <nav class="lists-navigator clearfix"><?php $this->pageNav('⬅','➡'); ?></nav>
</main>
<?php $this->need('footer.php'); ?>