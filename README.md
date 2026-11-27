# Editor Article Lists (`pkg_editorarticlelists`) for Joomla 4, 5 & 6

A lightweight, native frontend editorial package for **Joomla 4, 5, and 6** that gives authors, editors, and publishers dedicated frontend menu views to manage **their own articles** and **all unpublished articles** across the site — complete with automatic "Back to list" navigation on article preview, live ACL/plugin permission checks, and Joomla Workflows support.

---

## 📦 What's Included in the Package?

Installing `pkg_editorarticlelists.zip` automatically installs and enables two tightly integrated extensions:

1. **`com_editorarticlelists` (Frontend Component)** — provides two dedicated menu item types:
   * **User Articles (`userarticles`)**: Lists all active articles created by the currently logged-in user (published and unpublished; archived and trashed articles are excluded).
   * **Unpublished Articles (`unpublished`)**: Lists all unpublished articles (`state = 0`) across the entire website so editors and publishers can quickly review, preview, and publish pending drafts.
2. **`plg_content_editorarticlelists` (Content Plugin)** — automatically enabled upon installation:
   * Displays a Bootstrap **"Back to: `<Menu Item Title>`"** button above and/or below the article when opened from an Editor Article Lists view.
   * Preserves the exact pagination page, items-per-page limit, and column sorting when returning to the list.

---

## ✨ Key Features

* **Clean Frontend Editorial Tables**: Responsive Bootstrap 5 tables with sortable columns (Title, Author, Category, Modified/Created Date, Workflow Stage, Publication Status) and pagination.
* **Smart Return Navigation (`DisplayController::preview`)**: Clicking an article title records the exact originating list URL and menu item title in the user session before redirecting to the clean SEF article preview. The companion content plugin renders a contextual return button only for that specific article and session.
* **Full ACL & `ArticleGuard` Integration**:
  * Respects native Joomla permissions (`core.edit`, `core.edit.own`) and article check-out locks (`checked_out`), displaying lock tooltips with the editor's name and timestamp.
  * Triggers `onContentBeforeDisplay` (`com_content.category`) to dynamically honor third-party restriction plugins such as **[System - ArticleGuard](https://extensions.joomla.org/extension/access-a-security/system-articleguard) — hiding edit links and displaying a clear locked indicator when editing is restricted.
* **Joomla Workflows Support**: Automatically detects if `workflow_enabled` is active in `com_content` and displays color-coded workflow stage badges alongside a sortable Stage column.
* **3-Tier SEF URL Resolution**: Automatically resolves clean SEF URLs for both preview and frontend editing (`task=article.edit`) using the article's category menu item, a fallback `com_content` menu item, or the Home menu item.
* **Multilingual Ready**: Ships with full **English (`en-GB`)** and **Polish (`pl-PL`)** language packs.

---

## 🚀 Installation

1. Download the latest `pkg_editorarticlelists.zip` from the [GitHub Releases](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/releases/latest/download/pkg_editorarticlelists.zip) page.
2. In your Joomla Administrator panel, go to **System → Install → Extensions**.
3. Upload and install `pkg_editorarticlelists.zip`.
4. Both `com_editorarticlelists` and `plg_content_editorarticlelists` are installed automatically, and the return button plugin is enabled out of the box.

---

## ⚙️ Configuration & Best Practices

### 1. Create Frontend Menu Items
1. Navigate to **Menus → [Your Editorial / User Menu] → Add New Menu Item**.
2. Click **Select** next to *Menu Item Type* and expand **Editor Article Lists**.
3. Choose either:
   * **User Articles** — for authors to manage their own submissions.
   * **Unpublished Articles** — for editors/publishers to review pending drafts.
4. Set **Access** to **Registered** (or your custom Author/Editor user group) and save.

### 2. Configure Return Button Position (Optional)
1. Go to **System → Manage → Plugins** and open **Content - Editor Article Lists Return Button** (`plg_content_editorarticlelists`).
2. Under **Button Position**, choose where the return button should appear on the article preview page:
   * **Above and below article** *(default)*
   * **Above article**
   * **Below article**

### 3. Pro Tip: Configuring the Hidden "Orphaned Articles" Menu Item
When an editor previews or edits an article whose category is not assigned to any menu item ("orphaned article"), Joomla needs a `com_content` menu item context to generate a clean SEF URL instead of opening the article mixed with Home page modules.

* The component automatically searches your published `com_content` menu items according to a defined priority order.
* To ensure clean, predictable SEF URLs and clear editorial context, create a dedicated hidden menu item (e.g., **"Orphaned Articles"**) in the same menu where you placed your editorial list(s). Leave all menu item settings at their defaults except the following:
  1. **Details tab**:
     * **Menu Item Type**: *Articles → Category List* (single category)
     * **Choose a Category**: Select any existing published article category or create a new dedicated category for this purpose.
  2. **Link Type tab**:
     * **Display in Menu**: **No** *(hides the item from frontend menus while keeping its SEF route active)*.
  3. **Page Display tab**:
     * **Page Heading**: Enter e.g. `Orphaned Articles`
     * **Show Page Heading**: **Yes** *(optional — displays an informative "Orphaned Articles" heading above the article preview)*.
  4. **Menu Item Ordering**:
     * Place the `Orphaned Articles` menu item immediately after your editorial list menu item(s).
  5. **Breadcrumbs module (recommended)**:
     * In **Content → Site Modules → Breadcrumbs**, exclude the **"Orphaned Articles"** menu item under *Menu Assignment* so the breadcrumb trail does not display the placeholder category name and confuse the editor.

---

## 📁 Repository Structure

```text
joomla-editorarticlelists/
├── com_editorarticlelists/        # Frontend component source files
│   ├── admin/
│   ├── site/
│   └── editorarticlelists.xml
├── plg_content_editorarticlelists/ # Return button content plugin source files
│   ├── language/
│   ├── services/
│   ├── src/
│   └── editorarticlelists.xml
├── language/                      # Package language files (en-GB, pl-PL)
├── LICENSE                        # GNU General Public License v2.0
├── pkg_editorarticlelists.xml     # Main package manifest
├── README.md                      # English documentation
├── README.pl.md                   # Polish documentation
├── script.php                     # Package installer script (auto-enables plugin)
└── update.xml                     # Joomla Update System XML manifest
```

## 📋 Requirements

* **Joomla**: 4.x, 5.x, or 6.x
* **PHP**: 8.1 or higher
* **Database**: MySQL 8.0+ / MariaDB 10.4+ / PostgreSQL 12+

---

## 📄 License

This project is licensed under the **GNU General Public License v2.0 or later** — see the [LICENSE](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/blob/main/LICENSE).

Copyright (C) 2026 **Marek Gajdziński**. All rights reserved.
