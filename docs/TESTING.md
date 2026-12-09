# Manual test checklist

A hands-on checklist for trying **Orphan Page Finder** on a real WordPress site before you rely on it. The automated tests cover the plugin's logic; this list covers what they can't: activation, the admin screens, saving, exporting and uninstalling.

> Use a throwaway site (LocalWP, Docker, or a staging copy), never a live one. Tick each box as you go and note anything odd.

**Environment:** WordPress ______  PHP ______  Theme ______  Date ______

## 1. Install and activate
- [ ] Copy the plugin folder into `wp-content/plugins/` (or upload the ZIP) and activate it.
- [ ] Activation shows no PHP warnings or notices (turn on `WP_DEBUG` and check `wp-content/debug.log`).
- [ ] The plugin appears in the Plugins list with the right name, version and author.
- [ ] Activating a second time, or alongside other plugins, causes no errors.

## 2. Menu and permissions
- [ ] **Tools → Orphan Pages** and **Orphan Pages Settings** both appear for administrators.
- [ ] Log in as a user *without* the required capability: the screen is hidden and a direct link is refused.

## 3. Main workflow
- [ ] Create two published pages: one linked from a menu or another page, one with no links at all. Run a scan.
- [ ] Only the unlinked page is listed as an orphan.
- [ ] Link the orphan from another page, re-scan, and confirm it disappears.
- [ ] The front page, draft pages and private pages are handled as the docs describe.
- [ ] Settings save and persist after a reload.

## 4. Export
- [ ] Export the results as CSV and open it. Titles with commas or quotes stay in one cell.

## 5. Edge cases
- [ ] With more than 100 pages, the scan stops at the documented cap and says so.
- [ ] Links using `http` vs `https`, trailing slashes, `www`, and `#anchors` are matched sensibly.
- [ ] A page linked only from an external site is still reported as an orphan.

## 6. Uninstall
- [ ] Deactivate, then delete the plugin from the Plugins screen.
- [ ] No errors appear. Plugin options, if any, are removed:
  - [ ] Look for leftover `opf_` entries in `wp_options` and transients.
- [ ] Your own content (posts, pages, media, users) is untouched.

## 7. Accessibility and security quick pass
- [ ] You can reach every control with the keyboard alone, and the focus outline is visible.
- [ ] Every form field has a label, and messages are readable without relying on colour.
- [ ] Forms use nonces: submitting a saved form after logging out is rejected.
- [ ] Odd input (`<script>alert(1)</script>`, very long text, emoji) is shown as plain text, never run.

## Results
| Section | Pass / Fail | Notes |
|---|---|---|
| Install | | |
| Permissions | | |
| Workflow | | |
| Export | | |
| Edge cases | | |
| Uninstall | | |
| Accessibility / security | | |

Found a bug? Open an issue and include your WordPress and PHP versions, the steps, and what you expected.

---
*Written by Maxxed AI. The plugin and these docs are AI-generated, so please check results yourself.*
