<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<main id="main-content" tabindex="-1">
<article class="main-content page-page">
	<div class="post-header">
		<h1 class="post-title"><?php echo remiEscape($this->title); ?></h1>
		<div class="post-data">
			<time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"> <?php $this->date('Y/m/d'); ?></time>
		</div>
	</div>
	<div id="post-content" class="post-content">
		<?php parseContent($this); ?>
	</div>
</article>

<?php if (!$this->hidden) $this->need('comments.php'); ?>
</main>

<?php $this->need('footer.php'); ?>