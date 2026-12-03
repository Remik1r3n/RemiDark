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
        <form class="search-form" method="get" action="<?php echo remiEscape($this->options->siteUrl); ?>" role="search">
            <span class="search-box clearfix">
                <input type="search" id="page-search-input" class="input" name="s" required placeholder="输入关键词搜索…" maxlength="30" autocomplete="off" autofocus>
                <button type="submit" class="spsubmit" aria-label="搜索"><i class="icon-search" aria-hidden="true"></i></button>
            </span>
        </form>
        <?php $this->widget('Widget_Metas_Tag_Cloud@remiSearch', 'sort=count&ignoreZeroCount=1&desc=1&limit=50')->to($tags); ?>
        <?php if($tags->have()): ?>
        <div class="search-tags">
            <h3 class="search-tags-title">热门标签</h3>
            <?php while ($tags->next()): ?>
            <a href="<?php echo remiEscape($tags->permalink); ?>" class="search-tag"><?php echo remiEscape($tags->name); ?><span class="search-tag-count"><?php echo (int) $tags->count; ?></span></a>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <p class="search-empty">此处空无一物！<br>Nothing here!</p>
        <?php endif; ?>
        <?php else: ?>
        <div class="post-content"><?php parseContent($this); ?></div>
        <?php endif; ?>
    </div>
</main>

<?php $this->need('footer.php'); ?>
