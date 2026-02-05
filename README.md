# ACF Features Section Block

WordPress plugin that adds a Gutenberg block “Features / Services”, built with Advanced Custom Fields (ACF) Blocks. The block renders a section with an optional title/description and a grid of repeater items (icon, title, text).

## Requirements

- WordPress with the Block Editor (recommended WP 6+)
- Advanced Custom Fields (ACF) with `acf_register_block_type` support (ACF Blocks)

## Installation

1. Copy the `acf-features-section` folder into `wp-content/plugins/`.
2. Activate the plugin in Admin → Plugins.
3. The ACF field group JSON is in `acf-json/`. If it does not load automatically, go to ACF → Tools → **Sync** and sync “Features Section (Block)”.

## Usage

In the editor, add the “Features / Services” block (category “Design”). Fields:

- **Title** (`section_title`)
- **Description** (`section_description`)
- **Variant** (`variant`): `default` | `highlighted`
- **Columns** (`columns`): `2` | `3` | `4`
- **Features** (`features`) – repeater:
  - **Title** (`feature_title`)
  - **Text** (`feature_text`)
  - **Icon** (`feature_icon`) – image

Block supports:

- **Align** (wide/full depending on theme)
- **Anchor** (HTML `id`)

## Output (HTML/CSS)

Render template: `blocks/features/render.php`

CSS is enqueued for the block only: `blocks/features/style.css`

Wrapper classes:

- `afs-features`
- `afs-features--variant-{variant}` (e.g. `afs-features--variant-highlighted`)
- `afs-features--cols-{columns}` (e.g. `afs-features--cols-3`)

## Structure

- `acf-features-section.php`: registers all blocks found in `blocks/*/block.php` on `acf/init`
- `blocks/features/block.php`: block settings (title, icon, render template, style)
- `blocks/features/render.php`: frontend render
- `acf-json/`: ACF field group JSON

