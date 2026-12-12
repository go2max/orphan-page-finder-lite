# Changelog

## 1.1.1
- Fix: links to `www.` vs non-`www.` hosts are now recognised (previously reported as orphans).
- Fix: sites on plain permalinks (`/?page_id=N`) no longer collapse every page to "/"; `?page_id=N` links count too.
- Fix: percent-encoded (non-ASCII) slugs match links that use the raw characters.
- Fix: `mailto:`, `tel:`, `javascript:` and bare `#anchor` links are no longer treated as internal paths.
- Fix: menu items pointing to other sites no longer mark local pages as linked.
- Security: CSV export neutralises formula-like cells (CSV injection).
- Results screen shows how many pages were checked and warns when a scan cap was reached.
- Tests moved to PHPUnit; GitHub Actions CI on PHP 7.4, 8.1 and 8.3.

## 1.1.0
- Settings/About screen and a Settings link on the Plugins list.
- Guarded, non-destructive uninstall routine.
- Documentation set and an automated test for link extraction.
- Standalone plugin layout (single plugin folder).

## 1.0.0
- Initial read-only link audit and CSV export.
