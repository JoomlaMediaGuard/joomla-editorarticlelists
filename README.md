# Editor Article Lists (com_editorarticlelists) for Joomla 5 & 6

**Language:** English | [Polski](README.pl.md))
A standalone frontend editorial component for **Joomla 5 and 6** that lets writers and editors review their own work and sitewide unpublished drafts in clean tables, inspect full editorial metadata in a dedicated preview before publishing, and return smoothly to their filtered list view.

> **Migrating from v1.0.x Package:** Starting from `v1.1.0`, this extension is distributed as a standalone component (`com_editorarticlelists`). Since **`v1.1.1`**, upgrading or installing the standalone component automatically detaches it from the legacy `pkg_editorarticlelists` package and removes the obsolete content plugin and leftover package records.

---

## Key Features

* **4 Publication Status Indicators with Exact Dates** — clearly distinguishes between:
  * **Unpublished** (`state = 0`)
  * **Pending / Scheduled** (`state = 1` with future `publish_up`, displaying the scheduled publication date)
  * **Published** (`state = 1` currently live)
  * **Expired** (`state = 1` with past `publish_down`, displaying the expiration date)
* **Built-in Editorial Preview View** — opens unpublished, scheduled, expired, or uncategorized articles directly from the list without requiring hidden menu items or triggering 404/403 errors for authors with `core.edit.own`.
* **Editorial Details Card** — displays category (including unpublished category warning), access level, workflow stage, author, creation/modification/publish up/publish down dates, hits, featured flag, editorial note (`note`), custom fields, tags, and article links (`URL A/B/C`).
* **Smart Edit & Checkout Lock Indicator** — shows a direct **Edit** link when the user has permission to edit the article, or a **Checked Out** lock badge with a tooltip showing who checked out the article and when.
* **Filtering, Sorting & Pagination** — filter by status, category, author, or search keyword; sort by columns; and keep exact list state when returning from preview or edit mode.
* **Joomla 5 & 6 Native Architecture** — built with modern Joomla MVC, namespaced PHP 8.1+ classes, Bootstrap 5 markup, and WebAssetManager.
* **Bilingual Support** — includes full English (`en-GB`) and Polish (`pl-PL`) language packs.

---

## Requirements

* **Joomla:** 5.x, or 6.x
* **PHP:** 8.1.0 or newer
* **Database:** MySQL 8.0.13+ / MariaDB 10.4+ / PostgreSQL 12.0+

---

## 🚀 Installation

1. Download the latest `com_editorarticlelists.zip` package from [GitHub Releases](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/releases/latest/download/com_editorarticlelists.zip).
2. In your Joomla Administrator panel, go to **System → Install → Extensions**.
3. Upload and install `com_editorarticlelists.zip`.

---

## ⚙️ Configuration

### 1. Create Frontend Menu Items
1. Go to **Menus → [Your Editorial / User Menu] → Add New Menu Item**.
2. Click **Select** next to *Menu Item Type* and expand the **Editor Article Lists** section.
3. Choose the desired view:
   * **Your Articles** — for authors managing their own texts.
   * **Unpublished** — for editors and publishers reviewing pending articles.
4. Set **Access** to **Registered** (or your custom Authors/Editors group) and save.

### 2. Configure Return Button Position (Optional)
1. Open your **Your Articles** or **Unpublished** menu item in Menus → [Your Menu] and switch to the Preview Settings tab.
2. In the **Return Button Position** field, select where the return button should appear in the editorial article preview:
   * **Above and below article** *(default)*
   * **Above article**
   * **Below article**

---

## 📸 Screenshots

### Your Articles List View
![Your Articles List](docs/images/your-articles-list.png)
*Allows authors to sort and review all of their own articles across the site, complete with status icons for Published, Pending, Unpublished, Expired, Checked Out by another user, and Checked Out by me.*

### Unpublished Articles List View
![Unpublished Articles List](docs/images/unpublished-list.png)
*Allows editors and publishers to sort and review all unpublished drafts across the site. Articles already approved for publication (Published status) that are scheduled for a future date or have already expired are excluded from this list.*

### Editorial Article Preview & Metadata Card
![Editorial Article Preview](docs/images/article-preview.png)
*Inspect unpublished or scheduled drafts directly on the frontend with the full Editorial Details metadata card, custom fields, article links, tags, and inline Edit/Lock controls.*

### Interactive Status & Checkout Tooltips
![Status Tooltips](docs/images/info-on-list.gif)

*Hovering over each publication and checkout icon reveals exact publish-up/publish-down dates and checkout lock details.*

### Menu Item Type Selection
![Menu Item Type Selection](docs/images/admin-articles-editorial-lists.png)
*Menu item type list showing the available views provided by the Editor Article Lists component.*

### Menu Item Details Tab
![Menu Item Details Tab](docs/images/admin-menu-item-details-type.png)
*The Details tab when configuring the Logged-In User Articles - List menu item.*

### Return Button Position Settings
![Return Button Position Settings](docs/images/admin-menu-item-preview-settings.png)
*Configuring the return button position (Above and below article, Above article, or Below article) under the Preview Settings tab of a menu item.*

---

## 📁 Repository Structure

```text

joomla-editorarticlelists/
├── admin/
│   ├── language/
│   │   ├── en-GB/com_editorarticlelists.sys.ini — English menu item types and preview settings labels
│   │   ├── pl-PL/com_editorarticlelists.sys.ini — Polish menu item types and preview settings labels
│   └── services/provider.php — Dependency injection service provider
├── site/
│   ├── language/
│   │   ├── en-GB/ — English frontend language strings (com_editorarticlelists.ini)
│   │   ├── pl-PL/ — Polish frontend language strings (com_editorarticlelists.ini)
│   ├── src/
│   │   ├── Controller/ — Frontend request dispatcher (DisplayController.php)
│   │   ├── Service/ — SEF URL routing service (Router.php)
│   │   ├── View/ — Three view classes (Preview, Unpublished, Yourarticles, each containing HtmlView.php)
│   ├── tmpl/
│   │   ├── preview/ — Editorial preview layout (default.php)
│   │   ├── unpublished/ — Sitewide unpublished list layout (default.php) and menu XML (default.xml)
│   │   ├── yourarticles/ — Author's own articles layout (default.php) and menu XML (default.xml)
├── docs/images/ - Documentation screenshots
├── editorarticlelists.xml — Standalone component manifest
├── LICENSE — GNU General Public License v2.0 or later
├── README.md — English documentation
├── README.pl.md — Polish documentation
├── script.php — Installer script that cleans up legacy v1.0.x package and plugin remnants
└── update.xml — Joomla Update System server manifest

```

---

## Changelog

### v1.1.1 (December 2026)

- **New:** Added an installer script (`script.php`) that automatically unlinks `com_editorarticlelists` from the legacy `pkg_editorarticlelists` package (`package_id = 0`) during upgrades or fresh installs.
- **Improved:** Automated removal of the deprecated `plg_content_editorarticlelists` plugin, legacy package database records, and obsolete package manifest when upgrading from `v1.0.x`.

### v1.1.0 (December 2026)
- **Changed:** Converted the extension from a multi-extension package (pkg_editorarticlelists) into a lightweight standalone component (com_editorarticlelists) with built-in return button rendering.
- **Changed:** Moved the Return Button Position setting (Above and below article, Above article, Below article) directly into each menu item's Preview Settings tab.
- **Removed:** Removed the companion plg_content_editorarticlelists content plugin.

### v1.0.1 (December 2026)
- **New:** Added dedicated frontend **Editorial Article Preview** view (`preview`) so authors and editors can preview unpublished, scheduled, expired, and uncategorized articles without needing hidden menu items.
- **New:** Added the **Editorial Details** card in preview mode showing category status, access level, workflow stage, author, all lifecycle dates, hits, featured status, editorial note (`note`), custom fields, tags, and article links.
- **New:** Added **Checked Out** lock indicator with user name and timestamp tooltip when an editable article is locked by another editor.
- **Improved:** Upgraded publication status icons to 4 distinct states (**Unpublished**, **Pending** with `publish_up` date, **Published**, and **Expired** with `publish_down` date).
- **Improved:** Aligned the **Edit** / **Checked Out** control neatly alongside status badges under the article title.
- **Fixed:** Resolved the extension manager warning notice in the content plugin (`plg_content_editorarticlelists`) manifest/metadata.

### v1.0.0
- Initial release of `pkg_editorarticlelists` (`com_editorarticlelists` + `plg_content_editorarticlelists`).

---

## License

Licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`).
