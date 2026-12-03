<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<main id="main-content" tabindex="-1" class="page-404" lang="zh-CN">
    <h1><span class="page-404-code">404</span>页面未找到</h1>
    <p lang="en">Page not found</p>
    <a class="page-404-home" href="<?php echo remiEscape($this->options->siteUrl); ?>">
        返回首页 <span lang="en">Back to home</span>
    </a>
</main>

<?php $this->need('footer.php'); ?>