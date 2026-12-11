# PHASM theme changelog

Theme by IamPhasm. Every change bumps `Version` in `style.css` and `PHASM_VERSION` in `functions.php`.

## 1.11.0 — 2026-12-11
- Added: three page templates, selectable under Page Attributes › Template when editing a page. "PHASM — Contact page" shows your contact details beside a contact form (same inbox and e-mails as the pop-up form). "PHASM — About page" gives a dark intro band, a readable content column and a "Start a conversation" call to action. "PHASM — Full-width page" drops the heading band and sidebar so the content runs the full width — good for landing pages.
- Changed: the front page's About section no longer stretches across the whole width; its heading and text now sit in a tidy, centred two-column block.

## 1.10.0 — 2026-12-11
- Added: a third look, "Ember" — a warmer, more modern style in warm charcoal and amber, with rounded corners, soft-elevated cards and a bold geometric sans. Pick it in Customize › PHASM style.
- Added: hero layout choice in Customize › PHASM front page › Hero. "Text with image" keeps the headline beside one image; "Image carousel" lays the headline over a set of rotating images (add up to five). The carousel auto-rotates with arrows and dots, pauses on hover/focus, and holds still for visitors who prefer reduced motion. The hero is more compact overall.

## 1.9.0 — 2026-12-11
- Added: a second look, "Meridian" — a lighter, minimalist editorial style in warm paper, deep indigo and a serif display face, as a counterpoint to the original dark "Terminal" look. Switch between them in Customize › PHASM style. The look re-colours the whole site (header, bands, buttons, cards, footer) and is remembered per site.
- Added: dropdown menus. When a menu item has child pages below it, hovering (or tabbing to) the parent opens its subpages in a dropdown, with a small caret marking which items have one. Inside the mobile menu the subpages stay listed, indented, under their parent. Works with an assigned menu and with the automatic page menu.

## 1.8.1 — 2026-11-08
- Fixed: the page was held in a centred 1200 px column with empty space on both sides. Header, content, footer and the page/post text column now run the full width of the browser window, keeping only the side padding.

## 1.8.0 — 2026-11-07
- Added: sidebar widget area for pages, blog posts and the blog/category/search lists. Switch it on per type, set its width (200–480 px) and side (left/right) in Customize › PHASM sidebar; add widgets in Appearance › Widgets › Sidebar. It moves below the content on small screens and only shows when it has widgets.

## 1.7.0 — 2026-10-07
- Added: History under the Status box on each message: when it was received, when the copy and notification e-mails went out, every answer sent (or failed), notes added or deleted, and every time it was closed or reopened — with date, time and who did it. Messages from earlier versions get their history rebuilt from what is known.

## 1.6.0 — 2026-10-07
- Added: answer an enquiry from Site inbox. Write the answer on the message and press Send answer; it is e-mailed to the customer from your sender address with the signature ("Best Regards, Phasm" by default) and a quote of their message. Earlier answers are listed on the message. Option to close the enquiry after sending.
- Added: internal notes on each message (Add note), with date and who wrote it. Notes can be deleted and are never sent.
- Added: "Answered" column in the message lists, with the number of answers and notes.
- Added: Signature on answers, in Site inbox › Email settings.

## 1.5.0 — 2026-10-07
- Added: contact form. "Start a conversation" opens it in the middle of the page with the site blurred behind; Name, E-mail, Phone, Message (max 400 characters), Send, Reset and a close button. After sending it shows a thank-you message with the PHASM logo. Links to #contact-form open it from anywhere.
- Added: Site inbox in the admin, with Messages and Closed messages. Close a message with the Closed checkbox on the message, or Close/Reopen in the list. The menu shows how many messages are open.
- Added: Site inbox › Email settings: SMTP server, encryption, optional port, username and password (stored encrypted), sender, notification address and a test e-mail. The customer gets a dated copy of their message.
- Added: spam protection on the form (hidden honeypot field, security token, max 5 messages per 10 minutes per visitor).
- Changed: the divider line is now switched on or off per module in the Modules list.

## 1.4.0 — 2026-10-07
- Added: green divider line above every front page module (on/off in Customize › PHASM front page › Modules).
- Added: colour scheme per module: Light, Grey or Dark (inverted), picked next to each module in the Modules list.
- Changed: a module with nothing to show (no posts, no quotes) leaves no empty band.

## 1.3.1 — 2026-10-07
- Fixed: the About module no longer pulls in the homepage's page content (e.g. a "Sign up" block) by default. New checkbox in Customize › PHASM front page › About to show it.

## 1.3.0 — 2026-10-07
- Added: front page modules (What we do, About, Daily wisdom, Insights, Start a conversation). Turn each on or off and drag them into any order in Customize › PHASM front page › Modules.
- Added: Daily wisdom module. Add quotes with "+ Add quote" (quote and author); one quote is shown per day, in rotation.
- Changed: PHASM front page settings are now a panel with one section per module.

## 1.2.2 — 2026-10-07
- Added: "Show site title next to the logo" checkbox in Customize › Site Identity (off by default).

## 1.2.1 — 2026-10-07
- Added: "Back to top" link in the footer, with smooth scrolling (off when the visitor prefers reduced motion).

## 1.2.0 — 2026-10-07
- Added: auto-updates from GitHub releases (iamphasm/phasm-theme), with a "Check for updates now" link on the Themes screen.
- Added: GitHub Action that builds phasm.zip and publishes a release when a version tag is pushed.

## 1.1.0 — 2026-10-07
- Added: icon picker for the three front-page service boxes (Customize › PHASM front page), 25 built-in outline icons.
- Added: live preview of icon changes in the Customizer.
- Changed: author set to IamPhasm.

## 1.0.0 — 2026-10-07
- First release: front page, blog/archive, single post, page, search and 404 templates.
- Terminal palette (night #0B0F14, signal #00E08A, signal deep #007A4D) on the PHASM monochrome base.
- Customizer settings for hero, services, about, call to action, contact and footer.
