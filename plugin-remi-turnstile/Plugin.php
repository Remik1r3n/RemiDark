<?php

namespace TypechoPlugin\RemiTurnstile;

use Typecho\Config;
use Typecho\Plugin as TypechoPlugin;
use Typecho\Plugin\Exception as PluginException;
use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Exception as WidgetException;
use Typecho\Widget\Helper\Form;
use Typecho\Widget\Helper\Form\Element\Password;
use Typecho\Widget\Helper\Form\Element\Radio;
use Typecho\Widget\Helper\Form\Element\Text;
use Widget\Feedback;
use Widget\Options;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 为 Typecho 评论表单提供 Cloudflare Turnstile 人机验证。
 *
 * @package Remi Turnstile
 * @author Remik1r3n
 * @version 1.0.3
 * @since 1.2.0
 * @link https://github.com/Remik1r3n/RemiDark
 */
class Plugin implements PluginInterface
{
    private const NAME = 'RemiTurnstile';
    private const ACTION = 'comment';
    private const VERSION = '1.0.3';

    public static function activate()
    {
        if (!function_exists('curl_init')) {
            throw new PluginException(_t('Remi Turnstile 需要启用 PHP cURL 扩展。'));
        }

        TypechoPlugin::factory(self::NAME)->commentForm = [self::class, 'renderCommentForm'];
        TypechoPlugin::factory(Feedback::class)->comment = [self::class, 'verifyComment'];
    }

    public static function deactivate()
    {
    }

    public static function config(Form $form)
    {
        $options = Options::alloc();
        // Typecho 使用表单默认值初始化插件设置，已有插件设置会覆盖默认值。
        $form->addInput(new Text('siteKey', null, trim((string) $options->TurnstileSiteKey),
            _t('Site Key'), _t('在 Cloudflare 控制台创建 Turnstile 小组件后填写。需同时填写 Secret Key，并在主题设置中开启「使用 Remi Turnstile」。')));
        $form->addInput(new Password('secretKey', null, trim((string) $options->TurnstileSecret),
            _t('Secret Key'), _t('用于服务端验证，请妥善保管。')));
        $form->addInput(new Radio('theme', [
            'dark' => _t('深色'),
            'light' => _t('浅色'),
            'auto' => _t('跟随浏览器'),
        ], 'dark', _t('验证组件外观')));
    }

    public static function personalConfig(Form $form)
    {
    }

    private static function commentConfig(): ?Config
    {
        $options = Options::alloc();
        if ($options->TurnstileSet !== 'able') {
            return null;
        }

        try {
            $config = $options->plugin(self::NAME);
        } catch (PluginException $e) {
            return null;
        }

        if (trim((string) $config->siteKey) === '' || trim((string) $config->secretKey) === '') {
            return null;
        }

        return $config;
    }

    public static function renderCommentForm(): void
    {
        $config = self::commentConfig();
        if ($config === null) {
            return;
        }

        static $assetsPrinted = false;
        if (!$assetsPrinted) {
            $base = rtrim(Options::alloc()->pluginUrl, '/') . '/' . self::NAME . '/';
            $version = '?v=' . self::VERSION;
            echo '<link rel="stylesheet" href="' . self::escape($base . 'turnstile.css' . $version) . '">' . "\n";
            echo '<script defer src="' . self::escape($base . 'turnstile.js' . $version) . '"></script>' . "\n";
            $assetsPrinted = true;
        }

        $theme = in_array($config->theme, ['dark', 'light', 'auto'], true) ? $config->theme : 'dark';
        ?>
        <div class="remi-turnstile">
            <input type="hidden" name="cf-turnstile-response" value="">
            <div class="remi-turnstile-slot">
                <div class="remi-turnstile-widget" data-remi-turnstile hidden
                    data-sitekey="<?php echo self::escape(trim((string) $config->siteKey)); ?>"
                    data-action="<?php echo self::ACTION; ?>"
                    data-theme="<?php echo self::escape($theme); ?>"></div>
                <div class="remi-turnstile-feedback" hidden>
                    <div class="remi-turnstile-status" role="status" aria-live="polite"></div>
                    <button class="remi-turnstile-retry" type="button" hidden><?php _e('重新验证'); ?></button>
                </div>
                <noscript><div class="remi-turnstile-feedback"><?php _e('请启用 JavaScript 后完成人机验证。'); ?></div></noscript>
            </div>
            <p class="remi-turnstile-notice"><?php _e('本站评论受 Cloudflare Turnstile 人机验证保护。'); ?></p>
        </div>
        <?php
    }

    public static function verifyComment($comment, $archive, $previous = null)
    {
        $comment = $previous ?? $comment;
        $config = self::commentConfig();
        if ($config === null) {
            return $comment;
        }

        $token = $_POST['cf-turnstile-response'] ?? null;
        if (!is_string($token) || trim($token) === '' || strlen($token) > 2048) {
            throw new WidgetException(_t('请先完成人机验证，再提交评论。'), 403);
        }

        $result = self::siteverify(trim((string) $config->secretKey), $token);
        // Cloudflare 的测试密钥可以返回不含 action 的成功结果。
        if ($result['success'] === true && (!array_key_exists('action', $result) || $result['action'] === self::ACTION)) {
            return $comment;
        }

        $codes = $result['error-codes'] ?? [];
        if (is_array($codes)) {
            $codes = array_filter($codes, static function ($code) {
                return is_string($code) && preg_match('/\A[a-z0-9-]{1,64}\z/', $code);
            });
            if ($codes) {
                error_log('[Remi Turnstile] Siteverify: ' . implode(', ', $codes));
            }
            if (array_intersect(['missing-input-secret', 'invalid-input-secret', 'internal-error'], $codes)) {
                self::unavailable();
            }
            if (in_array('timeout-or-duplicate', $codes, true)) {
                throw new WidgetException(_t('验证已过期或已使用，请重新验证后提交评论。'), 403);
            }
        }

        throw new WidgetException(_t('验证码校验未通过，请重新验证后提交评论。'), 403);
    }

    private static function siteverify(string $secret, string $token): array
    {
        if (!function_exists('curl_init')) {
            self::unavailable();
        }

        $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        if ($curl === false) {
            self::unavailable();
        }

        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $token]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 5,
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

        $result = is_string($body) ? json_decode($body, true) : null;
        if ($status !== 200 || !is_array($result) || !is_bool($result['success'] ?? null)) {
            self::unavailable();
        }

        return $result;
    }

    private static function unavailable(): void
    {
        throw new WidgetException(_t('验证码服务暂时不可用，请稍后重试。'), 503);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
