=== Category Wise Post Widget ===
Contributors: sonamgupta
Tags: category, posts, widget, shortcode, block, gutenberg, latest posts
Requires at least: 5.0
Tested up to: 6.5
Requires PHP: 7.0

Display latest posts from a selected category using a widget, shortcode, or custom Gutenberg block.

== Description ==

**Category Wise Post Widget** is a lightweight plugin that lets you display the latest blog posts from a specific category.

You can use it in:
- Widgets (sidebar or footer)
- Shortcodes inside posts or pages
- Gutenberg block editor

**Key Features:**

- Display recent posts from a selected category
- Choose how many posts to show
- Optional featured images and excerpts
- List or grid layout
- Widget support
- Shortcode support
- Custom block support (Gutenberg)
- Includes basic CSS you can override in your theme

== Installation ==

= From WordPress Admin =

1. Go to **Plugins > Add New**
2. Search for **Category Wise Post Widget**
3. Click **Install**, then **Activate**

= Manual Upload =

1. Upload the plugin to `/wp-content/plugins/category-wise-post-widget`
2. Activate it via **Plugins > Installed Plugins**

= From GitHub (Development Version) =

1. Clone or download the plugin:
git clone https://github.com/your-username/category-wise-post-widget.git
cd category-wise-post-widget

2. Install dependencies and build the block:
npm install
npm run build

3. Copy the folder to `/wp-content/plugins/` and activate in WordPress.

== Usage ==

= 1. Block (Recommended) =

- In the block editor, search: **Latest Posts from Category**
- Add the block to any post or page
- Configure settings (category, number of posts, layout, etc.)

= 2. Widget =

- Go to **Appearance > Widgets**
- Add **Latest Posts from Category** to a sidebar or footer
- Choose category and display settings

= 3. Shortcode =

Use this shortcode anywhere:

[latest_posts_from_category title="Latest Posts From Category" category="1" number="5" show_excerpt="true" show_image="true" layout="grid"]

**Shortcode Attributes:**

- `title` – Title to display
- `category` – Category ID
- `number` – Number of posts (default: 5)
- `show_excerpt` – `true` or `false` (default: false)
- `show_image` – `true` or `false` (default: false)
- `layout` – `list` or `grid` (default: list)

== Changelog ==

= 1.0.0 =
* Initial release with block, widget, and shortcode support.