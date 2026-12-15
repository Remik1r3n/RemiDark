<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$favicon = remiWebUrl($this->options->favicon, true);
$search = remiWebUrl($this->options->searchPage, true);
$this->widget('Widget_Contents_Page_List@remiNav')->to($pages);
$navPages = [];
$searchLink = null;
while ($pages->next()) {
    $url = remiWebUrl($pages->permalink, true);
    $isSearchLink = $search !== ''
        ? rtrim($search, '/') === rtrim($url, '/')
        : $pages->template === 'page-search.php' && empty($pages->password);
    if ($isSearchLink && $searchLink === null) {
        $searchLink = [
            'url' => $url,
            'title' => $pages->title,
            'current' => $this->is('page', $pages->slug),
        ];
        continue;
    }
    $navPages[] = [
        'url' => $url,
        'title' => $pages->title,
        'current' => $this->is('page', $pages->slug),
    ];
}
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
<header id="header" class="header">
    <div class="navbar-container">
        <a href="<?php echo remiEscape($this->options->siteUrl); ?>" class="navbar-logo" id="site-title"><?php echo remiEscape($this->options->title); ?></a>
        <?php if (!empty($navPages)): ?>
        <div class="site-nav" data-remi-nav>
            <button type="button" class="site-menu-toggle" aria-label="打开导航菜单" aria-expanded="false" aria-controls="site-menu">
                <i class="icon-menu" aria-hidden="true"></i>
            </button>
            <nav class="site-menu" id="site-menu" aria-label="主导航">
                <?php foreach ($navPages as $navPage): ?>
                <a href="<?php echo remiEscape($navPage['url']); ?>"<?php if ($navPage['current']): ?> aria-current="page"<?php endif; ?>><?php echo remiEscape($navPage['title']); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
        <?php endif; ?>
        <?php if ($searchLink !== null): ?>
        <a href="<?php echo remiEscape($searchLink['url']); ?>" class="site-search-link"<?php if ($searchLink['current']): ?> aria-current="page"<?php endif; ?> aria-label="<?php echo remiEscape($searchLink['title']); ?>"><i class="icon-search" aria-hidden="true"></i></a>
        <?php elseif ($search !== ''): ?>
        <a href="<?php echo remiEscape($search); ?>" class="site-search-link" aria-label="搜索"><i class="icon-search" aria-hidden="true"></i></a>
        <?php else: ?>
        <div class="site-search" data-remi-search>
            <button type="button" class="site-search-toggle" aria-label="打开搜索" aria-expanded="false" aria-controls="site-search-panel">
                <i class="icon-search" aria-hidden="true"></i>
            </button>
            <div class="site-search-panel" id="site-search-panel">
                <form class="site-search-form" method="get" action="<?php echo remiEscape($this->options->siteUrl); ?>" role="search">
                    <label class="sr-only" for="site-search-input">搜索关键词</label>
                    <input type="search" id="site-search-input" name="s" placeholder="输入关键词…" maxlength="50" autocomplete="off" required>
                    <button type="submit" aria-label="搜索"><span aria-hidden="true">→</span></button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</header>