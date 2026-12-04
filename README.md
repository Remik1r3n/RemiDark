# RemiDark Theme

RemiDark 主题是基于 [Pinghsu](https://github.com/chakhsu/pinghsu) 的一款 Typecho 主题，采用了全 AMOLED 的深色设计。

RemiDark 主题希望做到极致的简约——最好比 Pinghsu 再更加简约。同时，也做了很多反映我个人审美的更改。

**当前版本**：`2.0-beta5`

**注意**：本主题以*自用*为主，维护较少。

## 运行环境

| 项目 | 要求 |
| --- | --- |
| Typecho | **1.2.0 或更高** |
| PHP | 7.2 或更高；具体下限以你安装的 Typecho 版本为准 |
| PHP DOM 扩展 | 可选；启用 CDN 图片地址替换时需要，否则自动跳过该替换 |

## 安装与升级

1. 将本目录重命名为 `RemiDark`，上传到 Typecho 的 `usr/themes/`。
2. 在后台「控制台 → 外观」中启用主题，再进入「设置外观」按需配置。
3. 如果启用了代码高亮或 MathJax，请确认站点可以访问 CDN；升级后请刷新一次浏览器缓存。

## 评论人机验证

Remi Turnstile 随主题放在本仓库中。主题安装到 `usr/themes/RemiDark/` 后，推荐在 Typecho 根目录执行以下命令，让插件随主题一起更新。

```sh
ln -s ../themes/RemiDark/plugin-remi-turnstile usr/plugins/RemiTurnstile
```

1. 在「控制台 → 插件」中启用 Remi Turnstile。插件需要 PHP cURL 扩展。
2. 在插件设置中填写 Cloudflare Turnstile 的 Site Key 和 Secret Key。
3. 在「设置外观」中启用「使用 Remi Turnstile」。

从 `2.0-beta4` 或更早版本升级时，主题会保留原开关状态。请在升级主题后、首次保存「设置外观」前启用插件，首次启用会从旧主题设置读取仍保存的密钥。若已保存新版外观设置，可在插件中重新填写密钥。

## 相比 Pinghsu 的更改

- 完全使用 AMOLED 深色设计，**没有浅色模式支持**，且目前没有计划支持。
- 全局强调色改为 #066EAC 蓝色。
- 增大字体以提升可读性。
- 更改了很多文案。现在文案更加普世、专业。
- 可通过 Remi Turnstile 插件保护评论区。
- 增加萌 ICP 备案支持。
- 更改了其他部分样式以符合个人审美。
- 进行了重写，删除了不合时宜的功能和设置项。
- 其他细节改进。

## 致谢

本项目基于 Chakhsu.Lau 制作的 [Pinghsu](https://github.com/chakhsu/pinghsu)，根据其 MIT 许可证进行修改和分发。

本项目的开发得到了 GitHub Copilot 和 Google Gemini 3 Pro 的帮助。

## 许可证

本项目依据 MIT 许可证开源，详见 [LICENSE.md](LICENSE.md)。

Open sourced under the MIT license.
