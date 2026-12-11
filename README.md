# ZORIKO.IN™ — Gifting & Manufacturing Catalogue

An enquiry-only B2B product catalogue built on WordPress. No page builder, no WooCommerce, no ACF, no jQuery. The content model, enquiries, SEO and performance live in a custom `b2b-catalog` plugin; the front end is a custom classic theme, `b2b-lite`.

The demo catalogue is branded as **ZORIKO.IN™ — Gifting & Manufacturing**, a Mumbai-based corporate gifting and manufacturing supplier, with **8 categories**, **16 products**, **4 pages** and **32 generated product images** (JPEG + WebP, plus square thumbnails).

---

## 1. Site access

| Item | Value |
| --- | --- |
| Public URL | <http://localhost:8080> |
| Admin URL | <http://localhost:8080/wp-admin/> |
| Username | `admin` |
| Password | <your-admin-password> |
| WordPress | 7.2 |
| PHP | 8.2.29 (`C:\php-8.2.29\php.exe`) |
| Database | MariaDB 10.4 (XAMPP), database `b2b_site`, user `root`, empty password, host `127.0.0.1` |
| Docroot | `D:\wordpress-B2B\b2b-site` |
| Permalinks | `/%postname%/` |
| Timezone | `Asia/Kolkata` |

The site is served by the **PHP built-in server** on port 8080 (XAMPP Apache is not used). Pretty permalinks work through the router script at `D:\wordpress-B2B\router.php`.

---

## 2. Starting and stopping the site

### Start MariaDB

```powershell
C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --console
```

Database files live in `C:\xampp\mysql\data\b2b_site`. Logs: `C:\Users\badsh\AppData\Local\Temp\opencode\mysqld.err`.

### Start the web server

```powershell
C:\php-8.2.29\php.exe -S localhost:8080 -t D:\wordpress-B2B\b2b-site D:\wordpress-B2B\router.php
```

Then open <http://localhost:8080>.

### Stop

Press `Ctrl+C` in each console window, or stop the background processes:

```powershell
Get-Process php, mysqld -ErrorAction SilentlyContinue | Stop-Process
```

### WP-CLI

```powershell
C:\php-8.2.29\php.exe D:\wordpress-B2B\tools\wp-cli.phar --path=D:\wordpress-B2B\b2b-site <command>
```

---

## 3. Brand and design

| Item | Value |
| --- | --- |
| Brand | ZORIKO.IN™ |
| Tagline | Experts in Apparels, Caps, Pens, Keychains, Bottles & Sports Items. Also Corporate Gifting, Plastic-Steel Household & Utility Items. |
| Phone / WhatsApp | +91 8779117994 |
| Email | zorikosales@gmail.com |
| Website | <https://zoriko.in> |
| Palette | White background, brand red/coral `#f04545`, near-black `#17181c`, light grey cards |

Design decisions:

- Slim sticky header with brand, navigation, product search, phone, **Get Quote**, and a mobile menu.
- Hero with a single headline, **Get Bulk Quote** and **WhatsApp Us** actions.
- 8 category tiles, 4 featured products, a "Why Zoriko" block (customisation, bulk pricing, logo printing, pan-India delivery), a logo-printing/branding section and a closing CTA band.
- Product cards: square image, two-line title, MOQ/material, red **Get Quote** button and **Read More** link. No prices anywhere.
- Sticky enquiry UI:
  - Floating WhatsApp button, bottom-left (prefilled message includes the product name on product pages).
  - Slim vertical **Contact Us** tab on the right edge, opening a slide-in enquiry panel.
  - Mobile bottom bar with **Call**, **WhatsApp** and **Enquiry**.
- No cookie banner, no chat widget, no sliders, no heavy shadows, no external font or script requests.

### Logo

A placeholder logo is generated during seeding (`zoriko-logo-1.png` in `wp-content/uploads/2026/12/`), in the red rounded-square + white star + black wordmark style. **Replace it with the real brand file** via **Settings → Company Info → Logo**, or drop `zoriko-logo.png` into `D:\wordpress-B2B\` and regenerate the logo before going live.

---

## 4. What was built

### Plugin: `b2b-catalog`

Source: `D:\wordpress-B2B\build\b2b-catalog\`
Installed: `D:\wordpress-B2B\b2b-site\wp-content\plugins\b2b-catalog\`

| File | Purpose |
| --- | --- |
| `b2b-catalog.php` | Bootstrap, constants, includes, WP-CLI registration |
| `includes/helpers.php` | Company defaults, gifting icons, category map, WhatsApp helpers |
| `includes/cpt.php` | `product` CPT, hierarchical `product_category`, `brand`, private `enquiry` CPT, catalogue filters, product search form |
| `includes/meta-boxes.php` | Native meta boxes: customisation, MOQ, unit, material, origin, repeatable specs, gallery, featured flag |
| `includes/settings.php` | **Settings → Company Info** (name, tagline, address, phone, WhatsApp, email, GST, logo, hours, website) |
| `includes/enquiry.php` | Enquiry form, nonce, honeypot, rate limiting, save, admin email, AJAX + normal POST responses |
| `includes/admin-columns.php` | Product and enquiry list columns, status handling |
| `includes/images.php` | WebP generation on upload, `<picture>` helper with `srcset` and dimensions |
| `includes/performance.php` | Removes emoji, embeds, block CSS, dashicons, unused REST links |
| `includes/seo.php` | Titles, descriptions, canonical, Open Graph, Twitter, robots rules |
| `includes/schema.php` | Organization, WebSite + SearchAction, LocalBusiness, BreadcrumbList, Product JSON-LD |
| `includes/sitemap.php` | Sitemap entries for products and product categories |
| `includes/seed.php` | `wp b2b seed` demo content command |
| `assets/admin.js`, `assets/admin.css` | Repeatable specs and gallery picker in the editor |

### Theme: `b2b-lite`

Source: `D:\wordpress-B2B\build\b2b-lite\`
Installed: `D:\wordpress-B2B\b2b-site\wp-content\themes\b2b-lite\`

Templates: `front-page.php`, `archive-product.php`, `taxonomy-product_category.php`, `taxonomy-brand.php`, `single-product.php`, `search.php`, `page.php`, `page-contact.php`, `404.php`, `index.php`, plus `header.php`, `footer.php`, `searchform.php` and parts for breadcrumbs, product cards and the catalogue grid/sidebar.

- One CSS file (`assets/css/main.css`, **25,575 bytes**) plus a small critical-CSS block inlined in the head.
- One vanilla JS file (`assets/js/main.js`, **8,587 bytes**): sticky header, mobile nav, filter drawer, gallery, slide-in enquiry panel, AJAX enquiry form.
- System font stack, no external requests, explicit image dimensions to avoid layout shift.

---

## 5. Content model

### Products (`Products → All Products`)

Each product supports:

- Title, description, excerpt, featured image, product gallery
- **Product details**: customisation options, MOQ, unit, material, country of origin
- **Specifications**: repeatable name/value rows shown in a table
- Product category (hierarchical) and brand
- Optional **Featured product** flag for the home page

Products deliberately show **no prices**. The only commercial action is **Get Best Price**, which opens the enquiry panel.

### Product categories

Hierarchical taxonomy. Demo categories (2 products each):

- Apparels
- Caps
- Pens
- Keychains
- Bottles & Sippers
- Sports Items
- Corporate Gift Sets
- Household & Utility

### Brands

Flat taxonomy, available but unused in the demo. The catalogue brand filter is hidden automatically when no brands exist.

### Pages

Home, About Us, Contact and Privacy Policy. The About page carries the gifting/manufacturing positioning; the Privacy page covers enquiry data and cookies.

### Enquiries (`Enquiries`)

Private, admin-only. Each submission stores:

- Name, company, phone, email, quantity, message
- Product ID and product name
- Source page URL, IP hash, user agent, status (`new` by default)

---

## 6. Adding a product

1. Go to **Products → Add New Product**.
2. Enter the product title and a clear description (this is used for the meta description fallback).
3. Set the **Product category** (and **Brand** if used) in the sidebar.
4. In **Product Details**, fill customisation options, MOQ, unit, material and origin.
5. In **Specifications**, click **Add specification** and enter label/value pairs (e.g. `Capacity` / `750 ml`).
6. Set a **Featured image** and add gallery images in **Product Gallery**.
7. Optionally tick **Featured product** to show it on the home page.
8. Click **Publish**. The product automatically appears in the archive, category pages, search, sitemap and related products.

WebP versions and the `b2b-card` (600×600), `b2b-large` (1200×1200) and `b2b-thumb` (300×300) sizes are generated on upload.

---

## 7. Viewing enquiries

Go to **Enquiries** in the admin menu. The list shows name, company, phone, product, date and status. Open an entry to read the full message and contact details. Enquiries are never publicly queryable and are excluded from the sitemap.

Test submissions were made during verification and removed; real submissions are saved the same way.

---

## 8. Editing company information

Go to **Settings → Company Info** and update:

- Company name, tagline, address, phone, WhatsApp number, email, website
- GST / tax ID, opening hours
- Logo (used in the header and Organization schema)
- Social/profile links if provided

These values feed the header, footer, contact page, WhatsApp/call buttons and JSON-LD. Content entered here should match the static copy in page content if the brand changes.

---

## 9. Enquiry form behaviour

The enquiry form appears in the global slide-in panel on every page. The Contact page also embeds it inline. Product pages pass the product ID and name into the panel form.

- Required: name, phone (email validated when supplied)
- Hidden `product_id` links the enquiry to a product (0 for general contact)
- Nonce: action `b2b_enquiry_action`, field `b2b_enquiry_nonce`
- Honeypot: hidden `website` field; filled submissions are silently accepted but **not saved**
- Rate limit: 20 seconds between submissions and 5 per hour per IP; logged-in administrators are exempt
- AJAX submission via `fetch` with a normal POST fallback when JavaScript is unavailable
- Success and error messages are rendered inline; HTTP 429 for rate limiting, 403 for a bad nonce

Admin email is sent to the Company Info email (falling back to the WordPress admin email). Local PHP usually has no mail transport, so email delivery may be disabled locally; the enquiry is still saved in the admin.

---

## 10. SEO

- Semantic HTML5, exactly one `<h1>` per page
- Per-page title and meta description with gifting-specific fallbacks
- Canonical URLs, Open Graph, Twitter card, robots meta
- `noindex, follow` on search results and 404 pages
- JSON-LD: `Organization`, `WebSite` + `SearchAction`, `LocalBusiness`, `BreadcrumbList`, and `Product` (brand, category, material, origin, additional properties). Products deliberately omit `offers`/`price` because pricing is enquiry-only.
- `wp-sitemap.xml` includes pages, all 16 products and all 8 product categories
- `robots.txt` allows the site, blocks admin/search, and points to the sitemap
- Clean product URLs: `/products/{slug}/`

---

## 11. Performance

- No jQuery, no front-end libraries, no page builder
- One CSS file (**25,575 bytes**) + inlined critical CSS
- One JS file (**8,587 bytes**), deferred
- System fonts, no web-font requests
- Removed emoji script, oEmbed, block library CSS, dashicons and unused REST links
- WebP via `<picture>` with JPEG fallback, responsive `srcset`, explicit `width`/`height`
- Mobile-first CSS grid, sticky mobile enquiry bar, no layout-shifting widgets

---

## 12. Re-seeding demo content

The seed command is idempotent and safe to re-run:

```powershell
C:\php-8.2.29\php.exe D:\wordpress-B2B\tools\wp-cli.phar --path=D:\wordpress-B2B\b2b-site b2b seed
```

It clears legacy demo content, then creates/updates company info, the placeholder logo, categories, pages, 16 products, generated square images, menus and reading settings. It also removes the old industrial brand data and menu items.

To rebuild from a clean database, drop and recreate `b2b_site`, reinstall WordPress, activate `b2b-catalog` and `b2b-lite`, then run the seed command.

---

## 13. Moving to production

1. **Export the database**:
   ```powershell
   C:\xampp\mysql\bin\mysqldump.exe -u root b2b_site > b2b_site.sql
   ```
2. **Copy files**: upload the contents of `D:\wordpress-B2B\b2b-site\` to the new docroot.
3. **Import the database** on the host and update `wp-config.php` credentials.
4. **Update the URL**:
   ```powershell
   wp search-replace 'http://localhost:8080' 'https://zoriko.in' --all-tables
   ```
5. **Replace the placeholder logo** with the real brand file.
6. **Regenerate permalinks**: Settings → Permalinks → Save (or `wp rewrite flush`).
7. **Enable HTTPS** and verify canonical/sitemap URLs use the new domain.
8. **Configure email** (SMTP plugin or host mail) so enquiry notifications are delivered.
9. Point the web server at the WordPress `index.php` with standard rewrite rules (Apache `.htaccess` or Nginx `try_files`). The local `router.php` is only for the PHP built-in server.

Uploads are referenced by URL in the database, so keep `wp-content/uploads/` and run the search-replace above.

---

## 14. Verification performed

| Check | Result |
| --- | --- |
| 33 public URLs (home, products, 16 product pages, 8 category pages, about, contact, privacy, search, sitemaps, robots) | HTTP 200, 0 failures |
| One `<h1>` per page | Pass on all 33 URLs |
| Missing page | HTTP 404, one H1, `noindex` |
| Product sitemap | 16 product URLs |
| Category sitemap | 8 category URLs |
| `robots.txt` | HTTP 200, sitemap reference present |
| Product JSON-LD | Valid, no `offers`/`price` |
| BreadcrumbList and Organization/LocalBusiness | Present with Zoriko details |
| Product data completeness | 16/16 have MOQ, material, customisation, specs and gallery |
| `<picture>`/WebP and `srcset` | Present on product and card images |
| Gallery thumbnail switching | Works, updates WebP source, JPEG fallback, alt and dimensions |
| Enquiry AJAX — contact page | Saves private `enquiry` with all meta |
| Enquiry AJAX — product panel | Saves `_b2b_product_id`, product name and source URL |
| Duplicate HTML IDs | None after fixes (search forms, enquiry blocks, nonce) |
| Mobile layout at 500 px | No horizontal overflow, footer clears the fixed bottom bar |
| Slide-in panel | Opens from tab/buttons, focuses the name field, closes on overlay/Escape, restores focus, locks body scroll |
| Mobile bottom bar | Call / WhatsApp / Enquiry present, product-aware WhatsApp message |
| Admin screens (dashboard, products, add product, enquiries, company info, menus) | HTTP 200 |
| PHP lint | 0 failures / 30 files |
| Debug log | Clean after full verification sweep |
| Theme CSS / JS sizes | 25,575 B / 8,587 B |

---

## 15. Troubleshooting

| Symptom | Fix |
| --- | --- |
| Site does not load | Ensure MariaDB is running, then start the PHP server on port 8080 |
| 404 on inner pages | Start the server with `router.php` as shown above, not `-t` alone |
| Port 8080 busy | Stop the other process: `Get-NetTCPConnection -LocalPort 8080` |
| Images missing | Confirm `b2b-site/wp-content/uploads/` exists and `WP_CONTENT_URL` matches the site URL |
| Enquiry form says "Please wait" | The 20-second / 5-per-hour per-IP limit is active |
| Enquiry saved but no email | Local PHP has no mail transport; configure SMTP on the production host |
| Styles look stale | Bump the theme version in `style.css` or purge caches |
| Logo still shows the placeholder | Upload the real logo in **Settings → Company Info**, then save |

---

## 16. Directory layout

```
D:\wordpress-B2B\
├─ b2b-site\                  # WordPress docroot (live install)
│  ├─ wp-admin\
│  ├─ wp-content\
│  │  ├─ plugins\b2b-catalog\
│  │  ├─ themes\b2b-lite\
│  │  └─ uploads\             # seeded JPEG + WebP images
│  └─ wp-config.php
├─ build\                     # editable source of truth
│  ├─ b2b-catalog\
│  └─ b2b-lite\
├─ tools\wp-cli.phar
├─ router.php                 # PHP built-in server router
├─ .adminpass                 # local credentials
└─ README.md
```

When changing the plugin or theme, edit files in `build\` and copy them into `b2b-site\wp-content\` (or work directly in the installed copies, then copy back).
