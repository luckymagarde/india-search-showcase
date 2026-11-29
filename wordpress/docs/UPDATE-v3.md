# v3 update: missing navigation and sticky controls

1. Take a backup of the existing WordPress site.
2. Appearance → Themes → Add New → Upload Theme: upload the v3 theme ZIP and choose **Replace current with uploaded**. Keep SEO Expert India active.
3. Plugins → Add New → Upload Plugin: upload the v3 importer ZIP and choose **Replace current with uploaded**. Activate it.
4. Clear the hosting/cache plugin cache and Elementor → Tools → Clear Files & Data (or Regenerate CSS & Data).
5. Check Home, About, Contact and a service page. The theme update supplies global sticky controls and a default navigation fallback immediately; reimport is not required for that repair.
6. If the imported WordPress menu is still malformed, run SEO Expert India → Import Demo once to rebuild its menu. **Back up first: reimport updates the demo pages and can replace edits made to them.** Alternatively select the primary menu in Appearance → Menus → Manage Locations.

The updated importer accepts tuple and named menu records and refuses to assign an empty menu. Assigned orphan-only menus fall back to the original eight main links and 29 service destinations. Shared header CSS no longer depends on page metadata. Sticky WhatsApp and Challenge controls render outside Elementor on every theme page; old embedded copies are removed in the browser. The source Challenge copy is unchanged.

Verification for this update: isolated PHP regression tests, PHP syntax checks, archive integrity and source data checks. The customer's production WordPress/Elementor Pro installation and real hosting behaviour have not been retested here. No new claim about mail delivery or performance is made.