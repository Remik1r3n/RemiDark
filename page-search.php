<?php
/**
 * Template Page of Search
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<main id="main-content" tabindex="-1" class="main-content page-page">
    <div class="search-page">
        <?php if (!$this->hidden): ?>
        <p class="site-search-label">搜索本站 <span>Search</span></p>
        <form class="site-search-form" method="get" action="<?php echo remiEscape($this->options->siteUrl); ?>" role="search">
            <label class="sr-only" for="page-search-input">搜索关键词</label>
            <input type="search" id="page-search-input" name="s" placeholder="输入关键词…" maxlength="50" autocomplete="off" required autofocus>
            <button type="submit" aria-label="搜索"><span aria-hidden="true">→</span></button>
        </form>
        <?php $this->widget('Widget_Metas_Tag_Cloud@remiSearch', 'sort=count&ignoreZeroCount=1&desc=1&limit=50')->to($tags); ?>
        <?php if ($tags->have()): ?>
        <section class="search-tags" aria-labelledby="search-tags-title">
            <h2 class="search-tags-title" id="search-tags-title">热门标签</h2>
            <div class="search-tag-list">
                <?php while ($tags->next()): ?>
                <a href="<?php echo remiEscape($tags->permalink); ?>" class="search-tag"><?php echo remiEscape($tags->name); ?><span class="search-tag-count"><?php echo (int) $tags->count; ?></span></a>
                <?php endwhile; ?>
            </div>
        </section>
        <?php else: ?>
        <p class="search-empty">还没有标签<br>Nothing here yet</p>
        <?php endif; ?>
        <?php else: ?>
        <div class="post-content"><?php parseContent($this); ?></div>
        <?php endif; ?>
    </div>
</main>

<?php $this->need('footer.php'); ?>
