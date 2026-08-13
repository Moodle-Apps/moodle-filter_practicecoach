# Practice Coach embed filter

A Moodle text filter that embeds the Practice Coach widgets **full width**
in the course main column, instead of the narrow block drawer.

Write any of these tags inside a label, page, section description or any
other filtered text in a course:

- `{pc_generator}` — practice quiz generator widget.
- `{pc_advisor}` — per-category performance and recommendations widget.
- `{pc_ranking}` — anonymised course ranking widget.

The tag is replaced by the same widget the Practice Coach block renders.
If the block plugin is not installed, or the viewing user does not have
the block's `:use` capability, the tag renders as nothing.

## Requirements

- Moodle 4.5 or later.
- The `block_practicecoach` plugin (the widgets live in the block; the
  filter only renders the tags).

## Installation

1. Copy the `practicecoach` folder into `filter/` of your Moodle
   installation (or install the ZIP via *Site administration → Plugins →
   Install plugins*).
2. Visit the notifications page to complete the installation. The filter
   is enabled globally on install (*Site administration → Plugins →
   Filters → Manage filters* to change this).

## Usage

1. Edit a course, add a *Text and media area* (label).
2. Type e.g. `{pc_ranking}` in the content and save.
3. The widget renders full width in the course page and behaves exactly
   like the block version.

## Privacy

This filter stores no personal data. The rendered widgets belong to the
Practice Coach block, which implements the Privacy API.

## License

GNU GPL v3 or later. See the LICENSE file.
