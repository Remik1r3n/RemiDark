<?php
/**
 * Template Page of Timeline Archives
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>
<main id="main-content" tabindex="-1" class="main-content page-page">
    <div class="post-content" id="post-content">
        <?php if (!$this->hidden): ?>
        <?php $this->widget('Widget_Contents_Post_Recent@remiTimeline', 'pageSize=50')->to($recent); ?>
        <?php if ($recent->have()): ?>
        <?php $year = null; while ($recent->next()): ?>
            <?php $currentYear = $recent->date->format('Y'); if ($currentYear !== $year): ?>
                <?php if ($year !== null): ?></ul></section><?php endif; ?>
                <?php $year = $currentYear; ?>
                <section><h2><?php echo remiEscape($year); ?></h2><ul>
            <?php endif; ?>
            <li><a href="<?php echo remiEscape($recent->permalink); ?>"><?php echo remiEscape($recent->title); ?></a> <time datetime="<?php $recent->date('c'); ?>"><?php $recent->date('Y/m/d'); ?></time></li>
        <?php endwhile; ?>
        </ul></section>
        <?php endif; ?>
        <?php else: ?>
        <?php parseContent($this); ?>
        <?php endif; ?>
    </div>
</main>
<?php $this->need('footer.php'); ?>