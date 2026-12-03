<?php
/**
 * Template Page of Categorys Archives
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>
<main id="main-content" tabindex="-1" class="main-content page-page">
    <div class="post-content" id="post-content">
        <?php if (!$this->hidden): ?>
        <?php $this->widget('Widget_Metas_Category_List@remiDirectory')->to($categories); ?>
        <?php if ($categories->have()): ?>
        <ul>
            <?php while ($categories->next()): ?>
            <li><a href="<?php echo remiEscape($categories->permalink); ?>"><?php echo remiEscape($categories->name); ?></a><span> ：<?php echo (int) $categories->count; ?></span></li>
            <?php endwhile; ?>
        </ul>
        <?php endif; ?>
        <?php else: ?>
        <?php parseContent($this); ?>
        <?php endif; ?>
    </div>
</main>
<?php $this->need('footer.php'); ?>