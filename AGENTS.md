<!-- LOVABLE:BEGIN -->
> [!IMPORTANT]
> This project is connected to [Lovable](https://lovable.dev). Avoid rewriting
> published git history — force pushing, or rebasing/amending/squashing commits
> that are already pushed — as it rewrites history on Lovable's side and the
> user will likely lose their project history.
>
> Commits you push to the connected branch sync back to Lovable and show up in
> the editor, so keep the branch in a working state.
<!-- LOVABLE:END -->

- The home page renders the original Elementor HTML/CSS/JS verbatim from src/legacy/ — the user requires a pixel-exact match, so edit those files rather than rebuilding in Tailwind.
- The SEO Services page (/service/best-seo-services-in-india/) reuses the contact form and footer by slicing src/legacy/home.html at runtime, so both stay identical to the home page; its own styles live in src/styles/seo-services.css (ss- prefix) and editable copy in src/data/seo-services.ts.
- Shared navigation renders once in the root layout through SiteHeader; legacy homepage markup stays untouched so menu improvements do not rewrite its content.
- SEO-specific visual components live in src/components/seo and consume CDN asset pointers via src/data/seo-assets.ts, keeping brand media separate from editable content.
- The six company pages share PageShell, legacy form/footer extraction and site-pages content; reuse these to preserve original appearance and avoid duplicate forms. Footer link integration runs in the root so legacy source remains unchanged.
- Portfolio media reuses CDN pointers to original homepage mockups; existing testimonial copy is derived from the homepage without stock portrait identities, and unverified endorsements/results must not receive review schema.
- Additional development service pages reuse the shared legacy form with optional heading/description overrides and SEO service styles; scoped content and styles keep unrelated pages unchanged.
- All legacy enquiry forms use one root-level capture handler that posts validated data to public/send-enquiry.php, a send-only PHP mailer for the owner's PHP hosting; nothing is stored, keeping one delivery path.
- The service catalogue owns exact sitemap paths; navigation and contextual industry links use same-origin paths to existing local routes, never external replacements.

- Shared hero tokens in global CSS match the development reference across the legacy homepage and service templates to prevent background drift.
- Contact URL normalization is a pure shared schema transformation; development forms configure their Budget label without changing stored values.
- Dynamic service routes consume topic-specific editorial priorities and FAQs; common platform capabilities and process remain shared to avoid duplicated page implementations.
- Recent Work keeps uploaded full-page design pointers in its own ordered data catalogue and scoped scroll-gallery styles so adding image batches does not alter homepage or service portfolios.
- SEO portfolio records and cards live separately from website designs; preserve source keyword-position associations and label undated source rankings rather than presenting them as live checks.
- The WordPress edition lives in wordpress/: the seoexpertindia theme and demo-importer plugin are generated from captures of this running site by wordpress/tools (capture.py → build.py → package.py, output cached in /mnt/documents/.lovable/wpbuild), so update the React site first and regenerate rather than hand-editing generated theme assets or importer data; converted Elementor containers use the theme's "Original design" layout so the site CSS keeps control.
- WordPress sticky controls render once outside Elementor in the theme footer; global header styles load regardless of imported page metadata, and unusable assigned menus fall back to the default tree so imports cannot hide shared navigation.
