---
name: SPP Admin Console
colors:
  surface: '#f8fafb'
  surface-dim: '#d8dadb'
  surface-bright: '#f8fafb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f5'
  surface-container: '#eceeef'
  surface-container-high: '#e6e8e9'
  surface-container-highest: '#e1e3e4'
  on-surface: '#191c1d'
  on-surface-variant: '#43474c'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#eff1f2'
  outline: '#74777d'
  outline-variant: '#c3c6cd'
  surface-tint: '#4b6077'
  primary: '#13293d'
  on-primary: '#ffffff'
  primary-container: '#2a3f54'
  on-primary-container: '#95aac3'
  inverse-primary: '#b3c9e3'
  secondary: '#006b58'
  on-secondary: '#ffffff'
  secondary-container: '#6df6d4'
  on-secondary-container: '#00705c'
  tertiary: '#580001'
  on-tertiary: '#ffffff'
  tertiary-container: '#810002'
  on-tertiary-container: '#ff8474'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#cfe5ff'
  primary-fixed-dim: '#b3c9e3'
  on-primary-fixed: '#051d31'
  on-primary-fixed-variant: '#34495e'
  secondary-fixed: '#70f9d7'
  secondary-fixed-dim: '#4fdcbc'
  on-secondary-fixed: '#002019'
  on-secondary-fixed-variant: '#005142'
  tertiary-fixed: '#ffdad5'
  tertiary-fixed-dim: '#ffb4a9'
  on-tertiary-fixed: '#410000'
  on-tertiary-fixed-variant: '#910807'
  background: '#f8fafb'
  on-background: '#191c1d'
  surface-variant: '#e1e3e4'
typography:
  headline-lg:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '700'
    lineHeight: 38px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 18px
  label-bold:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.05em
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
  mono-label:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.02em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  sidebar_width: 240px
  container_max_width: 1440px
  gutter: 1.5rem
  card_padding: 1.25rem
  stack_sm: 0.5rem
  stack_md: 1rem
  stack_lg: 2rem
---

## Brand & Style
The design system is engineered for administrative efficiency and financial clarity within early childhood education management. It balances the legacy of robust administrative dashboards like AdminLTE with a refined, contemporary aesthetic.

The style is **Corporate / Modern**, prioritizing information density without sacrificing legibility. It utilizes a structured, high-contrast interface where data is the hero. By combining a deep institutional navy with a clean, white-space-heavy workspace, the system evokes a sense of reliability, institutional stability, and professional oversight.

## Colors
This design system utilizes a high-contrast functional palette to categorize financial status at a glance.

- **Primary (Deep Navy):** Used for navigation sidebars, headers, and primary institutional actions. It represents the "system" itself.
- **Success (Teal):** Reserved specifically for successful transactions, fully paid statuses, and positive financial balance.
- **Danger (Red):** Used for outstanding debts, overdue payments, and critical alerts.
- **Warning (Orange):** Applied to partial payments, pending verifications, or upcoming deadlines.
- **Backgrounds:** A light grey-blue neutral (#F7F9FA) is used for the main workspace to reduce eye strain and separate the white content cards from the structural frame.

## Typography
Inter is the foundation of this design system, chosen for its exceptional legibility in data-heavy environments. 

- **Headlines:** Use Bold weights with slight negative letter-spacing for a modern, compact look in dashboard summaries.
- **Body:** Standardized at 14px for data tables and forms to allow for high information density without clutter.
- **Labels:** Uppercase bold labels are used for table headers and section dividers to create a clear structural hierarchy.
- **Numbers:** Financial figures should utilize `mono-label` or Medium weights to ensure clarity in transaction lists.

## Layout & Spacing
The layout follows a **Fixed-Fluid hybrid model** typical of modern administration panels.

- **Sidebar:** A fixed 240px vertical navigation bar sits on the left. On mobile, this collapses into a hamburger-triggered overlay.
- **Main Canvas:** A fluid area with a max-width constraint of 1440px to prevent line lengths from becoming unreadable on ultra-wide monitors.
- **Grid:** A 12-column system is used for dashboard widgets. Small widgets span 3 columns, medium span 6, and large data tables span 12.
- **Rhythm:** An 8px (0.5rem) base unit governs all padding and margins. Dashboard cards are separated by a 1.5rem (24px) gutter to provide visual breathing room between distinct data sets.

## Elevation & Depth
This design system uses **Tonal Layers** supplemented by very soft, modern shadows to create a clean, non-distracting hierarchy.

1.  **Level 0 (Background):** The neutral base (#F7F9FA) acts as the foundation.
2.  **Level 1 (Cards/Sidebar):** White surfaces with a 1px border (#E2E8F0). A subtle "Drop Shadow" (0px 2px 4px rgba(0,0,0,0.05)) is applied only to the main content cards to lift them slightly from the background.
3.  **Level 2 (Modals/Dropdowns):** These use a more pronounced shadow (0px 10px 15px rgba(0,0,0,0.1)) to indicate their position at the top of the visual stack.

Interactive elements do not use heavy shadows; instead, they use subtle background-color shifts on hover to maintain a "flat-plus" professional feel.

## Shapes
A **Soft (0.25rem)** roundedness approach is applied across the system to maintain a professional, systematic appearance.

- **Buttons & Inputs:** 0.25rem (4px) corner radius. This conveys precision and fits the "Admin" aesthetic.
- **Dashboard Cards:** 0.5rem (8px) for larger containers to soften the overall layout.
- **Status Badges:** Fully rounded (Pill) to distinguish them from interactive buttons.
- **Sidebar Active States:** A vertical 4px bar on the left edge of the active menu item reinforces the selected state.

## Components
- **Sidebar:** Deep Navy (#2A3F54) background. Icons should be lightened versions of the text color. The active link should have a subtle background highlight and a Teal left-accent border.
- **Cards:** Clean white backgrounds, 1px light border, and a dedicated header area with a "Headline-SM" font. Footer areas of cards are used for "View All" actions.
- **Data Tables:** Zebra-striping is omitted. Use 1px bottom borders for rows. Headers are "Label-Bold" with a light grey background.
- **Status Badges:** Small, pill-shaped tags. Teal (Paid), Red (Unpaid/Debt), Orange (Pending). Text inside should be white and bold for maximum contrast.
- **Buttons:** 
    - *Primary:* Deep Navy with white text.
    - *Success:* Teal with white text (specifically for "Complete Payment").
    - *Ghost:* Transparent with border for secondary actions.
- **Forms:** Input fields use a 1px border. On focus, the border shifts to Teal or Primary Navy with a 2px soft outer glow.
- **Dashboard Widgets:** Use large "Headline-LG" for currency amounts, paired with a small icon in the top right of the card to represent the category (e.g., a "Users" icon for student count).