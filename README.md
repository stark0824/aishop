# 商城 Web 服务

本项目是一个使用 ThinkPHP 6.0 框架开发的电商商城系统后端服务，提供商品管理、订单流程、购物车、会员体系、营销工具等完整电商功能。后端 API 采用 RESTful 设计，可搭配任意前端（如 Vue3、UniApp 等）小程序商城。

## 技术栈
 - 后端框架：ThinkPHP 6.0（LTS）
 - 编程语言：PHP 7.4+ 
 - 数据库：MySQL 5.7+
 - 缓存/队列：Redis 6.0
 - 其他组件：Composer、JWT（用户认证）

## 项目目录
```bash
.
├── app # 应用目录
│   ├── admin # 后台管理
│   ├── command # 命令
│   ├── common # 公共目录
│   └── web # 前台
├── composer.json # 依赖包管理
├── composer.lock # 锁定依赖包版本
├── config # 配置文件
├── extend # 扩展目录
├── LICENSE.txt # 许可协议
├── public # 静态资源
├── README.md # 项目说明
├── route # 路由
├── think # 框架入口
└── vendor # 第三方依赖包
```