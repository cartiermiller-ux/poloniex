# poloniex.cc 模拟加密交易所（学习用）

基于 ThinkPHP 3.x 的加密货币交易所源码，包含 PC 前台、手机端（Mobile / wap）、管理后台、代理（Agent）等模块，并附带 MySQL 数据库备份与部署说明。代码仅用于学习与技术研究。

## 目录结构

| 路径 | 说明 |
| --- | --- |
| `Application/` | 业务代码，模块：`Admin`（后台）、`Agent`（代理）、`Common`（公共）、`Home`（PC 前台）、`Mobile`（手机端） |
| `ThinkPHP/` | ThinkPHP 框架 |
| `Public/` | PC 端静态资源 |
| `wap/` | 手机端页面 |
| `Upload/` | 用户上传文件（演示数据） |
| `Runtime/` | 运行时缓存与日志 |
| `Database/` | 数据库备份目录（应用运行时生成） |
| `UPUPWAPP/` | 随包附带的辅助程序/安装包 |
| `index.php` | 入口文件（数据库等常量配置在这里） |
| `z_ayym_cc_2024-07-28_12-54-34_mysql_data_MVHuA.sql.zip` | MySQL 数据库备份（解压后为 `.sql`，表前缀 `tw_`） |
| `交易所教程.txt` | 原版部署说明 |

## 部署参考（原教程）

- 测试环境：Linux（CentOS 7.6）、宝塔面板、Nginx、PHP 5.6、MySQL 5.6
- 伪静态：thinkPHP 规则；开启 SSL 证书
- 站点运行目录为项目根目录（入口 `index.php`，原教程表述为「根目录 public」）
- 修改 `index.php` 中的数据库配置（`DB_HOST`、`DB_NAME`、`DB_USER`、`DB_PWD`、`DB_PORT`）
- 导入 SQL 备份，后台地址 `/admin.html`，默认账号 `admin` / `123456`
- 前台演示账号 `bit-z8.com` / `123456`

## 注意

- `index.php` 中的数据库账号密码、`MSCODE`、`BBAPIKEY` 等均为演示默认值，正式部署前请全部更换。
- 仓库内含 `Runtime/` 日志与 `Upload/` 演示图片，可按需清理。
- 本项目为模拟盘/学习用途，不构成任何投资建议，请勿用于非法用途；二次分发请遵守原作者的许可要求。
