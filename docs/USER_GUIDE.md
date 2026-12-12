# User Guide

## Running a scan
1. Go to **Tools > Orphan Pages**.
2. Click **Scan published pages**.
3. The plugin reads internal links from your published content and from classic navigation menus.
4. Published pages that none of those links point to (other than your front page) are listed as review candidates.

## Reading the results
The table shows the page title (links to the editor), its URL and when it was last modified (GMT). The cached result stays for one hour; run a new scan to refresh.

## Exporting
With findings on screen, click **Export CSV**. You get `orphan-pages-<timestamp>.csv` with columns Page ID, Title, URL, Modified GMT.

## What to do with a candidate
- Add a link from a relevant page or menu.
- Merge or redirect it if it duplicates something.
- Unpublish it if it is truly obsolete.
Always check manually first; the plugin only suggests.

## Settings and About
**Tools > Orphan Pages Settings** shows the plugin version and the per-run scan limit (100 published pages).

## Limits
Each run checks up to 100 published pages and reads links from up to 500 published items. This keeps scans light. When a cap is reached, the results screen shows a warning.
