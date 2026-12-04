# Remi Turnstile

为 Typecho 评论表单提供 Cloudflare Turnstile 人机验证。支持 Typecho 1.2.0+ 和 PHP 7.2+，需要 PHP cURL 扩展。

## 安装

1. 在 Typecho 的 `usr/plugins/` 下建立名为 `RemiTurnstile` 的符号链接，指向主题里的 `plugin-remi-turnstile/` 目录。[建链接的命令](../README.md#评论人机验证)
2. 在 Typecho 后台「控制台 → 插件」启用 Remi Turnstile。打开插件设置，填写 Cloudflare 控制台提供的 Site Key 和 Secret Key，并选择组件外观，默认为深色。
3. 在 RemiDark 的「设置外观」启用「使用 Remi Turnstile」。启用开关并配置两个密钥后，开放评论的表单会显示验证组件。

从旧版 RemiDark 升级时，先更新主题，再启用插件。首次启用会读取旧主题中仍保留的密钥，并沿用原开关状态。请在首次保存新版外观设置前启用插件，或在插件设置中重新填写密钥。

切换回复对象或取消回复时，RemiDark 会尽量保留正在进行的验证。采用普通 DOM 移动的浏览器会保留已签发、未过期且尚未提交的令牌。

## 接入其他主题

在评论表单的 `<form>` 内、提交按钮之前调用插件钩子。

```php
<?php \Typecho\Plugin::factory('RemiTurnstile')->commentForm(); ?>
```

在主题的 `themeConfig($form)` 中加入同一个启用选项。插件根据此选项同步开启验证码和服务端校验。

```php
$form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
    'TurnstileSet',
    ['able' => _t('启用'), 'disable' => _t('禁用')],
    'disable',
    _t('使用 Remi Turnstile')
));
```

如果主题使用 `moveBefore()` 移动回复表单，可以在移动成功后从表单或被移动的容器派发冒泡的 `remi:comment-form-moved` 事件，将 `detail.preserved` 设为 `true`，以保留验证组件。插件会自动处理普通 DOM 移动。

## 参考

Typecho 插件接入方式参考了 NKXingXh 和 XiNian-dada 的 [Turnstile for Typecho](https://blog.nkxingxh.top/archives/240/)。
