# MrPhone — website redesign

A complete, design-led rebuild of **mrphone.co.uk** in plain HTML, Tailwind CSS,
vanilla JavaScript and PHP. No WordPress, no build step, no page builder: drop it
on any PHP host and it runs.

The content, services, store details, reviews and business information mirror the
current site; the design, structure and interactions are new.

---

## Run it locally

Requires PHP 8.1+.

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>. Forms post to `contact-handler.php`, which
validates, emails the relevant shop and writes a backup copy of every enquiry to
`storage/enquiries.log`.

---

## Pages

| URL | Page |
| --- | --- |
| `/index.php` | Home: hero, services, process, about, shop, reviews, FAQs, booking form |
| `/repairs-servicing.php` | Repairs & servicing: device types, phone/laptop repairs, common faults |
| `/mrphone-shop.php` | Store locator: all nine shops with addresses, phones and hours |
| `/store.php?store=reading` | Individual store page (also `union-street`, `neasden`, `east-grinstead`, `watford`, `abingdon`, `rickmansworth`, `hanwell`, `food-wine`) |
| `/mobile-phones.php` | Mobile phones: brands, buying options, stock checks |
| `/wholesale-deals.php` | Wholesale deals: benefits, categories, trade enquiry form |
| `/about-us.php` | About us: story, mission/vision/goal, reviews, complaint form |
| `/contact.php` | Contact: enquiry form, phone list for every store, map |
| `/privacy-policy.php` | Privacy policy (UK GDPR) |

The header menu mirrors the live site — Home, **Our stores** (dropdown with all
nine locations), Repairs & servicing, Mobile phones, Wholesale, About us — plus a
Book a repair button. The same links are repeated in the footer and mobile menu.

---

## Files

```
index.php                 Home page
repairs-servicing.php     Repairs & servicing
mrphone-shop.php          Store locator (all locations)
store.php                 Single store template, driven by ?store=slug
mobile-phones.php         Mobile phones
wholesale-deals.php       Wholesale deals + trade form
about-us.php              About us + complaint form
contact.php               Contact + repair form
privacy-policy.php        Privacy policy
config.php                Site details, all nine stores, content arrays, helpers
contact-handler.php       Validation, CSRF, rate limit, mail + log (all forms)
includes/header.php       <head>, top bar, sticky nav, store dropdown, mobile menu
includes/footer.php       Full site map footer, wordmark, mobile CTA bar
includes/page-hero.php    Shared interior page masthead
includes/cta-band.php     Shared closing call to action
includes/icons.php        Inline SVG icon set (no icon font requests)
assets/css/custom.css     Design tokens, motion, buttons, cards, dropdown, forms
assets/js/main.js         Sticky header, dropdown, mobile menu, reveals, counters,
                          review slider, AJAX forms
storage/                  Enquiry log (web access denied via .htaccess)
```

---

## Make it yours

Almost everything a shop owner would change lives in `config.php`:

| Setting | What it controls |
| --- | --- |
| `$site` | Name, phone, email, address, map, review score, warranty |
| `$stores` | All nine stores: name, slug, area, phone, email, address, hours. Powers the header dropdown, locator, each store page and the form store picker |
| `$nav` | Header navigation |
| `$storeServices`, `$commonIssues` | Repair grids on the repairs and store pages |
| `$services` | The four home-page service cards |
| `$process` | "Four steps" section |
| `$promises`, `$stats` | About blocks and the animated numbers |
| `$shopCategories` | Home-page shop tiles |
| `$testimonials` | Review slider content |
| `$faqs` | Accordion questions |
| `$hours` | Generic opening hours (the footer uses the Reading store) |

### Before launch

1. Confirm every store's address, phone, email and opening hours in `$stores`.
   East Grinstead and Hanwell have no published email address, so their
   enquiries fall back to `$site['email']`.
2. Point the Instagram / Facebook / TikTok links in `includes/footer.php` at the
   real profiles (they currently use `#`).
3. Replace `storage/.htaccess` protection with an equivalent rule if you deploy
   to Nginx, and make `storage/` writable by PHP (`chmod 775 storage`).
4. Confirm `mail()` works on the host, or swap it for SMTP. Enquiries are always
   appended to `storage/enquiries.log` as a safety net.
5. Have the privacy policy checked against how you actually process data — it is
   a solid starting point, not legal advice.

---

## Deploying

Upload the folder to any PHP 8 host (or `public_html` on shared hosting).
`index.php` is the entry point. Keep `storage/` outside the web root or leave the
included `.htaccess` in place so the log cannot be downloaded.

### Tailwind note

The site loads the Tailwind Play CDN for zero-build simplicity, which is ideal
for previewing and for hosts where you cannot run Node. For a production site
with strict performance goals, compile Tailwind instead:

```bash
npm init -y
npm install -D tailwindcss
npx tailwindcss -i ./assets/css/tailwind.src.css -o ./assets/css/tailwind.css --minify
```

Then replace the CDN `<script>` block in `includes/header.php` with
`<link rel="stylesheet" href="assets/css/tailwind.css">` and move the config from
that inline script into `tailwind.config.js`.

### Images

The design is intentionally image-free (CSS gradients, SVG icons and a CSS-built
device mockup), so there are no stock photos or broken remote assets. If you have
shop or workshop photography, add it to `assets/images/` and place it in the shop
tiles or store heroes — each block is self-contained, so swapping the icon block
for an `<img>` is a small, local change.

---

## Accessibility & performance

- Semantic landmarks, skip link, visible focus rings, labelled form fields,
  `aria-expanded` on the store dropdown and mobile menu, live status messages.
- The store dropdown works with mouse, touch, keyboard (Enter/Space, Escape) and
  closes when focus leaves it.
- Honours `prefers-reduced-motion` — animations, counters and slider autoplay
  are disabled for users who ask for less motion.
- No jQuery, no framework, one small CSS file and one small JS file.
- Fonts load from Google Fonts with `preconnect`; swap for self-hosted WOFF2 if
  you need to avoid third-party requests.
