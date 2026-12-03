<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/*
 * 主题版本。改动 CSS / JS 后请同步更新 index.php 的文件头注释和 README 的更新日志，
 * 该值同时作为静态资源的缓存 bust 参数，避免升级后浏览器继续使用旧缓存。
 */
define('REMIDARK_VERSION', '2.0-beta1');

/** 生成带版本号的静态资源 URL。 */
function remiThemeAsset($path): string
{
    return rtrim(Helper::options()->themeUrl, '/') . '/' . ltrim($path, '/') . '?v=' . rawurlencode(REMIDARK_VERSION);
}

function themeConfig($form) {
    $favicon = new Typecho_Widget_Helper_Form_Element_Text('favicon', NULL, NULL, _t('Favicon 地址'), _t('填写图片 URL，支持 HTTPS 或相对协议 //，留空则不设置 Favicon。'));
    $form->addInput($favicon->addRule('xssCheck', _t('请不要在图片链接中使用特殊字符')));

    $searchPage = new Typecho_Widget_Helper_Form_Element_Text('searchPage', NULL, NULL, _t('独立搜索页地址'), _t('输入独立搜索页面（Template Page of Search）的完整 URL（需要带上 https://）。'));
    $form->addInput($searchPage->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));

    $contactPage = new Typecho_Widget_Helper_Form_Element_Text('contactPage', NULL, NULL, _t('联系方式页面地址'), _t('输入你的联系方式页面的完整 URL（需要带上 https://）。'));
    $form->addInput($contactPage->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));

    $postListSwitch = new Typecho_Widget_Helper_Form_Element_Radio('postListSwitch',
        array('threeList' => _t('三栏'),
            'oneList' => _t('单栏'),
        ),
        'oneList', _t('首页文章列表布局'), _t('选择首页文章列表的显示样式，默认为单栏'));
    $form->addInput($postListSwitch);

    $colorBgPosts = new Typecho_Widget_Helper_Form_Element_Radio('colorBgPosts',
        array('customColor' => _t('启用'),
            'defaultColor' => _t('禁用'),
        ),
        'defaultColor', _t('启用文章自定义色块'), _t('启用后可通过文章自定义字段控制色块颜色（支持 blue, purple, green, yellow, red）。'));
    $form->addInput($colorBgPosts);

    $postshowthumb = new Typecho_Widget_Helper_Form_Element_Radio('postshowthumb',
        array('able' => _t('启用'),
            'disable' => _t('禁用'),
        ),
        'disable', _t('文章页显示题图'), _t('启用后将在文章详情页顶部显示缩略图。'));
    $form->addInput($postshowthumb);

    $relatedPosts = new Typecho_Widget_Helper_Form_Element_Radio('relatedPosts',
        array('able' => _t('启用'),
            'disable' => _t('禁用'),
        ),
        'disable', _t('启用相关文章推荐'), _t('在文章详情页底部，根据标签，推荐相关的文章（最多显示 6 条）。'));
    $form->addInput($relatedPosts);

    $tableOfContents = new Typecho_Widget_Helper_Form_Element_Radio('tableOfContents',
        array('able' => _t('启用'),
            'disable' => _t('禁用'),
        ),
        'disable', _t('启用文章目录 '), _t('在文章页右侧生成目录。仅在屏幕宽度大于 1000px 时显示。'));
    $form->addInput($tableOfContents);

    $useHighline = new Typecho_Widget_Helper_Form_Element_Radio('useHighline',
        array('able' => _t('启用'),
            'disable' => _t('禁用'),
        ),
        'disable', _t('启用代码高亮'), _t('启用后将对文章内的代码块进行高亮渲染，支持 22 种编程语言。'));
    $form->addInput($useHighline);

    $useMathjax = new Typecho_Widget_Helper_Form_Element_Radio('useMathjax',
        array('able' => _t('启用'),
            'disable' => _t('禁用'),
        ),
        'disable', _t('启用 MathJax 公式渲染'), _t('启用后将对内容页进行数学公式渲染（支持 $公式$ 和 $$公式$$）。'));
    $form->addInput($useMathjax);

    $GoogleAnalytics = new Typecho_Widget_Helper_Form_Element_Textarea('GoogleAnalytics', NULL, NULL, _t('Google Analytics 代码'), _t('填写 Google Analytics 跟踪代码（需包含 script 标签）。'));
    $form->addInput($GoogleAnalytics);

    $socialweibo = new Typecho_Widget_Helper_Form_Element_Text('socialweibo', NULL, NULL, _t('微博主页链接'), _t('填写微博主页地址。'));
    $form->addInput($socialweibo->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));
    $socialzhihu = new Typecho_Widget_Helper_Form_Element_Text('socialzhihu', NULL, NULL, _t('知乎主页链接'), _t('填写知乎主页地址。'));
    $form->addInput($socialzhihu->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));
    $socialgithub = new Typecho_Widget_Helper_Form_Element_Text('socialgithub', NULL, NULL, _t('GitHub 主页链接'), _t('填写 GitHub 主页地址。'));
    $form->addInput($socialgithub->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));
    $socialtwitter = new Typecho_Widget_Helper_Form_Element_Text('socialtwitter', NULL, NULL, _t('Twitter 主页链接'), _t('填写 Twitter 主页地址。'));
    $form->addInput($socialtwitter->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));


    $srcAddress = new Typecho_Widget_Helper_Form_Element_Text('src_add', NULL, NULL, _t('原图地址 (CDN 替换前)'), _t('附件存放的原始 URL，例如：http://www.yourblog.com/usr/uploads/'));
    $form->addInput($srcAddress->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));
    $cdnAddress = new Typecho_Widget_Helper_Form_Element_Text('cdn_add', NULL, NULL, _t('CDN 加速地址 (CDN 替换后)'), _t('CDN 加速域名，例如：http://yourblog.qiniudn.com/'));
    $form->addInput($cdnAddress->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));
    $default_thumb = new Typecho_Widget_Helper_Form_Element_Text('default_thumb', NULL, '', _t('默认缩略图'),_t('当文章无图片时显示的默认缩略图 URL。'));
    $form->addInput($default_thumb->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));

    $TurnstileSet = new Typecho_Widget_Helper_Form_Element_Radio('TurnstileSet',
        array('able' => _t('启用'),
            'disable' => _t('禁用'),
        ),
        'disable', _t('启用 Cloudflare Turnstile 验证'), _t('启用后将在评论区开启 Turnstile 人机验证。'));
    $form->addInput($TurnstileSet);

    $TurnstileSecret = new Typecho_Widget_Helper_Form_Element_Text('TurnstileSecret', NULL, NULL, _t('Cloudflare Turnstile Secret Key'), _t('输入 Cloudflare Turnstile 的 Secret Key。'));
    $form->addInput($TurnstileSecret);

    $TurnstileSiteKey = new Typecho_Widget_Helper_Form_Element_Text('TurnstileSiteKey', NULL, NULL, _t('Cloudflare Turnstile Site Key'), _t('输入 Cloudflare Turnstile 的 Site Key。'));
    $form->addInput($TurnstileSiteKey);

    $ICPRecordNumber = new Typecho_Widget_Helper_Form_Element_Text('ICPRecordNumber', NULL, '', _t('ICP 备案号'),_t('输入 ICP 备案号，例如：粤ICP备XXXXXXX号。'));
    $form->addInput($ICPRecordNumber->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));

    $MoeICPRecordNumber = new Typecho_Widget_Helper_Form_Element_Text('MoeICPRecordNumber', NULL, '', _t('萌 ICP 备案号'), _t('输入萌 ICP 备案号（如果你有的话。可在 icp.gov.moe 申请），留空则不显示。'));
    $form->addInput($MoeICPRecordNumber->addRule('xssCheck', _t('请不要在链接中使用特殊字符')));

    $notByAi = new Typecho_Widget_Helper_Form_Element_Radio('notByAi',
        array('able' => _t('启用'), 'disable' => _t('禁用')),
        'disable', _t('显示 Not By AI 徽章'), _t('启用后在页脚显示徽章。请确认站点内容符合 Not By AI 的使用条款。'));
    $form->addInput($notByAi);

    $notByAiBadge = new Typecho_Widget_Helper_Form_Element_Text('notByAiBadge', NULL, '', _t('Not By AI 徽章路径'),
        _t('从官网下载徽章并上传到本站。填写相对站点根目录的 SVG 或 PNG 路径，例如 usr/uploads/not-by-ai.svg。'));
    $form->addInput($notByAiBadge->addRule('xssCheck', _t('请不要在图片路径中使用特殊字符')));
}

function remiEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}

function remiWebUrl($value, bool $allowRelative = false): string
{
    $url = trim(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($url === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
        return '';
    }
    $parts = parse_url($url);
    if (!$parts || isset($parts['user']) || isset($parts['pass'])) {
        return '';
    }
    if (isset($parts['scheme'])) {
        return !empty($parts['host']) && in_array(strtolower($parts['scheme']), ['http', 'https'], true) ? $url : '';
    }
    if (strncmp($url, '//', 2) === 0) {
        return !empty($parts['host']) ? $url : '';
    }
    return $allowRelative ? $url : '';
}

function remiAssetUrl($url, $options): string
{
    $url = remiWebUrl($url, true);
    $source = remiWebUrl($options->src_add);
    $cdn = remiWebUrl($options->cdn_add);
    if ($source !== '' && $cdn !== '') {
        $prefix = rtrim($source, '/') . '/';
        if (strncmp($url, $prefix, strlen($prefix)) === 0) {
            return rtrim($cdn, '/') . '/' . substr($url, strlen($prefix));
        }
    }
    return $url;
}

function remiPostThumb($post): string
{
    $options = Helper::options();
    if (!$post->hidden) {
        $thumb = remiAssetUrl($post->fields->thumb, $options);
        if ($thumb !== '') {
            return $thumb;
        }
        $attachments = $post->attachments(1);
        if ($attachments->next() && !empty($attachments->attachment->isImage)) {
            $thumb = remiAssetUrl($attachments->attachment->url, $options);
            if ($thumb !== '') {
                return $thumb;
            }
        }
        if (class_exists('DOMDocument') && stripos((string) $post->content, '<img') !== false) {
            $html = remiContentDocument($post->content);
            if ($html) {
                foreach ($html->getElementsByTagName('img') as $image) {
                    $thumb = remiAssetUrl($image->getAttribute('src'), $options);
                    if ($thumb !== '') {
                        return $thumb;
                    }
                }
            }
        }
    }
    $fallback = remiAssetUrl($options->default_thumb, $options);
    if ($fallback !== '') {
        return $fallback;
    }
    return rtrim($options->themeUrl, '/') . '/images/thumbs/' . ((int) $post->cid % 10) . '.jpg';
}

function remiContentDocument($content)
{
    $document = new DOMDocument();
    return $document->loadHTML('<!doctype html><html><head><meta charset="UTF-8"></head><body>' . $content . '</body></html>',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) ? $document : null;
}

function parseContent($post): void
{
    // Use the normal Typecho output path (including contentEx hooks).
    $options = Helper::options();
    $useCdn = $options->src_add && $options->cdn_add && class_exists('DOMDocument');
    if ($post->hidden || (!$post->isMarkdown && !$useCdn)) {
        $post->content();
        return;
    }
    ob_start();
    try {
        $post->content();
        $content = ob_get_contents();
    } finally {
        ob_end_clean();
    }
    if ($post->isMarkdown) {
        $content = remiFixMarkdownEmphasis($content);
    }
    // Only parse when needed; never rewrite text, scripts or the whole response.
    if (!$useCdn || stripos($content, '<img') === false || !($document = remiContentDocument($content))) {
        echo $content;
        return;
    }
    $changed = false;
    foreach ($document->getElementsByTagName('img') as $image) {
        $src = $image->getAttribute('src');
        $url = remiAssetUrl($src, $options);
        if ($url !== '' && $url !== remiWebUrl($src, true)) {
            $image->setAttribute('src', $url);
            $changed = true;
        }
    }
    $body = $document->getElementsByTagName('body')->item(0);
    if (!$changed || !$body) {
        echo $content;
        return;
    }
    foreach ($body->childNodes as $node) {
        echo $document->saveHTML($node);
    }
}

function remiFixMarkdownEmphasis(string $html): string
{
    // HyperDown can emit <strong>…<em>…</strong></em> for a shared closing delimiter.
    if (strpos($html, '</strong></em>') === false) {
        return $html;
    }
    $stack = [];
    $attributes = '(?:"[^"]*"|\x27[^\x27]*\x27|[^\x27"<>])*';
    $tags = '~<!--.*?(?:-->|$)|<(pre|code|script|style|textarea|title)\b' . $attributes
        . '>.*?(?:</\1\s*>|$)|<(strong|em)>|</(strong|em)>(</em>)?|<' . $attributes . '>~is';
    return preg_replace_callback($tags, static function ($match) use (&$stack) {
        if (!empty($match[2])) {
            $stack[] = $match[2];
        } elseif (!empty($match[3])) {
            if ($match[0] === '</strong></em>' && array_slice($stack, -2) === ['strong', 'em']) {
                array_splice($stack, -2);
                return '</em></strong>';
            }
            if (array_pop($stack) !== $match[3] || (!empty($match[4]) && array_pop($stack) !== 'em')) {
                $stack = [];
            }
        }
        return $match[0];
    }, $html) ?? $html;
}

function remiPostColor($post, string $default = 'bg-deepgrey'): string
{
    if ($post->hidden || Helper::options()->colorBgPosts !== 'customColor') {
        return $default;
    }
    $colors = ['green', 'red', 'yellow', 'blue', 'purple', 'orange'];
    $fields = $post->fields;
    foreach ($colors as $color) {
        if (isset($fields[$color])) {
            return 'bg-' . $color;
        }
    }
    return 'bg-' . $colors[(int) $post->cid % count($colors)];
}

function remiPostIcon($post): string
{
    if ($post->hidden) {
        return 'lock';
    }
    $icons = ['book', 'game', 'note', 'chat', 'code', 'image', 'web', 'link', 'design', 'lock'];
    $fields = $post->fields;
    foreach ($icons as $icon) {
        if (isset($fields[$icon])) {
            return $icon;
        }
    }
    return $icons[(int) $post->cid % count($icons)];
}

function getRecentPosts($archive, int $limit): void
{
    $archive->widget('Widget_Contents_Post_Recent@remiFooter', ['pageSize' => $limit])->to($posts);
    while ($posts->next()) {
        echo '<li><a href="' . remiEscape($posts->permalink) . '">' . remiEscape($posts->title) . '</a></li>';
    }
}

function getHotTags($archive, int $limit): void
{
    $archive->widget('Widget_Metas_Tag_Cloud@remiFooter', [
        'sort' => 'count',
        'ignoreZeroCount' => false,
        'desc' => true,
        'limit' => $limit,
    ])->to($tags);
    while ($tags->next()) {
        echo '<li><a href="' . remiEscape($tags->permalink) . '"># ' . remiEscape($tags->name) . '</a></li>';
    }
}

function theNext($widget, $default = NULL){
    $db = \Typecho\Db::get();
    $sql = $db->select()->from('table.contents')
        ->where('table.contents.created > ? AND table.contents.created < ?', $widget->created, Helper::options()->time)
        ->where('table.contents.status = ?', 'publish')
        ->where('table.contents.type = ?', $widget->type)
        ->where("(table.contents.password IS NULL OR table.contents.password = '')")
        ->order('table.contents.created', \Typecho\Db::SORT_ASC)
        ->limit(1);
    $content = $db->fetchRow($sql);
    if ($content) {
        $content = $widget->filter($content);
        $link = '<a href="'.remiEscape($content['permalink']).'" rel="next" title="'.remiEscape($content['title']).'">⬅</a>';
        echo $link;
    } else {
        echo $default;
    }
}

function thePrev($widget, $default = NULL){
    $db = \Typecho\Db::get();
    $sql = $db->select()->from('table.contents')
        ->where('table.contents.created < ?', $widget->created)
        ->where('table.contents.status = ?', 'publish')
        ->where('table.contents.type = ?', $widget->type)
        ->where("(table.contents.password IS NULL OR table.contents.password = '')")
        ->order('table.contents.created', \Typecho\Db::SORT_DESC)
        ->limit(1);
    $content = $db->fetchRow($sql);
    if ($content) {
        $content = $widget->filter($content);
        $link = '<a href="'.remiEscape($content['permalink']).'" rel="prev" title="'.remiEscape($content['title']).'">➡</a>';
        echo $link;
    } else {
        echo $default;
    }
}

function remiTurnstileAccepted(int $status, $body): bool
{
    if ($status !== 200 || !is_string($body)) {
        return false;
    }
    $result = json_decode($body, true);
    return is_array($result) && ($result['success'] ?? false) === true
        && ($result['action'] ?? '') === 'comment';
}

function remiVerifyComment($comment, $archive)
{
    $options = Helper::options();
    if ($options->TurnstileSet !== 'able') {
        return $comment;
    }

    $failure = '因 Cloudflare Turnstile 发生错误，导致评论失败。请检查验证码状态和网络连接，若问题无法解决，请联系管理员汇报此问题。<br>Comment failed due to an error with Cloudflare Turnstile. Please check the CAPTCHA status and your network connection. If the problem cannot be resolved, please contact the administrator to report this issue.';
    $rejected = 'Cloudflare Turnstile 验证码保护机制未通过您的评论请求。请检查您是否“通过”了验证码检查，若问题无法解决，请联系管理员汇报此问题。<br>Cloudflare Turnstile protection did not pass your comment request. Please check if you have passed the CAPTCHA verification. If the problem cannot be resolved, please contact the administrator to report this issue.<br>Error codes: ';
    $secret = trim((string) $options->TurnstileSecret);
    if ($secret === '' || !trim((string) $options->TurnstileSiteKey) || !function_exists('curl_init')) {
        throw new \Typecho\Widget\Exception(_t($failure), 503);
    }
    $token = $_POST['cf-turnstile-response'] ?? null;
    if (!is_string($token) || trim($token) === '' || strlen($token) > 2048) {
        throw new \Typecho\Widget\Exception(_t($rejected) . 'missing-input-response', 403);
    }

    $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    if ($curl === false) {
        throw new \Typecho\Widget\Exception(_t($failure), 503);
    }
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $token]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 6,
    ]);
    $body = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);
    if ($body === false || $status !== 200) {
        throw new \Typecho\Widget\Exception(_t($failure), 503);
    }
    if (!remiTurnstileAccepted($status, $body)) {
        $codes = json_decode($body, true)['error-codes'] ?? [];
        if (is_array($codes)) {
            $codes = array_filter($codes, static function ($code) {
                return is_string($code) && preg_match('/\A[a-z0-9-]+\z/', $code);
            });
        }
        $detail = is_array($codes) && $codes ? implode(', ', $codes) : '';
        throw new \Typecho\Widget\Exception($detail !== '' ? _t($rejected) . $detail : _t($failure), 403);
    }
    return $comment;
}

\Typecho\Plugin::factory(\Widget\Feedback::class)->comment = 'remiVerifyComment';