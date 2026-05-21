# Mazayada (مزايدة) — UI/UX Design System & Full Visual Specification

> Professional design prompt for rebuilding the platform with pixel-perfect fidelity.
> Target: Claude / AI design tools / Frontend developers.

---

## 1. Brand Identity

### 1.1 Brand Personality
- **Tone**: Authoritative, trustworthy, modern government platform
- **Feeling**: Professional yet approachable — citizens should feel safe bidding on public assets
- **Visual Language**: Clean, minimal, generous whitespace, subtle gradients, soft shadows

### 1.2 Logo
- **Icon**: Gavel (مطرقة المزاد) inside a rounded square (`rounded-xl`) with gradient background (`primary -> secondary`)
- **Icon color**: Gold/Accent (`#D4AF37`) on green gradient
- **Shadow**: `shadow-lg shadow-primary/20` — soft green glow
- **Text**: "Mazayada" in bold, gradient text (`bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent`)
- **Tracking**: Tight (`tracking-tight`)
- **Size**: Icon `40x40px`, text `text-xl`
- **Hover**: Shadow intensifies to `shadow-primary/40`

### 1.3 Tagline
- AR: "المنصة الوطنية الرقمية للمزايدات في الجزائر"
- EN: "Algeria's National Digital Auction Platform"
- FR: "Plateforme Nationale Numérique d'Encheres en Algerie"

---

## 2. Color System

### 2.1 Core Palette

| Token | Hex | HSL | Usage |
|-------|-----|-----|-------|
| `--color-primary` | `#1B4332` | 150, 42%, 18% | Primary buttons, links, headers, nav active states |
| `--color-secondary` | `#2D6A4F` | 152, 42%, 30% | Gradient endpoints, hover states, secondary buttons |
| `--color-accent` | `#D4AF37` | 44, 64%, 52% | Gold highlights, stats numbers, badges, icons, CTA |
| `--color-background` | `#F8F9FA` | 210, 17%, 98% | Page background |
| `--color-surface` | `#FFFFFF` | 0, 0%, 100% | Cards, modals, inputs |
| `--color-text-primary` | `#081C15` | 150, 55%, 7% | Headings, body text |
| `--color-text-secondary` | `#495057` | 210, 7%, 31% | Descriptions, labels, muted text |

### 2.2 Semantic Colors

| Purpose | Color | Usage |
|---------|-------|-------|
| Success | `green-500` / `green-100` | KYC approved, bid success, registration done |
| Warning | `amber-500` / `amber-100` | KYC pending, auction extended |
| Error | `red-500` / `red-100` | Bid error, login failure, validation errors |
| Info | `blue-500` / `blue-100` | KYC under review, published status |
| Live | `green-500` | Pulsing dot + "Live" badge on active auctions |

### 2.3 Gradient Presets

| Name | Value | Usage |
|------|-------|-------|
| Primary Gradient | `from-primary to-secondary` | Main CTA buttons, price cards |
| Hero Background | `from-primary/5 via-transparent to-accent/5` | Landing page hero section |
| Footer | `from-primary via-primary to-[#143728]` | Footer background |
| Card Hover | `from-gray-50 to-white` | Feature cards, entity cards |
| Gold Gradient | `from-accent to-yellow-500` | Won auctions badge |
| Blue Gradient | `from-blue-500 to-blue-600` | Stats cards (total) |
| Purple Gradient | `from-purple-500 to-purple-600` | Stats cards (bids) |

### 2.4 Opacity & Overlay Patterns

| Pattern | Value | Usage |
|---------|-------|-------|
| Glass header | `bg-white/80 backdrop-blur-xl` | Sticky navbar |
| Glass card | `bg-white/80 backdrop-blur-md border-white/20` | Overlay cards |
| Decorative blobs | `bg-accent/10 rounded-full blur-3xl` | Background decoration |
| Text on dark | `text-white/60` — `text-white/70` | Footer text, CTA descriptions |
| Selection | `selection:bg-accent/30` | Text selection highlight |

---

## 3. Typography

### 3.1 Font Stack

| Script | Font | Weight | Variable |
|--------|------|--------|----------|
| Latin (EN/FR) | Inter | 400, 500, 600, 700 | `--font-inter` |
| Arabic (AR) | Noto Sans Arabic | 400, 500, 600, 700 | `--font-noto-arabic` |

**RTL Rule**: When `dir="rtl"`, body font switches to `'Noto Sans Arabic', sans-serif`

### 3.2 Type Scale

| Element | Class | Size | Weight | Usage |
|---------|-------|------|--------|-------|
| Hero Title | `text-4xl sm:text-5xl lg:text-6xl` | 36-60px | `font-bold` | Landing page hero |
| Page Title | `text-2xl md:text-3xl` | 24-30px | `font-bold` | Page headings |
| Section Title | `text-3xl` | 30px | `font-bold` | Section headings |
| Card Title | `text-lg` — `text-xl` | 18-20px | `font-bold` | Card headings |
| Subtitle | `text-lg` | 18px | normal | Hero description |
| Body | `text-sm` | 14px | normal | General text |
| Label | `text-sm` | 14px | `font-medium` | Form labels |
| Caption | `text-xs` | 12px | `font-semibold` | Badges, status pills |
| Stat Number | `text-4xl lg:text-5xl` | 36-48px | `font-bold` | Statistics display |
| Price Display | `text-3xl` | 30px | `font-bold` | Current auction price |
| Countdown | `text-lg font-mono` | 18px | mono | Timer `HH:MM:SS` |

### 3.3 Line Height & Spacing

| Property | Value | Usage |
|----------|-------|-------|
| `leading-tight` | 1.25 | Hero title |
| `leading-relaxed` | 1.625 | Body text, descriptions |
| Letter spacing | `tracking-tight` | Logo text |

---

## 4. Spacing & Layout

### 4.1 Container

```
max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
```

- Max width: `80rem` (1280px)
- Horizontal padding: `16px` (mobile) -> `24px` (sm) -> `32px` (lg)

### 4.2 Section Spacing

| Section | Padding |
|---------|---------|
| Hero | `py-20` (80px) |
| Features | `py-20` (80px) |
| Stats Bar | `py-16` (64px) |
| Entities | `py-20` (80px) |
| How It Works | `py-20` (80px) |
| CTA | `py-20` (80px) |
| Page Content | `py-8` — `py-12` |
| Footer | `py-16` (64px) |

### 4.3 Grid System

| Layout | Grid | Gap | Usage |
|--------|------|-----|-------|
| Feature Cards | `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4` | `gap-6` | Features section |
| Stats | `grid-cols-2 lg:grid-cols-4` | `gap-8` | Stats bar |
| Entities | `grid-cols-1 sm:grid-cols-2 lg:grid-cols-5` | `gap-4` | Entity cards |
| How It Works | `grid-cols-1 md:grid-cols-4` | `gap-8` | Steps |
| Auction Cards | `grid-cols-1 md:grid-cols-2 lg:grid-cols-3` | `gap-6` | Auction listing |
| Auction Detail | `grid-cols-1 lg:grid-cols-3` | `gap-8` | Detail + bidding panel |
| Dashboard Stats | `grid-cols-1 md:grid-cols-3` | `gap-6` | Stat cards |
| Admin Stats | `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4` | `gap-6` | Admin dashboard |
| Form 2-col | `grid-cols-1 md:grid-cols-2` | `gap-4` — `gap-6` | Forms |
| Form 4-col | `grid-cols-1 md:grid-cols-2 lg:grid-cols-4` | `gap-4` | Pricing fields |

---

## 5. Component Library

### 5.1 Buttons

#### Primary Button (CTA)
```
bg-gradient-to-r from-primary to-secondary text-white
px-5 py-2.5 — px-8 py-4  (size varies)
rounded-xl
text-sm font-semibold
hover:shadow-lg hover:shadow-primary/25
transition-all
active:scale-95
```

#### Accent Button (Gold CTA)
```
bg-accent text-primary
px-8 py-4
rounded-xl
font-bold text-lg
hover:brightness-110
shadow-lg shadow-accent/30
active:scale-95
```

#### Danger Button
```
bg-red-100 text-red-700
px-3 py-1.5
rounded-lg
text-xs font-semibold
hover:bg-red-200
```

#### Success Button
```
bg-green-100 text-green-700
px-3 py-1.5
rounded-lg
text-xs font-semibold
hover:bg-green-200
```

#### Ghost Button (Outline)
```
border border-primary text-primary
px-5 py-2.5
rounded-xl
text-sm font-semibold
hover:bg-primary/5
```

#### Icon Button
```
p-2
rounded-lg
hover:bg-gray-100
transition-colors
```

#### Loading State (all buttons)
```
disabled:opacity-50
flex items-center justify-center gap-2
```
Spinner: `w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin`

### 5.2 Input Fields

#### Text Input
```
w-full px-4 py-3 — py-3.5
rounded-xl
border-2 border-gray-200
focus:border-primary
outline-none
transition-colors
bg-gray-50 focus:bg-white
```

#### With Icon (Search)
```
ps-12 pe-4 (icon at start)
-- or --
pe-12 (icon at end, e.g., password toggle)
```

Icon position: `absolute start-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400`

#### Select Dropdown
```
Same as text input +
disabled:opacity-50
```

#### Textarea
```
Same as text input +
resize-none
rows={3-5}
```

#### Number Input
```
Same as text input +
dir="ltr"  (always LTR for numbers)
text-lg font-bold  (for bid amounts)
```

### 5.3 Cards

#### Base Card
```
bg-white
rounded-2xl
border border-gray-100
p-5 — p-6
```

#### Hoverable Card
```
Base Card +
hover:shadow-lg — hover:shadow-xl
hover:shadow-primary/5
hover:border-primary/20
transition-all duration-300
cursor-pointer
group
```

#### Glass Card
```
bg-white/80
backdrop-blur-md
border border-white/20
shadow-xl
rounded-2xl
```

#### Stat Card
```
Hoverable Card +
Icon: w-12 h-12 bg-gradient-to-br {color} rounded-xl
       group-hover:scale-110 transition-transform
Number: text-2xl — text-3xl font-bold
Label: text-sm text-text-secondary
```

#### Auction Card
```
Hoverable Card + overflow-hidden
  Image Area: h-48 bg-gradient-to-br from-primary/10 to-accent/10
    Status Badge: absolute top-3 end-3 {color} text-white text-xs px-3 py-1 rounded-full font-semibold
  Content: p-5
    Title: font-bold text-text-primary group-hover:text-primary line-clamp-2
    Meta: flex items-center gap-1.5 text-sm text-text-secondary
    Footer: flex items-center justify-between pt-3 border-t border-gray-100
      Price: font-bold text-primary
      Arrow: text-primary group-hover:gap-2 transition-all
```

#### Price Card (Auction Detail - Sticky)
```
bg-white rounded-2xl border border-gray-100
shadow-xl shadow-primary/5
p-6
sticky top-24
```
Contains:
- Starting price row
- Current price: `bg-gradient-to-r from-primary to-secondary rounded-xl p-4 text-center`
  - Label: `text-white/70 text-sm`
  - Price: `text-3xl font-bold text-white` with `motion scale` animation on change
- Deposit row
- Quick bid buttons row
- Main bid button

### 5.4 Status Badges

#### Pill Badge
```
px-2.5 — px-3 py-1
rounded-full
text-xs font-semibold
inline-flex items-center gap-1.5
```

| Status | Colors |
|--------|--------|
| ACTIVE | `bg-green-100 text-green-700` |
| PUBLISHED | `bg-blue-100 text-blue-700` |
| EXTENDED | `bg-amber-100 text-amber-700` |
| CLOSED | `bg-gray-100 text-gray-700` |
| DRAFT | `bg-gray-100 text-gray-500` |
| CANCELLED | `bg-red-100 text-red-700` |
| PENDING | `bg-amber-100 text-amber-700` |
| COMPLETE | `bg-blue-100 text-blue-700` |
| SUSPENDED | `bg-red-100 text-red-700` |
| BANNED | `bg-red-100 text-red-700` |
| CITIZEN | `bg-gray-100 text-gray-700` |
| SUPER_ADMIN | `bg-purple-100 text-purple-700` |

#### Live Badge (Auction)
```
bg-green-500 text-white
px-4 py-1.5
rounded-full
text-sm font-semibold
flex items-center gap-2
shadow-lg
```
With pulsing dot: `w-2 h-2 bg-white rounded-full animate-pulse`

#### Countdown Badge (Auction Detail)
```
bg-black/60 text-white
px-4 py-2
rounded-xl
text-lg font-mono
backdrop-blur-sm shadow-lg
```

### 5.5 Alerts & Messages

#### Error Alert
```
flex items-center gap-2
bg-red-50
text-red-600 — text-red-700
px-4 py-3
rounded-xl
text-sm
border border-red-200  (optional)
```
Icon: `AlertCircle w-4 h-4 shrink-0`

#### Success Alert
```
Same structure +
bg-green-50
text-green-700
border border-green-200
```
Icon: `CheckCircle w-4 h-4 shrink-0`

#### Warning Alert
```
bg-amber-50
text-amber-700 — text-amber-800
rounded-2xl p-5
```

#### Info Alert
```
bg-blue-50
text-blue-800
rounded-xl
```

### 5.6 Tables (Admin)

```
bg-white rounded-2xl border border-gray-100 overflow-hidden

<thead>: bg-gray-50 border-b border-gray-100
<th>: text-start px-6 py-3 font-semibold text-text-secondary text-sm
<td>: px-6 py-4 text-sm
<tr>: border-b border-gray-50 hover:bg-gray-50 transition-colors
```

### 5.7 Tabs

```
flex gap-2 overflow-x-auto pb-2

Tab Button (inactive):
  bg-white text-text-secondary
  hover:bg-gray-50
  border border-gray-100
  px-4 py-2.5 rounded-xl
  text-sm font-medium
  whitespace-nowrap

Tab Button (active):
  bg-primary text-white
  shadow-lg shadow-primary/20
  px-4 py-2.5 rounded-xl
  text-sm font-medium
```

With badge: `bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center`

### 5.8 Language Switcher

```
Container: flex items-center gap-1 bg-gray-100 rounded-lg p-0.5

Button (inactive):
  px-2.5 py-1.5 text-xs font-semibold rounded-md
  text-text-secondary hover:text-primary

Button (active):
  px-2.5 py-1.5 text-xs font-semibold rounded-md
  bg-white text-primary shadow-sm
```

### 5.9 Notification Bell

```
relative p-2 rounded-lg hover:bg-gray-100 transition-colors
  Bell Icon: w-5 h-5 text-text-secondary
  Badge: absolute -top-0.5 -end-0.5 w-4 h-4 bg-red-500 text-white text-[10px] rounded-full
```

### 5.10 Loading States

#### Page Spinner
```
min-h-[60vh] flex items-center justify-center
  w-8 h-8 border-3 border-primary/30 border-t-primary rounded-full animate-spin
```

#### Skeleton Cards
```
bg-white rounded-2xl border border-gray-100 p-6 animate-pulse
  div: h-40 bg-gray-100 rounded-xl mb-4
  div: h-5 bg-gray-100 rounded w-3/4 mb-3
  div: h-4 bg-gray-100 rounded w-1/2
```

### 5.11 Empty States

```
text-center py-16 — py-20
  Icon: w-12 — w-20 h-12 — h-20 text-gray-200 — text-gray-300 mx-auto mb-3 — mb-6
  Text: text-text-secondary text-sm — text-lg
  CTA Button (optional): mt-4
```

### 5.12 Photo Gallery (Auction Detail)

```
Container: rounded-3xl h-72 overflow-hidden relative

Navigation Arrows:
  absolute start-3 / end-3 top-1/2 -translate-y-1/2
  bg-black/40 hover:bg-black/60
  text-white w-9 h-9 rounded-full
  backdrop-blur-sm z-10

Dots Indicator:
  absolute bottom-3 left-1/2 -translate-x-1/2
  flex gap-1.5 z-10
  Active dot: bg-white w-5 h-2 rounded-full
  Inactive dot: bg-white/50 w-2 h-2 rounded-full

No Photos Fallback:
  flex flex-col items-center gap-2 text-primary/30
  ImageIcon w-20 h-20
  "No photos" text-sm font-medium
```

### 5.13 Quick Bid Buttons

```
Container: flex gap-2 dir="ltr"

Button:
  flex-1 py-2 px-1
  bg-primary/10 text-primary
  text-xs font-bold
  rounded-xl
  hover:bg-primary/20
  active:scale-95
```

Labels: `+1 000`, `+5 000`, `+10 000`

### 5.14 Bid History List

```
Container: space-y-2 max-h-64 overflow-y-auto

Latest bid (i === 0):
  bg-primary/10 border border-primary/20
  py-2 px-3 rounded-lg text-sm
  Price: font-bold text-primary

Other bids:
  bg-gray-50
  py-2 px-3 rounded-lg text-sm
  Price: font-bold text-text-primary

Animation: motion initial={{ opacity:0, x:-10 }} animate={{ opacity:1, x:0 }}
```

### 5.15 Winner Overlay

```
absolute inset-0 bg-primary/10
flex items-center justify-center
animate-in fade-in zoom-in duration-700 z-20

Inner Card:
  bg-white px-8 py-4 rounded-3xl
  shadow-2xl border-2 border-primary
  text-center

Trophy: text-4xl mb-2 animate-bounce
Text: text-2xl font-bold text-primary
```

### 5.16 Success Screen (Full Page)

```
min-h-[70vh] — min-h-[80vh] flex items-center justify-center px-4 py-12

Card:
  bg-white rounded-3xl shadow-2xl shadow-primary/5
  border border-gray-100 p-10
  max-w-md mx-auto text-center

Icon Circle:
  w-20 h-20 mx-auto bg-green-100 rounded-full
  flex items-center justify-center mb-6
  CheckCircle w-10 h-10 text-green-600

Title: text-2xl font-bold text-text-primary mb-3
Message: text-text-secondary mb-8
CTA: inline-block bg-gradient-to-r from-primary to-secondary text-white px-8 py-3 rounded-xl font-semibold

Animation: motion initial={{ opacity:0, scale:0.9 }} animate={{ opacity:1, scale:1 }}
```

### 5.17 Document Upload Card

```
Container:
  bg-white rounded-2xl border border-gray-100 p-5

Label: text-sm font-semibold text-text-primary mb-3

Upload Zone (empty):
  h-40 border-2 border-dashed border-gray-200
  rounded-xl cursor-pointer
  hover:border-primary hover:bg-primary/5
  flex flex-col items-center justify-center
  Icon: FileImage w-8 h-8 text-gray-300 mb-2
  Text: text-sm text-text-secondary

Preview (has file):
  w-full h-40 object-cover rounded-xl
  Upload indicator: absolute top-2 end-2
    Uploading: spinner in white circle with shadow
    Uploaded: green checkmark in green circle
  Remove: absolute top-2 start-2 w-8 h-8 bg-red-500 rounded-full text-white
```

---

## 6. Animation System

### 6.1 Framer Motion Variants

#### Fade Up (Cards, List Items)
```javascript
fadeUp = {
  hidden: { opacity: 0, y: 30 },
  visible: (i) => ({
    opacity: 1, y: 0,
    transition: { delay: i * 0.1, duration: 0.5, ease: 'easeOut' }
  })
}
// Usage: custom={index} variants={fadeUp} initial="hidden" whileInView="visible" viewport={{ once: true }}
```

#### Hero Elements
```javascript
initial={{ opacity: 0, y: 20 }}
animate={{ opacity: 1, y: 0 }}
transition={{ duration: 0.6, delay: 0.1 * step }}
```

#### Page Entry
```javascript
initial={{ opacity: 0, y: 20 }}
animate={{ opacity: 1, y: 0 }}
transition={{ duration: 0.5 }}
```

#### CTA Section
```javascript
initial={{ opacity: 0, scale: 0.95 }}
whileInView={{ opacity: 1, scale: 1 }}
viewport={{ once: true }}
transition={{ duration: 0.5 }}
```

#### Price Change
```javascript
key={currentPrice}
initial={{ scale: 1.2 }}
animate={{ scale: 1 }}
```

#### Bid Entry
```javascript
initial={{ opacity: 0, x: -10 }}
animate={{ opacity: 1, x: 0 }}
```

#### Alert Enter/Exit
```javascript
<AnimatePresence>
  initial={{ opacity: 0, y: -5 }}
  animate={{ opacity: 1, y: 0 }}
  exit={{ opacity: 0 }}
</AnimatePresence>
```

### 6.2 CSS Transitions

| Property | Duration | Easing | Usage |
|----------|----------|--------|-------|
| `transition-colors` | 150ms | ease | Links, buttons background |
| `transition-all` | 150ms | ease | Buttons, cards |
| `transition-shadow` | 150ms | ease | Logo hover |
| `transition-transform` | 150ms | ease | Icon scale on hover |
| `duration-300` | 300ms | ease | Card hover effects |
| `duration-500` | 500ms | ease | Winner overlay |
| `duration-700` | 700ms | ease | Winner trophy |

### 6.3 CSS Animations

| Animation | Usage |
|-----------|-------|
| `animate-spin` | Loading spinners |
| `animate-pulse` | Live dot, skeleton loading |
| `animate-bounce` | Winner trophy |
| `active:scale-95` | Button press feedback |
| `active:scale-[0.98]` | Large button press feedback |
| `group-hover:scale-110` | Stat card icon zoom |
| `group-hover:gap-2` | Arrow slide on card hover |

---

## 7. RTL (Right-to-Left) Support

### 7.1 Direction Rules

| Language | `dir` | `lang` | Font |
|----------|-------|--------|------|
| Arabic | `rtl` | `ar` | Noto Sans Arabic |
| English | `ltr` | `en` | Inter |
| French | `ltr` | `fr` | Inter |

### 7.2 Logical Properties

| LTR Property | RTL-safe Alternative | Usage |
|--------------|---------------------|-------|
| `left` | `start` | Positioning |
| `right` | `end` | Positioning |
| `pl-` | `ps-` | Padding start |
| `pr-` | `pe-` | Padding end |
| `ml-` | `ms-` | Margin start |
| `mr-` | `me-` | Margin end |
| `text-left` | `text-start` | Text alignment |
| `text-right` | `text-end` | Text alignment |
| `border-l-` | `border-s-` | Border start |
| `rounded-l-` | `rounded-s-` | Border radius start |

### 7.3 RTL-specific Overrides

| Element | Rule |
|---------|------|
| Arrow icons | `rtl:rotate-180` on `ArrowRight`, `ChevronRight` |
| Number inputs | Always `dir="ltr"` |
| NIN input | Always `dir="ltr"` |
| Email input | Always `dir="ltr"` |
| Phone input | Always `dir="ltr"` |
| Quick bid buttons | Container `dir="ltr"` |
| How-it-works connector line | `from-primary/30 to-transparent` (LTR), `from-transparent to-primary/30` (RTL) |

---

## 8. Responsive Breakpoints

### 8.1 Breakpoint Values (Tailwind defaults)

| Prefix | Min-width | Usage |
|--------|-----------|-------|
| (none) | 0px | Mobile-first base |
| `sm:` | 640px | Small tablets |
| `md:` | 768px | Tablets, hide mobile menu |
| `lg:` | 1024px | Desktop |
| `xl:` | 1280px | Large desktop |

### 8.2 Responsive Behaviors

| Component | Mobile | Tablet (md) | Desktop (lg) |
|-----------|--------|-------------|--------------|
| Navigation | Hamburger menu | Full nav visible | Full nav visible |
| Hero title | `text-4xl` | `text-5xl` | `text-6xl` |
| Features grid | 1 column | 2 columns | 4 columns |
| Stats grid | 2 columns | 2 columns | 4 columns |
| Entities grid | 1 column | 2 columns | 5 columns |
| Auction cards | 1 column | 2 columns | 3 columns |
| Auction detail | Stacked | Stacked | 2/3 + 1/3 sidebar |
| Form fields | 1 column | 2 columns | 2-4 columns |
| Admin table | Horizontal scroll | Full table | Full table |
| Dashboard stats | 1 column | 3 columns | 3 columns |
| Footer | 1 column | 4 columns | 4 columns |

### 8.3 Mobile Menu

```
Trigger: md:hidden p-2 rounded-lg hover:bg-gray-100
  Open: Menu icon (hamburger)
  Close: X icon

Drawer:
  md:hidden
  border-t border-gray-100
  bg-white/95 backdrop-blur-xl
  px-4 py-4 space-y-3

Contents:
  - Navigation links (block py-2 text-sm)
  - Language switcher (flex gap-2, border-t)
  - Auth buttons (flex gap-2, border-t)
    - Login: border border-primary text-primary rounded-xl
    - Register: bg-primary text-white rounded-xl
```

---

## 9. Page-by-Page Visual Specification

### 9.1 Landing Page (`/`)

**Hero Section** — `min-h-[85vh]`
- Background: Subtle gradient + two decorative blobs (96x96rem, blurred)
- Content centered, max-w-3xl
- Badge: `bg-accent/10 text-accent px-4 py-2 rounded-full text-sm font-semibold` with Gavel icon
- Title: Largest type, bold, tight leading
- Subtitle: `text-lg text-text-secondary max-w-2xl leading-relaxed`
- Search bar: Input (`rounded-s-2xl border-2`) + Link button (`rounded-e-2xl gradient`)
- Staggered animation: each element 0.1s delay

**Features Section** — White background
- 4 cards in grid
- Each: icon in `w-12 h-12 bg-primary/10 rounded-xl`, title, description
- Hover: `border-primary/20 shadow-xl shadow-primary/5`

**Stats Bar** — Full-width gradient (`from-primary to-secondary`)
- Section title: white, centered
- 4 stats: large number in `text-accent`, label in `text-white/70`

**Entities Section** — White background
- 5 entity cards, centered text
- Icon in `w-14 h-14 bg-accent/10 rounded-xl`
- Hover: `border-accent/30 shadow-lg`

**How It Works** — `bg-gray-50`
- 4 steps with numbered circles (`w-16 h-16 gradient rounded-2xl shadow-lg shadow-primary/20`)
- Connector lines between steps (hidden on mobile)

**CTA Section**
- Large gradient card (`rounded-3xl p-12 md:p-16`)
- Decorative blobs inside
- Title + description + accent button

### 9.2 Login Page (`/login`)

- Centered card, `max-w-md`
- Icon: `w-16 h-16 gradient rounded-2xl shadow-lg` with Fingerprint icon
- Title + subtitle
- Error alert (conditional)
- Form: NIN/email input + password input with show/hide toggle
- Forgot password link
- Submit button (full width, gradient)
- "No account?" + Register link

### 9.3 Register Page (`/register`)

- Centered card, `max-w-lg`
- Icon: Shield
- 7 fields in grid layout:
  - NIN (full width, LTR, maxLength 18, digits only)
  - First name AR + Last name AR (2-col, RTL)
  - Phone + Email (2-col, LTR)
  - Birth date (full width)
  - Password + Confirm password (2-col)
- Submit button
- "Already have account?" + Login link
- Success screen after registration

### 9.4 Dashboard (`/dashboard`)

- Header: Welcome message + email + logout button (red)
- 3 stat cards: Active bids (green), Won (gold), Total (blue)
- 2-column grid:
  - Left: KYC status card with visual indicator
  - Right: Won auctions list with trophy icons
- Quick actions: 2 link cards (Appeals, Live Auctions) with icons and arrows

### 9.5 Auctions List (`/auctions`)

- Header: Title + count + search input
- Grid of auction cards (see 5.3)
- Loading: 6 skeleton cards
- Empty state: Large gavel icon + message

### 9.6 Auction Detail (`/auctions/:id`)

- Back link with arrow
- 2/3 + 1/3 layout (stacked on mobile)
- Left column:
  - Photo gallery with navigation (see 5.12)
  - Live badge / Closed badge / Winner overlay
  - Countdown timer
  - Title + description
  - Meta: location + category + type
  - Bidding rules card
- Right column (sticky):
  - Price card with starting price, current price (animated), deposit
  - If not logged in: Login button
  - If not registered: Register/deposit button
  - If registered: "Registered" badge + bid input + quick bids + place bid button
  - If closed: Winner announcement
  - Bid history list

### 9.7 KYC Page (`/kyc`)

- Back link
- Header: Shield icon + title + subtitle
- Error alert (conditional)
- Step 1: 3 document upload cards (2-col + 1-col)
- Requirements box: `bg-amber-50 rounded-2xl p-5` with bullet list
- Step 2: Personal info form in white card with sections
  - French name (2-col)
  - Father + mother name (2-col)
  - Wilaya + commune (2-col, cascading)
  - Address (full width)
  - Postal code + profession (2-col)
  - Income + RIP (2-col)
- Submit button (full width, large, gradient)

### 9.8 Appeals Page (`/appeals`)

- Back link + header with MessageSquare icon
- 2 tab buttons (My Appeals / New Appeal)
- List tab: Appeal cards with status badges
- New tab: Form with subject input + description textarea + submit button
- Success message after submission

### 9.9 Admin Dashboard (`/admin`)

- Header: Shield icon + title + "New Auction" button + Logout
- 5 tab buttons with icons (stats has no badge, KYC has count badge)
- Stats tab: 4 clickable stat cards
- KYC tab: Table with approve/reject buttons
- Users tab: Table with role/KYC/status badges
- Auctions tab: Table with publish/start/edit/delete action buttons
- Logs tab: Table with action badges and truncated IDs

### 9.10 Create Auction (`/admin/create-auction`)

- Back link + header with Plus icon
- 4 form sections, each in white card:
  1. Titles & Descriptions (Tag icon)
  2. Classification (MapPin icon) — category, wilaya, type, condition, location, units, commerce register
  3. Pricing (DollarSign icon) — 4 number fields
  4. Schedule (Calendar icon) — 2 datetime fields
- Submit button (full width, gradient, Gavel icon)

### 9.11 Reset Password (`/reset-password`)

- Centered card
- Step 1: NIN + email inputs + submit
- Step 2: OTP input + new password + submit

---

## 10. Iconography

### 10.1 Icon Library: Lucide React

All icons are from `lucide-react` with consistent sizing:

| Context | Size | Color |
|---------|------|-------|
| Navigation | `w-5 h-5` | `text-text-secondary` |
| Card icon (small) | `w-5 h-5` — `w-6 h-6` | `text-primary` or `text-white` |
| Card icon (large) | `w-7 h-7` | `text-accent` |
| Stat icon | `w-6 h-6` | `text-white` (on gradient bg) |
| Feature icon | `w-6 h-6` | `text-primary` |
| Placeholder | `w-16 h-16` — `w-20 h-20` | `text-primary/20` or `text-gray-200` |
| Inline | `w-3.5 h-3.5` — `w-4 h-4` | `text-gray-400` or contextual |
| Button inline | `w-5 h-5` | Same as button text |

### 10.2 Icon Usage Map

| Icon | Usage |
|------|-------|
| `Gavel` | Logo, auction placeholder, auction-related buttons |
| `Search` | Search input icon |
| `ShieldCheck` | Transparency feature, KYC |
| `Zap` | Live bidding feature |
| `Scale` | Legal framework feature |
| `Globe` | Trilingual feature |
| `MapPin` | Location display |
| `Clock` | Time, countdown, pending status |
| `Tag` | Category display |
| `ArrowRight` | CTA arrows, navigation |
| `ArrowLeft` | Back navigation |
| `ChevronRight` | List item arrows |
| `ChevronLeft` / `ChevronRight` | Photo gallery navigation |
| `Building2` | Entities (customs) |
| `FileText` | Documents, entities |
| `TrendingUp` | Statistics, entities |
| `Users` | User management |
| `Trophy` | Won auctions |
| `LogOut` | Logout button |
| `AlertTriangle` | Warning, KYC pending |
| `AlertCircle` | Error messages, bidding rules |
| `CheckCircle` | Success messages, verified status |
| `XCircle` | Reject button |
| `Shield` | KYC, security, admin |
| `Bell` | Notifications |
| `Menu` / `X` | Mobile menu toggle |
| `Eye` / `EyeOff` | Password visibility toggle |
| `Fingerprint` | Login page icon |
| `UserPlus` | Register button |
| `LogIn` | Login button |
| `Send` | Submit appeal |
| `MessageSquare` | Appeals |
| `Plus` | Create new |
| `Filter` | Filter controls |
| `History` | Bid history |
| `Loader2` | Loading (with animate-spin) |
| `Camera` | Photo upload |
| `CreditCard` | Document section |
| `Upload` | File upload |
| `FileImage` | Image upload zone |
| `Image` | Photo gallery placeholder |
| `DollarSign` | Pricing section |
| `Calendar` | Schedule section |
| `BarChart3` | Statistics tab |

---

## 11. Accessibility

### 11.1 Focus States
- All interactive elements have visible focus via `focus:border-primary` or `focus:ring-2 focus:ring-primary/20`
- Inputs: `outline-none` + custom `focus:border-primary`

### 11.2 Color Contrast
- Text primary on white: `#081C15` on `#FFFFFF` = ratio ~16:1 (AAA)
- Text secondary on white: `#495057` on `#FFFFFF` = ratio ~7:1 (AAA)
- White on primary: `#FFFFFF` on `#1B4332` = ratio ~10:1 (AAA)
- Accent on primary: `#D4AF37` on `#1B4332` = ratio ~4.5:1 (AA)

### 11.3 Semantic HTML
- `<header>`, `<nav>`, `<main>`, `<footer>` for landmarks
- `<h1>` — `<h3>` for heading hierarchy
- `<label>` for form inputs
- `<table>`, `<thead>`, `<tbody>`, `<tr>`, `<th>`, `<td>` for data tables
- `<button>` for interactive elements (not `<div>`)

### 11.4 Text Selection
- Custom selection color: `selection:bg-accent/30` (gold highlight)

---

## 12. CSS Utility Classes (Custom)

```css
.glass-card {
  bg-white/80 backdrop-blur-md border border-white/20 shadow-xl rounded-2xl;
}

.btn-primary {
  bg-primary text-white px-6 py-3 rounded-lg font-semibold
  hover:bg-secondary transition-all active:scale-95 shadow-lg;
}

.btn-accent {
  bg-accent text-primary px-6 py-3 rounded-lg font-semibold
  hover:brightness-110 transition-all active:scale-95 shadow-lg;
}

.input-field {
  w-full px-4 py-3 rounded-lg border border-gray-300
  focus:border-primary focus:ring-2 focus:ring-primary/20
  outline-none transition-all;
}
```

---

## 13. Background & Decorative Patterns

### 13.1 Body Background
```css
background: linear-gradient(to bottom, transparent, #E9ECEF) #F8F9FA;
```

### 13.2 Decorative Blobs

| Location | Style |
|----------|-------|
| Hero top-right | `absolute top-20 -right-20 w-96 h-96 bg-accent/10 rounded-full blur-3xl` |
| Hero bottom-left | `absolute bottom-20 -left-20 w-96 h-96 bg-primary/10 rounded-full blur-3xl` |
| CTA top-right | `absolute top-0 right-0 w-64 h-64 bg-accent/10 rounded-full blur-3xl` |
| CTA bottom-left | `absolute bottom-0 left-0 w-64 h-64 bg-secondary/20 rounded-full blur-3xl` |

### 13.3 Section Backgrounds

| Section | Background |
|---------|------------|
| Hero | Gradient overlay + blobs |
| Features | `bg-white` |
| Stats | `bg-gradient-to-r from-primary to-secondary` |
| Entities | `bg-white` |
| How It Works | `bg-gray-50` |
| CTA | Transparent (gradient card inside) |
| Footer | `bg-gradient-to-br from-primary via-primary to-[#143728]` |

---

*This document provides every visual detail needed to rebuild the Mazayada platform with pixel-perfect fidelity in any framework or design tool.*
