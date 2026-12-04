<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function threadedComments($comments, $options): void
{
    $url = remiWebUrl($comments->url);
    $author = remiEscape($comments->author);
    $id = remiEscape($comments->theId);
    $parent = (int) $comments->parent;
    $parentComment = null;
    if ($parent > 0) {
        $db = \Typecho\Db::get();
        $parentComment = $db->fetchRow($db->select('author')->from('table.comments')
            ->where('coid = ? AND cid = ? AND status = ?', $parent, (int) $comments->cid, 'approved'));
    }
?>
<li id="li-<?php echo $id; ?>" class="comment-body <?php echo $comments->levels > 0 ? 'comment-child' : 'comment-parent'; ?>">
    <div id="<?php echo $id; ?>">
    <div class="comment-view">
        <div class="comment-header">
            <?php if (Helper::options()->commentsAvatar): ?>
            <?php $comments->gravatar(80, 'mm'); ?>
            <?php endif; ?>
            <span class="comment-author<?php echo $comments->authorId && $comments->authorId == $comments->ownerId ? ' comment-by-author' : ''; ?>">
                <?php if ($url !== ''): ?><a href="<?php echo remiEscape($url); ?>" rel="ugc nofollow"><?php echo $author; ?></a><?php else: echo $author; endif; ?>
            </span>
        </div>
        <div class="comment-content">
            <?php if ($parentComment): ?><span class="comment-author-at"><a href="#comment-<?php echo $parent; ?>">@<?php echo remiEscape($parentComment['author']); ?></a></span><?php endif; ?>
            <?php $comments->content(); ?>
        </div>
        <div class="comment-meta">
            <time class="comment-time" datetime="<?php $comments->date('c'); ?>"><?php $comments->date('Y/m/d'); ?></time>
            <span class="comment-reply"><?php $comments->reply('回复 Reply...'); ?></span>
        </div>
    </div>
    </div>
    <?php if ($comments->children): ?><div class="comment-children"><?php $comments->threadedComments(); ?></div><?php endif; ?>
</li>
<?php } ?>

<section id="comments" class="comment-container" aria-labelledby="comment-title">
    <?php $this->comments()->to($comments); ?>
    <?php if ($this->allow('comment')): ?>
    <h4 class="response" id="comment-title">评论</h4>
    <div id="<?php $this->respondId(); ?>" class="respond">
        <form method="post" action="<?php $this->commentUrl(); ?>" id="comment-form" class="comment-form">
            <?php if ($this->user->hasLogin()): ?>
            <p class="comment-login-notice">ℹ️ 您已以 <a href="<?php echo remiEscape($this->options->profileUrl); ?>"><?php echo remiEscape($this->user->screenName); ?></a> 身份登录。想以游客身份留言？请<a href="<?php echo remiEscape($this->options->logoutUrl); ?>" title="Logout">点击登出</a>。</p>
            <?php endif; ?>
            <?php if (!$this->user->hasLogin()): ?>
            <div class="input-group">
                <input type="text" id="author" name="author" maxlength="12" class="form-control input-control" autocomplete="nickname" aria-label="Name" placeholder="Name" value="<?php $this->remember('author'); ?>" required>
                <input type="email" id="mail" name="mail" class="form-control input-control" autocomplete="email" aria-label="Email" placeholder="Email" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail): ?> required<?php endif; ?>>
                <input type="url" id="url" name="url" class="form-control input-control" autocomplete="url" aria-label="Website URL (optional)" placeholder="Website URL (optional)" value="<?php $this->remember('url'); ?>"<?php if ($this->options->commentsRequireURL): ?> required<?php endif; ?>>
            </div>
            <?php endif; ?>
            <textarea name="text" id="textarea" class="form-control" aria-label="Your comment..." placeholder="Your comment..." required><?php echo remiEscape(\Typecho\Cookie::get('__typecho_remember_text')); ?></textarea>
            <?php \Typecho\Cookie::delete('__typecho_remember_text'); ?>
            <p class="comment-notice">发表评论，即代表您授予我们必要的权限以处理和展示评论。评论一经发布无法撤回。<br>除垃圾评论、不合规的评论以外，所有评论都会在通过审核后被展示。<br>头像展示服务由 <a href="https://gravatar.com/" target="_blank" rel="nofollow noopener">Gravatar</a> 提供。</p>
            <?php \Typecho\Plugin::factory('RemiTurnstile')->commentForm(); ?>
            <div class="form-action-buttons">
                <div class="cancel-comment-reply"><?php $comments->cancelReply('取消回复 Cancel'); ?></div>
                <button type="submit" class="submit" id="misubmit"> ➤ </button>
            </div>
        </form>
    </div>
    <?php else: ?><span class="response" id="comment-title">评论已关闭<br>Comments disabled</span><?php endif; ?>
    <?php if ($comments->have()): ?>
    <div class="comments-list-wrapper">
        <h3 class="comments-list-title"><?php $this->commentsNum(_t('暂无评论'), _t('1 条评论'), _t('%d 条评论')); ?></h3>
        <?php $comments->listComments(); ?>
        <nav class="lists-navigator"><?php $comments->pageNav('⬅','➡', 2, '...'); ?></nav>
    </div>
    <?php endif; ?>
    <?php if ($this->allow('comment')): ?>
    <script>
    (function () {
        function moveResponse(response, parent, before) {
            if (response.parentNode === parent && response.nextSibling === before) return;

            var preserved = false;
            if (typeof parent.moveBefore === 'function') {
                try {
                    parent.moveBefore(response, before);
                    preserved = true;
                } catch (error) {
                    // 某些节点组合仍需使用普通 DOM 移动。
                }
            }
            if (!preserved) parent.insertBefore(response, before);
            response.dispatchEvent(new CustomEvent('remi:comment-form-moved', {
                bubbles: true,
                detail: { preserved: preserved }
            }));
        }

        // 评论回复 / 取消回复所需的核心脚本。Typecho 的 reply() 与 cancelReply() 输出的
        // onclick 依赖此全局对象，缺失时嵌套回复将不可用。
        window.TypechoComment = {
            dom: function (id) { return document.getElementById(id); },
            create: function (tag, attr) {
                var el = document.createElement(tag);
                for (var key in attr) { el.setAttribute(key, attr[key]); }
                return el;
            },
            reply: function (cid, coid) {
                var comment = this.dom(cid),
                    response = this.dom('<?php $this->respondId(); ?>'),
                    input = this.dom('comment-parent'),
                    form = 'form' == response.tagName ? response : response.getElementsByTagName('form')[0],
                    textarea = response.getElementsByTagName('textarea')[0];
                if (null == input) {
                    input = this.create('input', { 'type': 'hidden', 'name': 'parent', 'id': 'comment-parent' });
                    form.appendChild(input);
                }
                input.setAttribute('value', coid);
                if (null == this.dom('comment-form-place-holder')) {
                    var holder = this.create('div', { 'id': 'comment-form-place-holder' });
                    response.parentNode.insertBefore(holder, response);
                }
                moveResponse(response, comment, null);
                this.dom('cancel-comment-reply-link').style.display = '';
                if (null != textarea && 'text' == textarea.name) { textarea.focus(); }
                return false;
            },
            cancelReply: function () {
                var response = this.dom('<?php $this->respondId(); ?>'),
                    holder = this.dom('comment-form-place-holder'),
                    input = this.dom('comment-parent');
                if (null != input) { input.parentNode.removeChild(input); }
                if (null == holder) { return true; }
                this.dom('cancel-comment-reply-link').style.display = 'none';
                moveResponse(response, holder.parentNode, holder);
                return false;
            }
        };
    })();
    </script>
    <?php endif; ?>
</section>
