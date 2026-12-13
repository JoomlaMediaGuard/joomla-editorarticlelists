# Editor Article Lists (`pkg_editorarticlelists`) for Joomla 5 & 6

A frontend editorial extension bundle for **Joomla 5, and 6** that lets writers and editors review their own work and sitewide unpublished drafts in clean tables, inspect full editorial metadata in a dedicated preview before publishing, and return smoothly to their filtered list view.

---

## Package Contents

The installation package (`pkg_editorarticlelists.zip`) installs and updates two extensions together:

1. **Component (`com_editorarticlelists`)** — provides two frontend menu item views and a dedicated editorial preview view:
   * **Unpublished** — displays unpublished, scheduled, and expired articles across the site (or selected categories) for editors and publishers.
   * **Your Articles** — displays all articles created by the currently logged-in user regardless of their publication state.
   * **Editorial Article Preview (`preview`)** — a built-in frontend preview view that renders any article (including unpublished, scheduled, expired, or uncategorized drafts) with full editorial metadata, custom fields, tags, links, edit/lock status, and return navigation.
2. **Content Plugin (`plg_content_editorarticlelists`)** — automatically injects a **Return to list** button when navigating from an editorial list to an article and preserves active list filters, search terms, sorting, and pagination.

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

1. Download the latest `pkg_editorarticlelists.zip` package from [GitHub Releases](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/releases/latest/download/pkg_editorarticlelists.zip).
2. In your Joomla Administrator panel, go to **System → Install → Extensions**.
3. Upload and install `pkg_editorarticlelists.zip`.
4. Both `com_editorarticlelists` and `plg_content_editorarticlelists` are installed automatically, and the return button plugin is enabled out of the box.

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
1. Go to **System → Manage → Plugins** and open **Content - Editor Article Lists Return Button** (`plg_content_editorarticlelists`).
2. In the **Button Position** field, select where the button should appear in the article view:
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

### Return Button Plugin Settings
![Plugin Settings](docs/images/administration.png)
*Configure where the automatic "Back to list" button appears (above, below, or both) with built-in inline help descriptions.*

---

## 📁 Repository Structure

```text
joomla-editorarticlelists/
├── com_editorarticlelists/                 # Component source files
│   ├── admin/
│   │   ├── language/                       # Admin language files (en-GB, pl-PL)
│   │   └── services/
│   │       └── provider.php                # DI service provider
│   ├── site/
│   │   ├── language/                       # Frontend language files (en-GB, pl-PL)
│   │   ├── src/
│   │   │   ├── Controller/
│   │   │   │   └── DisplayController.php   # Main frontend view controller
│   │   │   ├── Service/
│   │   │   │   └── Router.php              # SEF URL router
│   │   │   └── View/
│   │   │       ├── Preview/
│   │   │       │   └── HtmlView.php        # Editorial article preview view
│   │   │       ├── Unpublished/
│   │   │       │   └── HtmlView.php        # Sitewide unpublished articles view
│   │   │       └── Yourarticles/
│   │   │           └── HtmlView.php        # Author's own articles view
│   │   └── tmpl/
│   │       ├── preview/
│   │       │   └── default.php             # Dedicated editorial preview layout
│   │       ├── unpublished/
│   │       │   ├── default.php             # Unpublished articles table layout
│   │       │   └── default.xml             # Menu item definition
│   │       └── yourarticles/
│   │           ├── default.php             # Author's articles table layout
│   │           └── default.xml             # Menu item definition
│   └── editorarticlelists.xml              # Component manifest
├── plg_content_editorarticlelists/         # Return button content plugin source files
│   ├── language/                           # Plugin language files (en-GB, pl-PL)
│   ├── services/
│   │   └── provider.php                    # DI service provider
│   ├── src/
│   │   └── Extension/
│   │       └── Editorarticlelists.php      # Content plugin event subscriber
│   └── editorarticlelists.xml              # Plugin manifest
├── language/                               # Package language files (en-GB, pl-PL)
├── packages/                               # Sub-extension ZIP archives bundled in release
│   ├── com_editorarticlelists.zip
│   └── plg_content_editorarticlelists.zip
├── LICENSE                                 # GNU General Public License v2.0
├── pkg_editorarticlelists.xml                # Main package manifest
├── README.md                               # English documentation
├── README.pl.md                            # Polish documentation
├── script.php                              # Package installer script (auto-enables plugin)
└── update.xml                              # Joomla Update System XML manifest
```

---

## Changelog

### v1.0.1 (December 2026)
* **New:** Added dedicated frontend **Editorial Article Preview** view (`preview`) so authors and editors can preview unpublished, scheduled, expired, and uncategorized articles without needing hidden menu items.
* **New:** Added the **Editorial Details** card in preview mode showing category status, access level, workflow stage, author, all lifecycle dates, hits, featured status, editorial note (`note`), custom fields, tags, and article links.
* **New:** Added **Checked Out** lock indicator with user name and timestamp tooltip when an editable article is locked by another editor.
* **Improved:** Upgraded publication status icons to 4 distinct states (**Unpublished**, **Pending** with `publish_up` date, **Published**, and **Expired** with `publish_down` date).
* **Improved:** Aligned the **Edit** / **Checked Out** control neatly alongside status badges under the article title.
* **Fixed:** Resolved the extension manager warning notice in the content plugin (`plg_content_editorarticlelists`) manifest/metadata.

### v1.0.0
* Initial release of `pkg_editorarticlelists` (`com_editorarticlelists` + `plg_content_editorarticlelists`).

---

## License

Licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`).
