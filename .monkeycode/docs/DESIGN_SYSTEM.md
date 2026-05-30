# 科目一在线考试系统 - UI 设计规范

**项目名称**: 科目一在线考试系统  
**版本**: 1.0  
**更新日期**: 2026-05-28

---

## 设计原则

1. **专业严谨** - 符合驾考严肃性，避免过度娱乐化
2. **清晰易读** - 高对比度，确保各年龄段用户清晰阅读
3. **高效交互** - 减少认知负担，快速完成操作
4. **现代简约** - 使用现代设计语言，避免 AI 生成痕迹

---

## 色彩系统

### 主题色板

| 色彩角色 | 颜色值 | Tailwind 类名 | 使用场景 |
|---------|--------|-------------|---------|
| **主色** | `#1E40AF` | `blue-800` | 导航栏、主按钮、品牌元素 |
| **辅助色** | `#3B82F6` | `blue-500` | 次要按钮、链接、图标 |
| **强调色** | `#F59E0B` | `amber-500` | 警示、重点提示、CTA |
| **成功色** | `#10B981` | `emerald-500` | 答题正确、通过状态 |
| **错误色** | `#EF4444` | `red-500` | 答题错误、警告提示 |
| **背景色** | `#F8FAFC` | `slate-50` | 页面主背景 |
| **卡片背景** | `#FFFFFF` | `white` | 内容卡片、弹窗 |
| **主文字** | `#0F172A` | `slate-900` | 标题、正文 |
| **次要文字** | `#64748B` | `slate-500` | 辅助说明、占位符 |

### 状态色

```
✅ 正确/通过：#10B981 (emerald-500)
❌ 错误/失败：#EF4444 (red-500)
⏳ 进行中：#3B82F6 (blue-500)
⚠️ 警告：#F59E0B (amber-500)
📝 未完成：#94A3B8 (slate-400)
```

---

## 字体系统

### 字体组合

```css
/* Google Fonts 引入 */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap');

/* Tailwind 配置 */
font-family: {
  heading: ['Poppins', 'system-ui', 'sans-serif'],
  body: ['Open Sans', 'system-ui', 'sans-serif']
}
```

### 字体层级

| 层级 | 字号 | 字重 | 行高 | 使用场景 |
|------|------|------|------|---------|
| **H1** | `2.25rem` (36px) | 700 | 1.2 | 页面大标题 |
| **H2** | `1.875rem` (30px) | 600 | 1.3 | 模块标题 |
| **H3** | `1.5rem` (24px) | 600 | 1.4 | 子模块标题 |
| **H4** | `1.25rem` (20px) | 500 | 1.4 | 小组标题 |
| **正文大** | `1.125rem` (18px) | 400 | 1.6 | 主要阅读内容 |
| **正文** | `1rem` (16px) | 400 | 1.6 | 标准正文 |
| **小字** | `0.875rem` (14px) | 400 | 1.5 | 辅助说明 |
| **提示** | `0.75rem` (12px) | 400 | 1.5 | 注释、标签 |

### 响应式字体

```css
/* 移动端适配 */
@media (max-width: 768px) {
  h1 { font-size: 1.75rem; }  /* 28px */
  h2 { font-size: 1.5rem; }   /* 24px */
  h3 { font-size: 1.25rem; }  /* 20px */
  body { font-size: 0.9375rem; } /* 15px */
}
```

---

## 布局系统

### 栅格系统

```
桌面端 (>1024px):  12 列栅格，max-width: 1280px
平板端 (768-1024px): 8 列栅格，左右留白 24px
移动端 (<768px):  4 列栅格，左右留白 16px
```

### 页面结构

```
┌─────────────────────────────────────┐
│           导航栏 (64px)             │
├─────────────────────────────────────┤
│                                     │
│           内容区域                  │
│        (顶部 padding: 32px)         │
│                                     │
│                                     │
├─────────────────────────────────────┤
│     底部栏 (移动端 64px/桌面 48px)   │
└─────────────────────────────────────┘
```

### 间距系统

基于 `8px` 基准单位：

```
--space-1: 8px    (0.5rem)
--space-2: 16px   (1rem)
--space-3: 24px   (1.5rem)
--space-4: 32px   (2rem)
--space-5: 48px   (3rem)
--space-6: 64px   (4rem)
--space-8: 96px   (6rem)
```

---

## 组件规范

### 按钮

#### 主按钮 (Primary Button)
```css
background: #1E40AF;  /* blue-800 */
color: #FFFFFF;
padding: 12px 32px;
border-radius: 8px;
font-weight: 500;
font-size: 16px;
transition: all 0.2s ease;
```

**Hover 状态**: `background: #1E3A8A` (加深 10%)  
**Active 状态**: `transform: scale(0.98)`  
**Disabled 状态**: `opacity: 0.5; cursor: not-allowed`

#### 次要按钮 (Secondary Button)
```css
background: #FFFFFF;
color: #3B82F6;  /* blue-500 */
border: 2px solid #3B82F6;
padding: 10px 30px;
border-radius: 8px;
font-weight: 500;
```

### 卡片

```css
background: #FFFFFF;
border-radius: 12px;
box-shadow: 0 1px 3px rgba(0,0,0,0.1);
padding: 24px;
transition: box-shadow 0.2s ease;
```

**Hover**: `box-shadow: 0 4px 12px rgba(0,0,0,0.15)`

### 输入框

```css
border: 2px solid #E2E8F0;  /* slate-200 */
border-radius: 8px;
padding: 12px 16px;
font-size: 16px;
transition: all 0.2s ease;
```

**Focus**: `border-color: #3B82F6; ring: 2px blue-200`  
**Error**: `border-color: #EF4444;`

### 题目卡片

```css
background: #FFFFFF;
border-left: 4px solid #1E40AF;  /* 未答状态 */
border-radius: 8px;
padding: 24px;
margin: 16px 0;
```

**答题正确**: `border-left-color: #10B981; background: #ECFDF5`  
**答题错误**: `border-left-color: #EF4444; background: #FEF2F2`

---

## 交互规范

### 微交互时长

| 交互类型 | 时长 | 缓动函数 |
|---------|------|---------|
| 按钮 Hover | 200ms | `ease-out` |
| 卡片展开 | 250ms | `ease-in-out` |
| 页面切换 | 300ms | `ease-in-out` |
| 成功动画 | 500ms | `ease-out` |
| 加载旋转 | 1s 循环 | `linear` |

### 触觉反馈

```javascript
// 移动端点击震动反馈
if ('vibrate' in navigator) {
  navigator.vibrate(50);  // 轻触反馈
}
```

---

## 响应式断点

```css
/* 手机竖屏 */
@apply sm:max-w-[375px];

/* 手机横屏/小平板 */
@apply md:max-w-[768px];

/* 平板/小电脑 */
@apply lg:max-w-[1024px];

/* 桌面 */
@apply xl:max-w-[1440px];
```

---

## 图标规范

### 图标库选择

- **主要图标**: [Lucide Icons](https://lucide.dev/) - 一致的 24x24 网格
- **功能图标**: [Heroicons](https://heroicons.com/) - 简洁线条风格

### 使用规范

```
❌ 禁止使用 emoji 作为功能图标
✅ 使用 SVG 格式的矢量图标
✅ 统一尺寸：24x24 (w-6 h-6)
✅ 线条粗细：1.5px
✅ 颜色跟随主题
```

### 常用图标映射

| 功能 | 图标名 | Lucide 路径 |
|------|--------|------------|
| 答题 | `check-circle` | ✅ |
| 错误 | `x-circle` | ❌ |
| 收藏 | `heart` | ❤️ |
| 书本 | `book-open` | 📖 |
| 设置 | `settings` | ⚙️ |
| 用户 | `user` | 👤 |
| 考试 | `clipboard-check` | 📋 |
| 计时 | `timer` | ⏱️ |

---

## 无障碍规范

### 色彩对比度

```
正常文字：最小 4.5:1
大文字 (>18px): 最小 3:1
图标对比度：最小 3:1
```

### 焦点状态

```css
:focus-visible {
  outline: 2px solid #3B82F6;
  outline-offset: 2px;
}
```

### 屏幕阅读器支持

```html
<!-- 图标按钮添加 aria-label -->
<button aria-label="开始考试">
  <i data-lucide="play"></i>
</button>

<!-- 图片添加 alt 文本 -->
<img src="logo.svg" alt="科目一在线考试系统 Logo">
```

---

## 深色模式支持

```css
/* 自动适配系统主题 */
@media (prefers-color-scheme: dark) {
  :root {
    --background: #0F172A;
    --card-bg: #1E293B;
    --text-primary: #F8FAFC;
    --text-secondary: #94A3B8;
  }
}
```

---

## 性能优化

### 图片加载

```html
<!-- 使用 WebP 格式 + 懒加载 -->
<img 
  src="image.webp" 
  loading="lazy" 
  decoding="async"
  alt="描述"
>
```

### 动画优化

```css
/* 使用 transform 和 opacity 提升性能 */
@supports (animation-timing-function: ease-out) {
  .animate {
    transform: translateX(0);
    opacity: 1;
    will-change: transform, opacity;
  }
}
```

---

## 设计检查清单

开发完成后对照检查：

### 视觉质量
- [ ] 所有图标使用 SVG 格式（非 emoji）
- [ ] 按钮和卡片 Hover 有平滑过渡（200-300ms）
- [ ] 浅色模式下文字对比度 ≥ 4.5:1
- [ ] 没有布局跳变（预留异步内容空间）

### 交互体验
- [ ] 所有可点击元素添加 `cursor-pointer`
- [ ] 焦点状态清晰可见（键盘导航）
- [ ] 移动端触摸区域 ≥ 44x44px
- [ ] 加载状态有明确反馈（旋转图标/骨架屏）

### 响应式适配
- [ ] 375px 宽度正常显示（小屏手机）
- [ ] 768px 宽度布局合理（平板）
- [ ] 1024px+ 桌面布局
- [ ] 无横向滚动条

### 无障碍访问
- [ ] 所有图片有 alt 文本
- [ ] 表单输入有关联标签
- [ ] 颜色不是唯一信息载体
- [ ] `prefers-reduced-motion` 被尊重

---

## 参考链接

- [Tailwind CSS 官方文档](https://tailwindcss.com/docs)
- [Lucide Icons 图标库](https://lucide.dev/icons/)
- [WebAIM 对比度检查](https://webaim.org/resources/contrastchecker/)
- [WCAG 2.1 无障碍指南](https://www.w3.org/WAI/WCAG21/quickref/)
