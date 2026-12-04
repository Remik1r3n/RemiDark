# RemiDark Theme

RemiDark 主题是基于 [Pinghsu](https://github.com/chakhsu/pinghsu) 的一款 Typecho 主题，采用了全 AMOLED 的深色设计。

RemiDark 主题希望做到极致的简约——最好比 Pinghsu 再更加简约。同时，也做了很多反映我个人审美的更改。

**当前版本**：`2.0-beta3`

**注意**：本主题以*自用*为主，维护较少。

## 运行环境

| 项目 | 要求 |
| --- | --- |
| Typecho | **1.2.0 或更高**（主题使用了 1.2 起提供的 `Typecho\Plugin`、`Widget\Feedback` 等命名空间类） |
| PHP | 7.2 或更高；具体下限以你安装的 Typecho 版本为准 |
| PHP cURL 扩展 | 仅在启用 Cloudflare Turnstile 时必需 |
| PHP DOM 扩展 | 可选；启用 CDN 图片地址替换时需要，否则自动跳过该替换 |
| 浏览器 | 支持 ES2020 的现代浏览器；不提供 IE 兼容 |

代码高亮、MathJax 和 Turnstile 的脚本通过 jsDelivr / Cloudflare CDN 加载，站点需能访问这些域名。

## 安装与升级

1. 将本目录重命名为 `RemiDark`，上传到 Typecho 的 `usr/themes/`。
2. 在后台「控制台 → 外观」中启用主题，再进入「设置外观」按需配置。
3. 如果启用了代码高亮、MathJax 或文章目录，请确认站点可以访问 CDN 并刷新一次浏览器缓存。
4. 静态资源 URL 带有 `?v=` 版本号，升级后无需手动清理浏览器缓存。

### 从 1.6.2_R1.x 升级的注意事项

本版本是一次较大的重写，存在以下**破坏性变更**，升级前请确认：

- **移除了以下外观设置项**：PJAX 无刷新加载、DNS 预解析、HTML 代码压缩、移动端点击延迟消除、导航栏显示分类。相关的 InstantClick 脚本、进度条样式与遗留图片已一并删除。
- 主题**不再覆盖** Typecho 的「评论最大嵌套层数」与「归档每页文章数」。升级后请在「设置 → 评论」和「设置 → 阅读」中按需要调整（三栏首页建议每页 12 篇）。
- 文章色块与图标不再随机生成，改为按 `cid` 稳定计算，避免每次刷新都变化。仍可用自定义字段覆盖。
- 文章内缩略图、社交链接、备案号等输出统一做了 HTML 转义与 URL 白名单校验；只接受 `http` / `https` / 协议相对 URL，以及本主题明确允许的相对路径。
- 评论区的 Cloudflare Turnstile 改为服务端严格校验（`success` 与 `action=comment` 均需通过），请确认后台已同时填写 Site Key 与 Secret Key。

## 相比 Pinghsu 的更改

- 完全使用 AMOLED 深色设计，**没有浅色模式支持**，且目前没有计划支持。
- 全局强调色改为 #066EAC 蓝色。
- 增大字体以提升可读性。
- 更改了很多文案。现在文案更加普世、专业。
- 增加评论区的 Cloudflare Turnstile 支持。
- 增加萌 ICP 备案支持。
- 更改了其他部分样式以符合个人审美。
- 部分古老代码的重写。

## 常用外观设置

| 设置 | 说明 |
| --- | --- |
| 首页文章列表布局 | 三栏 / 单栏，默认单栏 |
| 文章自定义色块 | 启用后可用自定义字段 `blue` / `purple` / `green` / `yellow` / `red` / `orange` 指定颜色，未指定时按文章 ID 稳定取色 |
| 文章页显示题图 | 关闭密码保护的文章才显示 |
| 相关文章推荐 | 按标签推荐，最多 6 条 |
| 文章目录 | 由 `js/theme.js` 依据正文 h2–h6 生成，仅在宽屏显示 |
| 代码高亮 / MathJax | 仅在文章页按需从 CDN 加载 |
| Cloudflare Turnstile | 需同时填写 Site Key 与 Secret Key；评论提交时向 Cloudflare 校验令牌 |
| 原图地址 / CDN 加速地址 | 同时填写才会替换正文与缩略图中的图片地址 |

文章图标可通过自定义字段 `book` / `game` / `note` / `chat` / `code` / `image` / `web` / `link` / `design` / `lock` 指定。

## Not By AI 徽章

页脚徽章默认关闭。按 [Not By AI 使用条款](https://notbyai.fyi/license) 确认适用后，从 [官网](https://notbyai.fyi/) 下载徽章并上传到你的站点。在 Typecho 的主题外观设置中启用「显示 Not By AI 徽章」，并填写相对站点根目录的 SVG 或 PNG 路径，例如 `usr/uploads/not-by-ai.svg`。路径仅允许字母、数字、`_`、`-`、`.` 与 `/`，且不能包含 `..`。

## 更新日志

### 2.0-beta3

- 移除首页单栏文章卡片里那条由 `item-meta-hr` + 动态 `bg-*` 色块生成的彩色装饰线（DOM 与 CSS 一并删除，不留隐藏规则或死代码）。

### 2.0-beta2

- **彻底重写 `style.css`**：按 Tokens / Reset / Base / Layout / Components / States / Responsive / Motion 分层；颜色与尺寸统一走 CSS 变量，grid/flex 全面取代 float，响应式收敛到 3 个断点，`!important` 仅保留主题动态色块与 `prefers-reduced-motion`。
- 链接颜色改为 `--link` / `--link-hover` 单一契约：全站 hover 统一为 `#066EAC` 且不加下划线，组件不再直接给 `<a>` 写 `color`。
- 键盘焦点环改为中性灰白，彻底移除反复出现的蓝色 focus 边框。
- 重写全站搜索：顶栏按钮式下拉面板（点击展开、自动聚焦、Escape / 点击外部 / 焦点移出关闭），移动端固定定位；移除 Footer Search 与 `navbar-search` 遗留实现。
- 重新设计搜索框与独立搜索页，移除「搜索本站」小标题。
- 修复评论区：补回 `TypechoComment` 嵌套回复支持、Name/Email/URL 三栏等宽、登录提示与全局 margin 冲突、回复移动时的表单缩进。
- 重写 Cloudflare Turnstile 前后端：显式渲染与状态机、回复移动重绘、bfcache 重置、加载中提示逻辑纠正、间距统一；后端配置不全时放行且不向访客暴露错误码。
- 修复页脚三列缩进与多余空行、主页 Read 按钮、彩色卡片白字；清理 `clearfix` / `flinks` 等历史遗留。
- AMOLED 深色设计与 `#066EAC` 强调色保持不变。

### 2.0-beta1

- 重写 `functions.php`：统一 HTML 转义与 URL 白名单，缩略图改为按自定义字段 → 附件 → 正文图片 → 默认图依次回退，修复 HyperDown 输出的 `</strong></em>` 标签交叉问题。
- 重写页头、页脚与全部模板，改用 Typecho 原生 Widget 获取最新文章与热门标签，移除直接 SQL 查询。
- 前端交互集中到 `js/theme.js`（代码高亮、文章目录、Turnstile 重绘）；MathJax 配置独立为 `js/mathjax-config.js`。
- 新增 Not By AI 页脚徽章、键盘焦点样式、`prefers-reduced-motion` 支持与响应式修正。
- 移除 PJAX / InstantClick、HTML 压缩、DNS 预解析、点击延迟消除及导航栏分类等遗留功能与资源。
- 修复「下一篇」可能列出定时发布文章的问题，并统一相邻文章链接的转义与 `rel` 标注。

## 致谢

本项目基于 Chakhsu.Lau 制作的 [Pinghsu](https://github.com/chakhsu/pinghsu)，根据其 MIT 许可证进行修改和分发。

本项目的开发得到了 GitHub Copilot 和 Google Gemini 3 Pro 的帮助。

## 许可证

本项目依据 MIT 许可证开源，详见 [LICENSE.md](LICENSE.md)。

Open sourced under the MIT license.
