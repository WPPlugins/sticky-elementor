=== Sticky Elementor ===
Contributors: bhumi239
Tags: elementor, sticky, sticky container, scroll effect, animation
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 7.2
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds sticky behavior and custom design controls to Elementor containers with scroll-based effects, multiple sticky sections, and animation options.

== Description ==

**Sticky Elementor** enhances the power of Elementor by allowing any container to become a sticky section with full design control and animations. This plugin lets you build eye-catching layouts, floating CTAs, sticky headers, and more — without writing code.

### 🌟 Key Features

- Enable sticky scrolling for any Elementor container
- Set custom **top offset**, **padding**, **width**, and **background**
- Apply **rotation effects (X, Y)** on scroll
- Add **animations** when sticky is activated (e.g., fadeIn, slideInDown)
- Sticky trigger support (scroll behavior)
- Multiple sticky containers per page (top, middle, or bottom)
- Full **responsive control** (desktop, tablet, mobile)
- Smooth performance with optimized JS/CSS

Perfect for sticky headers, call-to-action blocks, floating toolbars, or animated sections that activate as users scroll.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` directory.
2. Activate the plugin through the ‘Plugins’ screen in WordPress.
3. Edit any page using Elementor.
4. Select a container → Go to **Advanced tab → Sticky Settings**.
5. Enable sticky and customize position, animation, and design.

== Frequently Asked Questions ==

= Do I need Elementor Pro? =
No, Sticky Elementor works with the free version of Elementor.

= Can I create multiple sticky blocks on one page? =
Yes. Each container can be made sticky independently.

= Will this affect performance? =
No. It is lightweight and optimized with minimal JS/CSS.

= Can I apply entrance animations when it becomes sticky? =
Yes. Choose from various animation effects like fade, slide, zoom, and more.

== Screenshots ==

1. Sticky settings inside the Elementor container advanced tab.
2. Sticky container active on scroll.
3. Multiple sticky containers in action with different offsets and styles.

== Changelog ==

= 1.0.5 =
* Fixed: Admin bar height is now properly included in the sticky offset—ensuring perfect alignment when logged in.
* Improved: Sticky behavior now **fully respects responsive breakpoints** — individual offset, padding, background, and rotation per device (desktop, tablet, mobile).
* Fixed: Removed conflicting reassignments and streamlined **unit logic** for cleaner and more reliable offset calculations.
* Enhanced: **Transform handling** now gracefully resets on scroll-out for a smoother user experience.
* Added: Developer-friendly `console.log()` to trace applied offsets in debug mode.
* Improved: **JS code structure**, readability, and performance for better long-term maintenance.

= 1.0.4 =
* Added **animation support** for sticky containers (fadeIn, slide, zoom).
* Fixed **jerk issue** on scroll activation by calculating correct offset.
* Improved **popover toggle UX** and controls organization.
* Enhanced JS performance and reduced reflows.
* Added button styling controls: background, text, border, radius (optional).
* Added support for **smooth transitions** and additional responsive tweaks.

= 1.0.3 =
* Minor code cleanup and structure improvements.

= 1.0.2 =
* Updated all class/function/constant prefixes to meet WordPress plugin review guidelines.
* Fixed potential class loading issues.
* Minor code cleanup and structure improvements.

= 1.0.1 =
* Added support for multiple sticky containers.
* Improved JavaScript and CSS structure.
* Minor bug fixes and compatibility updates.

== Upgrade Notice ==

= 1.0.4 =
Highly recommended update for animation support, sticky end control, and performance improvements.

== Credits ==

Developed by Bhumi

== License ==

This plugin is licensed under the GPLv2 or later.  
See https://www.gnu.org/licenses/gpl-2.0.html for details.