# How It Works

## File map
```
orphan-page-finder.php        Plugin header, constants, boots the core
uninstall.php                 Removes cached scan transients on delete
includes/class-opf-core.php   Menus, scan, CSV export, screens
includes/class-opf-links.php  Pulls internal link paths out of HTML
assets/admin.css              Small admin styling
tests/                        PHPUnit tests (no WordPress needed)
```

## Data flow
1. Admin clicks Scan: a nonce-protected POST goes to `admin-post.php` (`action=opf_scan`).
2. `OPF_Core::scan()` checks `manage_options` and the nonce.
3. Target pages: `get_posts` for published `page` posts, up to `page_limit` (100), ordered by ID.
4. Source content: published posts of all public post types, IDs only, up to `max(500, page_limit * 2)`. For each, `OPF_Links::paths()` extracts internal link paths from `post_content`.
5. Menus: every item of every classic nav menu adds its key.
6. Compare: each target page's permalink, and its plain `/?page_id=N` address, are normalised the same way and checked against the linked set. The front page (`page_on_front`) is skipped.
7. Result saved to transient `opf_results_<user_id>` for one hour; redirect to the results screen.
8. Export reads that same transient and streams a CSV. Cells starting with `=`, `+`, `-` or `@` are prefixed with `'` so spreadsheets do not run them as formulas.

## Link normalisation
`OPF_Links::key()` turns every URL (links, menu items, permalinks) into a key:
- path is URL-decoded, lowercased, trailing slash removed; "/" for the root;
- `#fragment` and unrelated query strings are dropped, but `page_id`, `p` and `pagename` are kept so plain permalinks (`/?page_id=12`) stay distinct;
- `www.example.com` and `example.com` count as the same site; other hosts are ignored;
- `mailto:`, `tel:`, `javascript:` and bare `#anchor` links are ignored.

## Options, hooks, storage
- Options: none.
- Transient: `opf_results_<user_id>` (1 hour).
- Actions used: `admin_menu`, `admin_enqueue_scripts`, `admin_post_opf_scan`, `admin_post_opf_export`.
- Filter used: `plugin_action_links_<basename>` (adds a Settings link).
- The plugin defines no hooks of its own.
- Capability: `manage_options`. Nonces: `opf_scan`, `opf_export`.

## Boot configuration
`OPF_Core::boot()` takes `version`, `page_limit` (default 100) and `basename`.
