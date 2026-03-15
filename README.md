# Content - Auto Title via Ajax (Joomla Plugin)

This plugin was created for the Joomla GSoC 2026 test task.

## What it does

- Adds a plugin parameter `prefill_text` (text field).
- Loads in the administrator article form (`com_content.article`).
- On creating a new article, it calls `com_ajax` to get the parameter value.
- Sets the returned value as the article title (only if the title is still empty).

## Plugin structure

This plugin uses Joomla's modern namespaced plugin structure:

- `services/provider.php`
- `src/Extension/Autotitle.php`
- language files in `language/en-GB/`
- admin JavaScript in `media/js/admin-article-prefill.js`

## Installation

1. Create a ZIP from this plugin folder so that `autotitle.xml` is at the ZIP root.
2. In Joomla administrator, go to System -> Extensions -> Install Extensions.
3. Upload the ZIP and install.
4. Enable plugin: `Content - Auto Title via Ajax`.

## Configuration

1. Open plugin settings.
2. Set **Prefill text** to any value, for example: `My Default Title`.
3. Save.

## Test steps

1. Go to Content -> Articles -> New.
2. Confirm the title field is auto-filled with the configured text.
3. Confirm existing articles are not overwritten.
4. Confirm manual typing in title is not overwritten by the script.
