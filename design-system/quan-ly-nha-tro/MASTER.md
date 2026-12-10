# Design System Master File

> **LOGIC:** When building a specific page, first check `design-system/quan-ly-nha-tro/pages/[page-name].md`.
> If that file exists, its rules **override** this Master file.
> If not, strictly follow the rules below.

---

**Project:** Quan Ly Nha Tro
**Generated:** 2026-12-10 10:20:56
**Category:** B2B Service
**Token files:** `tokens.json` (W3C Design Tokens Community Group JSON).
**CSS variables:** `tokens.css` (`:root` custom properties).
Token files are master-level only; `--page` overrides do not emit tokens.
**Design Dials:** Variance 3/10 (Centered / Minimal) | Motion 2/10 (Subtle) | Density 8/10 (Dense / Dashboard)

---

## Global Rules

### Color Palette

| Role | Hex | CSS Variable |
|------|-----|--------------|
| Primary | `#0F172A` | `--color-primary` |
| On Primary | `#FFFFFF` | `--color-on-primary` |
| Secondary | `#334155` | `--color-secondary` |
| On Secondary | `#FFFFFF` | `--color-on-secondary` |
| Accent/CTA | `#0369A1` | `--color-accent` |
| On Accent/CTA | `#FFFFFF` | `--color-on-accent` |
| Background | `#F8FAFC` | `--color-background` |
| Foreground | `#020617` | `--color-foreground` |
| Card | `#FFFFFF` | `--color-card` |
| Card Foreground | `#020617` | `--color-card-foreground` |
| Muted | `#E8ECF1` | `--color-muted` |
| Muted Foreground | `#475569` | `--color-muted-foreground` |
| Border | `#E2E8F0` | `--color-border` |
| Destructive | `#DC2626` | `--color-destructive` |
| On Destructive | `#FFFFFF` | `--color-on-destructive` |
| Ring | `#0F172A` | `--color-ring` |

**Implementation Mapping (Laravel / Blade):**
- Token CSS ứng dụng: `public/css/token-giao-dien.css` (đồng bộ từ `design-system/quan-ly-nha-tro/tokens.css` kèm nhóm màu trạng thái semantic và bí danh tương thích cho CSS từng màn hình).
- Stylesheet dùng chung: `public/css/giao-dien-he-thong.css` (được `@import` tại 10 file `public/css/*.css` theo đúng `RULES.md` §2.3, không viết CSS nội tuyến trong Blade).
- Kiểu bảng dữ liệu: chuyển thể từ **Colorlib `css-table-11`** (`ColorlibHQ/html-table-templates`) — nền trắng phẳng, `thead` bỏ nền xám với tiêu đề `#0F172A` đậm gọn, chỉ giữ đường kẻ ngang mảnh `1px solid #E2E8F0` trên từng hàng `tbody`, giữ gọn khoảng đệm dashboard (`13px 12px` / `11px 12px`).
- Phân tách 3 lớp hiển thị trong bảng (`primitive → semantic → component`):
  - **Trạng thái (`.nhan-trang-thai*`):** pill `rounded-full` cao `24px`, nền `#F8FAFC`, viền `#E2E8F0`, chữ `#1E293B` kèm chấm semantic `6px` (`#10B981` thành công, `#0369A1` đang thuê/thông tin, `#0284C7` chờ/sắp thuê, `#D97706` cảnh báo, `#C2410C` sắp trả, `#94A3B8` trung tính; riêng nguy hiểm/chưa thanh toán/chưa ĐK dùng nền `#FEF2F2`, viền `#FECACA`, chữ `#991B1B`, chấm `#DC2626`).
  - **Chip phân loại / tiện nghi (`.the-thong-tin`, `.the-thong-tin-them`):** chip không viền bo `6px` cao `22px`, nền `#F1F5F9`, chữ `#334155` (phụ `#475569`).
  - **Nút thao tác bảng (`.nut-thao-tac*`):** nút ghost bo `6px` cao `28px` (chỉ tô nền khi hover/active); `.nut-thao-tac-chinh` dùng viền `#CBD5E1` và chữ nhấn `#0369A1`; `.nut-thao-tac-xoa` dùng chữ `#B91C1C` hiện nền đỏ nhạt `#FEF2F2` khi hover.
- **Hộp thoại pop-up / Modal (`.hop-thoai-modal`, `.hop-thoai-modal-phu`, `.chuyen-dong-modal`):** nền phủ `rgba(15, 23, 42, 0.45)` (`0.56` cho modal phụ) kèm `backdrop-filter: blur(3px)`, vỏ trắng bo `14px`, viền `rgba(15, 23, 42, 0.08)`, đầu hộp thoại phẳng trắng kèm nút đóng `.nut-dong-modal` chuẩn `32×32px` (icon SVG `16px`, `aria-label="Đóng hộp thoại"`), `role="dialog" aria-modal="true"`, ô nhập nền `#FFFFFF` viền `#CBD5E1` cao `38px`, nút chân modal cao `36px` cách nhau `8px`, và giới hạn form 2 cột rộng (`xl:max-w-6xl`) xuống `920px`.
- Tương thích ngược: giữ nguyên `.agent/skills/hallmark/`, `.hallmark/`, `public/css/hallmark-app.css`, `public/css/tokens.css`, và `public/css/base.css` chưa xóa.

**Color Notes:** Professional navy + blue CTA

### Typography

- **Heading Font:** Inter *(đồng bộ duy nhất 1 font `Inter` cho toàn hệ thống theo yêu cầu, hỗ trợ đầy đủ tiếng Việt từ `google-fonts.csv`)*
- **Body Font:** Inter *(hỗ trợ `tabular-nums` rõ nét cho tiền tệ VND và chỉ số điện/nước; nguồn xác thực: `google-fonts.csv`, subset `vietnamese`)*
- **Mood:** dashboard, data, minimalist, swiss, b2b, vietnamese-ready
- **Google Fonts:** [Inter](https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap)

**CSS Import:**
```css
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
```

### Spacing Variables

*Density: 8/10 — Dense / Dashboard*

| Token | Value | Usage |
|-------|-------|-------|
| `--space-xs` | `2px` / `0.125rem` | Tight gaps |
| `--space-sm` | `4px` / `0.25rem` | Icon gaps, inline spacing |
| `--space-md` | `8px` / `0.5rem` | Standard padding |
| `--space-lg` | `12px` / `0.75rem` | Section padding |
| `--space-xl` | `16px` / `1rem` | Large gaps |
| `--space-2xl` | `24px` / `1.5rem` | Section margins |
| `--space-3xl` | `32px` / `2rem` | Hero padding |

### Shadow Depths

| Level | Value | Usage |
|-------|-------|-------|
| `--shadow-sm` | `0 1px 2px rgba(0,0,0,0.05)` | Subtle lift |
| `--shadow-md` | `0 4px 6px rgba(0,0,0,0.1)` | Cards, buttons |
| `--shadow-lg` | `0 10px 15px rgba(0,0,0,0.1)` | Modals, dropdowns |
| `--shadow-xl` | `0 20px 25px rgba(0,0,0,0.15)` | Hero images, featured cards |

---

## Component Specs

### Buttons

```css
/* Primary Button */
.btn-primary {
  background: #0369A1;
  color: #FFFFFF;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}

.btn-primary:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

/* Secondary Button */
.btn-secondary {
  background: transparent;
  color: #0F172A;
  border: 2px solid #0F172A;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}
```

### Cards

```css
.card {
  background: #F8FAFC;
  border-radius: 12px;
  padding: 24px;
  box-shadow: var(--shadow-md);
  transition: all 200ms ease;
  cursor: pointer;
}

.card:hover {
  box-shadow: var(--shadow-lg);
  transform: translateY(-2px);
}
```

### Inputs

```css
.input {
  padding: 12px 16px;
  border: 1px solid #E2E8F0;
  border-radius: 8px;
  font-size: 16px;
  transition: border-color 200ms ease;
}

.input:focus {
  border-color: #0F172A;
  outline: none;
  box-shadow: 0 0 0 3px #0F172A20;
}
```

### Modals

```css
.modal-overlay {
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
}

.modal {
  background: white;
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow-xl);
  max-width: 500px;
  width: 90%;
}
```

---

## Style Guidelines

**Style:** Minimalism & Swiss Style

**Keywords:** Clean, simple, spacious, functional, white space, high contrast, geometric, sans-serif, grid-based, essential

**Best For:** Enterprise apps, dashboards, documentation sites, SaaS platforms, professional tools

**Key Effects:** Subtle hover (200-250ms), smooth transitions, sharp shadows if any, clear type hierarchy, fast loading

### Page Pattern

**Pattern Name:** App Shell (Sidebar + Filterable Data Table + Detail Panel)

- **Conversion Strategy:** Internal application workflow — optimize for scan speed, keyboard navigation, and data density rather than marketing conversion.
- **CTA Placement:** Toolbar action buttons (no marketing hero or trial CTA)
- **Section Order:** Sidebar / Top Navigation > Filter & Search Bar > KPI / Status Strip > Primary Data Table > Detail Panel

---

## Motion

**Scroll Reveal** (Subtle) — Trigger: scroll (viewport enter) | Duration: 300-400ms | Easing: `power1.out`

```js
gsap.from(el, { opacity: 0, y: 12, duration: 0.35, ease: 'power1.out', scrollTrigger: { trigger: el, start: 'top 90%', toggleActions: 'play none none reverse' } });
```

**Framework notes:** Requires the ScrollTrigger plugin registered once via gsap.registerPlugin(ScrollTrigger); Use matchMedia('(prefers-reduced-motion: reduce)') to skip non-essential motion and render the final state immediately

- ✅ Keep the y offset small (8-16px) so it reads as a fade, not a slide
- ❌ Don't reveal below-the-fold content needed for SEO/crawlers as invisible-by-default without a no-JS fallback
- ⚡ toggleActions 'play none none reverse' avoids re-triggering on every scroll direction change

---

## Anti-Patterns (Do NOT Use)

- ❌ Playful design
- ❌ Hidden credentials
- ❌ AI purple/pink gradients

### Additional Forbidden Patterns

- ❌ **Emojis as icons** — Use SVG icons (Heroicons, Lucide, Simple Icons)
- ❌ **Missing cursor:pointer** — All clickable elements must have cursor:pointer
- ❌ **Layout-shifting hovers** — Avoid scale transforms that shift layout
- ❌ **Low contrast text** — Maintain 4.5:1 minimum contrast ratio
- ❌ **Instant state changes** — Always use transitions (150-300ms)
- ❌ **Invisible focus states** — Focus states must be visible for a11y

---

## Pre-Delivery Checklist

Before delivering any UI code, verify:

- [ ] No emojis used as icons (use SVG instead)
- [ ] All icons from consistent icon set (Heroicons/Lucide)
- [ ] `cursor-pointer` on all clickable elements
- [ ] Hover states with smooth transitions (150-300ms)
- [ ] Light mode: text contrast 4.5:1 minimum
- [ ] Focus states visible for keyboard navigation
- [ ] `prefers-reduced-motion` respected
- [ ] Responsive: 375px, 768px, 1024px, 1440px
- [ ] No content hidden behind fixed navbars
- [ ] No horizontal scroll on mobile
