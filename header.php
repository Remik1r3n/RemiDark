<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$favicon = remiWebUrl($this->options->favicon, true);
$search = remiWebUrl($this->options->searchPage, true);
$this->widget('Widget_Contents_Page_List@remiNav')->to($pages);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="<?php echo remiEscape($this->options->charset); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title><?php $title = $this->getArchiveTitle(); if ($title !== null && $title !== '') { $format = in_array($this->getArchiveType(), ['category', 'search', 'tag', 'date'], true) ? _t(' %s ') : '%s'; echo sprintf(remiEscape($format), remiEscape($title)) . ' - '; } ?><?php echo remiEscape($this->options->title); ?></title>
    <?php if ($favicon !== ''): ?>
    <link rel="icon" href="<?php echo remiEscape($favicon); ?>">
    <?php endif; ?>
    <?php $this->header('generator=&template=&pingback=&xmlrpc=&wlw=&rss1='); ?>
    <?php if ($this->is('single') && $this->options->useHighline === 'able'): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11.11.1/styles/github-dark.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11.11.1/highlight.min.js" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo remiEscape(remiThemeAsset('style.css')); ?>">
    <script src="<?php echo remiEscape(remiThemeAsset('js/theme.js')); ?>" defer></script>
    <?php if ($this->is('single') && $this->options->useMathjax === 'able'): ?>
    <script src="<?php echo remiEscape(remiThemeAsset('js/mathjax-config.js')); ?>" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/mathjax@3.2.2/es5/tex-chtml.js" defer></script>
    <?php endif; ?>
</head>
<body>
<!--[if lt IE 8]>
<div class="browsehappy" role="dialog">
    当前网页 <strong>不支持</strong> 你正在使用的浏览器. 为了正常的访问, 请 <a href="http://browsehappy.com/" target="_blank">升级你的浏览器</a>。
</div>
<![endif]-->
<header id="header" class="header">
    <div class="navbar-container">
        <a href="<?php echo remiEscape($this->options->siteUrl); ?>" class="navbar-logo" id="site-title"><?php echo remiEscape($this->options->title); ?></a>
        <nav class="site-menu">
            <?php $hasSearchLink = false; ?>
            <?php while ($pages->next()): ?>
                <?php
                $url = remiWebUrl($pages->permalink, true);
                $isSearchLink = $search !== ''
                    ? rtrim($search, '/') === rtrim($url, '/')
                    : $pages->template === 'page-search.php' && empty($pages->password);
                $hasSearchLink = $hasSearchLink || $isSearchLink;
                ?>
                <a href="<?php echo remiEscape($url); ?>"<?php if ($this->is('page', $pages->slug)): ?> aria-current="page"<?php endif; ?><?php if ($isSearchLink): ?> class="site-search-link" aria-label="<?php echo remiEscape($pages->title); ?>"<?php endif; ?>><?php if ($isSearchLink): ?><i class="icon-search" aria-hidden="true"></i><?php else: echo remiEscape($pages->title); endif; ?></a>
            <?php endwhile; ?>
        </nav>
        <?php if (!$hasSearchLink && $search !== ''): ?>
        <a href="<?php echo remiEscape($search); ?>" class="site-search-link" aria-label="搜索"><i class="icon-search" aria-hidden="true"></i></a>
        <?php elseif (!$hasSearchLink): ?>
        <div class="site-search" data-remi-search>
            <button type="button" class="site-search-toggle" aria-label="打开搜索" aria-expanded="false" aria-controls="site-search-panel">
                <i class="icon-search" aria-hidden="true"></i>
            </button>
            <div class="site-search-panel" id="site-search-panel">
                <form class="site-search-form" method="get" action="<?php echo remiEscape($this->options->siteUrl); ?>" role="search">
                    <label class="sr-only" for="site-search-input">搜索关键词</label>
                    <input type="search" id="site-search-input" name="s" placeholder="输入关键词搜索…" maxlength="50" autocomplete="off" required>
                    <button type="submit">搜索</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</header>