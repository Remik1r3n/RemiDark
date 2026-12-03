<?php
/**
 * RemiDark 是一款 AMOLED 深色设计的主题，基于 Pinghsu。
 *
 * @package RemiDark Theme
 * @author Remik1r3n
 * @version 2.0-beta1
 * @link https://remiki.ren
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$three = $this->options->postListSwitch === 'threeList';
?>
<main id="main-content" tabindex="-1" class="main-content index-page clearfix<?php echo $three ? '' : ' onelist-page'; ?>">
    <div class="post-lists"><div class="post-lists-body">
        <?php $first = true; while ($this->next()):
            $color = remiPostColor($this);
            $thumb = remiEscape(remiPostThumb($this));
        ?>
        <?php if ($three): ?>
        <article class="post-list-item">
            <div class="post-list-item-container">
                <img class="item-thumb <?php echo $color; ?>" src="<?php echo $thumb; ?>" alt=""<?php if (!$first): ?> loading="lazy"<?php endif; ?> decoding="async">
                <div class="item-desc"><p><?php $this->excerpt(75, '...'); ?></p></div>
                <div class="item-slant reverse-slant <?php echo $color; ?>"></div><div class="item-slant"></div>
                <div class="item-label">
                    <h2 class="item-title"><a href="<?php echo remiEscape($this->permalink); ?>"><?php echo remiEscape($this->title); ?></a></h2>
                    <div class="item-meta clearfix">
                        <time class="item-meta-date" datetime="<?php $this->date('c'); ?>"><?php $this->date('Y/m/d'); ?></time>
                        <div class="item-meta-ico bg-ico-<?php echo remiPostIcon($this); ?>" aria-hidden="true"></div>
                        <div class="item-meta-cat"><?php $this->category(''); ?></div>
                    </div>
                </div>
            </div>
        </article>
        <?php else: ?>
        <article class="post-onelist-item">
            <div class="post-onelist-item-container">
                <img class="onelist-item-thumb <?php echo $color; ?>" src="<?php echo $thumb; ?>" alt=""<?php if (!$first): ?> loading="lazy"<?php endif; ?> decoding="async">
                <div class="onelist-item-info">
                    <h2 class="item-title"><a href="<?php echo remiEscape($this->permalink); ?>"><?php echo remiEscape($this->title); ?></a></h2>
                    <div class="item-meta"><time datetime="<?php $this->date('c'); ?>"> <?php $this->date('Y/m/d'); ?></time>, Categories: <?php $this->category(','); ?></div>
                    <div class="item-meta-hr <?php echo $color; ?>"></div>
                    <div class="item-content"><p><?php $this->excerpt(150, '...'); ?></p></div>
                    <div class="item-readmore"><a href="<?php echo remiEscape($this->permalink); ?>"> Read → </a></div>
                </div>
            </div>
        </article>
        <?php endif; ?>
        <?php $first = false; endwhile; ?>
    </div></div>
    <nav class="lists-navigator clearfix"><?php $this->pageNav('⬅','➡', 2, '...'); ?></nav>
</main>
<?php $this->need('footer.php'); ?>
