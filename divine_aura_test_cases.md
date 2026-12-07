# Divine Aura — QA Test Case Document (Tester & Client Sign-Off)

> **Project Name:** Divine Aura  
> **Live Storefront URL:** `https://astrology.nimadtech.in/`  
> **Admin Panel URL:** `https://astrology.nimadtech.in/admin/login`  
> **Document Version:** 1.1  
> **Prepared For:** QA Testing Team & Client Review  

---

## 1. Environment URLs & Test Credentials

| Item | URL / Value | Notes |
| :--- | :--- | :--- |
| **Live Storefront** | `https://astrology.nimadtech.in/` | Customer shopping, crystal guides, certificates, consultation booking |
| **Admin Login URL** | `https://astrology.nimadtech.in/admin/login` | Protected by `admin.auth` middleware & `throttle:10,1` |
| **Default Admin Email** | `admin@divineastrology.com` | Or server `.env` `DEFAULT_ADMIN_EMAIL` |
| **Default Admin Password** | `Divine@12345` | Or server `.env` `DEFAULT_ADMIN_PASSWORD` |
| **Customer Login / Register** | `https://astrology.nimadtech.in/login` • `/register` | Phone number is mandatory on `/register` |
| **Guest Auto-Account Password** | `Divine@123` | Auto-created on `/checkout` if guest does not enter a custom password |
| **Live DB Sync Route** | `https://astrology.nimadtech.in/db-upgrade` | Safe additive migration + catalog/slot sync (preserves existing data) |
| **Admin Notification Email** | `infoharry@nimadtech.in` (`ADMIN_MAIL`) | Receives consultation booking & order remaining-stock alerts |
| **WhatsApp Support** | `+91 95753 70343` | Accessible via floating WhatsApp icon in right dock |

---

## 2. Functional QA Test Cases

### Module A: Branding, Logos, Navigation & Storefront UI

| Test ID | Test Scenario | Route / URL | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Global Brand Identity | `/`, `/shop`, `/admin`, `/about-us` | 1. Open storefront & admin pages.<br>2. Inspect page titles, headings, footer, and emails. | Brand displays **Divine Aura** consistently across titles, pages, and templates; no leftover `"Divine Astrology"` visible text appears. | | `[ ] Pass / [ ] Fail` |
| **TC-02** | Brand Logo, Favicon & Page Preloader | `/`, `/admin/login` | 1. Hard-refresh `/` (`Ctrl+F5`).<br>2. Observe loading screen, browser tab icon, header logo, and footer logo. | Circular emblem (`logo-icon.png`) appears as browser favicon and inside the spinning page loader. Header and Footer display `newlogo.png` cleanly without clipping. | | `[ ] Pass / [ ] Fail` |
| **TC-03** | Header Navigation & Hidden Links | `/` (Desktop & Mobile) | 1. Inspect desktop top navbar.<br>2. Hover over `By Category`, `By Meaning`, `By Crystals`, `Gifting`, `About Us`.<br>3. Open mobile slide-over menu. | Visible links: `By Category`, `By Meaning`, `By Crystals`, `Gifting`, `About Us` (About Us, Gallery, Certificates, Contact Us, FAQ), `Book`, `Journal`. **`By Color`, `Decor`, and `Jewellery` are hidden**. | | `[ ] Pass / [ ] Fail` |
| **TC-04** | Meet Our Founders Layout & Typography | `/` & `/about-us` | 1. Scroll to **Meet Our Founders** on Home and `/about-us`.<br>2. Inspect both founder cards on desktop and mobile. | 2-column grid (`lg:grid-cols-2`) displays **Ankita** (*Founder & Crystal Wellness Specialist*) and **Vippul Vasudeva** (*Co-Founder & CEO*). Each card shows a **compact circular portrait on the left**, Name & Role to the **right**, full bio cleanly below, and uniform serif/sans typography throughout. | | `[ ] Pass / [ ] Fail` |
| **TC-05** | Certificates of Authenticity Page | `/certificates` | 1. Open `/certificates`.<br>2. View Specimen Card (`DA-AUTH-37432`).<br>3. Search `"AVV_CH_1576"`.<br>4. Click **View Full Certificate**. | Displays **The Divine Aura Standard**, **Natural Crystal & Gemstone Identification Report (`DA-AUTH-37432`)**, live Student ID search filter, official diplomas (`AVV_LK_1047`, `AVV_CH_1576`), zoom modal, and PDF viewer link. | | `[ ] Pass / [ ] Fail` |
| **TC-06** | Gallery Filters, PWA Guide & Floating Dock | `/gallery`, `/contact-us` | 1. Filter gallery items by category on `/gallery`.<br>2. Open `/contact-us` and click **Install App Guide**.<br>3. Scroll down `/` and test right-side floating dock icons. | Gallery frames filter cleanly; Android & iOS PWA install modal opens with download icon; floating right dock displays icon-only **Back-to-Top**, **Install PWA**, **WhatsApp**, and **AI Assistant** buttons. | | `[ ] Pass / [ ] Fail` |

---

### Module B: Product Catalog, Gram Variants & Discovery

| Test ID | Test Scenario | Route / URL | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-07** | Retail Price Schedule Products | `/shop` | 1. Open `/shop`.<br>2. Search: `Multi Fluorite`, `Amazonite`, `Amethyst`, `5 Mukhi`, `7 Mukhi`, `Citrine`. | All retail price-sheet products render with studio images and exact prices (e.g., `Multi Fluorite ₹950`, `Amazonite ₹1,020`, `Amethyst ₹1,060`, `5 Mukhi ₹850`, `7 Mukhi ₹950`). | | `[ ] Pass / [ ] Fail` |
| **TC-08** | 50gm / 100gm Tumble Variant Pricing | `/product/{slug}` | 1. Open **Rose Quartz Tumbles**, **Pyrite Tumbles**, and **Selenite Tumbles**.<br>2. Toggle `50gm` and `100gm` variant pills. | Price updates dynamically per selected weight: Selenite (`50gm ₹299` / `100gm ₹549`), Pyrite (`50gm ₹449` / `100gm ₹849`), Rose Quartz (`50gm ₹399` / `100gm ₹749`), Carnelian (`50gm ₹349` / `100gm ₹649`), Green Aventurine (`50gm ₹399` / `100gm ₹749`), Clear Quartz (`50gm ₹349` / `100gm ₹649`), Amethyst (`50gm ₹399` / `100gm ₹749`). | | `[ ] Pass / [ ] Fail` |
| **TC-09** | Live Search Suggestions & Quick View | `/`, `/shop` | 1. Click Search icon and type `"Pyrite"`.<br>2. Click **Quick View** on any product card.<br>3. Select variant and click **Add to Bag**. | AJAX suggestions (`/search/suggestions`) show matching products with thumbnail and price. Quick View loads details/variants and updates the Cart Drawer count immediately on add. | | `[ ] Pass / [ ] Fail` |
| **TC-10** | Crystal Astrological Detail Pages | `/crystals`, `/crystal/pyrite` | 1. Open `/crystals`.<br>2. Click **Pyrite** or **Amethyst**. | Displays Color, Chakra, Element, Astrological Planet association, Origin, Traditional Beliefs, and linked products. | | `[ ] Pass / [ ] Fail` |

---

### Module C: Customer Registration, Login & Account Orders

| Test ID | Test Scenario | Route / URL | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-11** | Registration Mandatory Phone Check | `/register` | 1. Fill Name, Email, Password leaving **Phone** blank and submit.<br>2. Fill valid Phone (`9876543210`) and submit. | Blank Phone fails validation with error message; valid submission creates account, logs user in, and redirects to `/my-account`. | | `[ ] Pass / [ ] Fail` |
| **TC-12** | Guest Cart Merge on Login | `/shop` -> `/login` | 1. As guest, add 1 item to Cart.<br>2. Go to `/login` and sign in with customer credentials. | Guest cart items merge automatically into the logged-in customer's bag without data loss. | | `[ ] Pass / [ ] Fail` |
| **TC-13** | Customer Order Cancel & Stock Restore | `/my-orders` | 1. Place an order (status `pending`).<br>2. Open `/my-orders/{orderNumber}` and click **Cancel Order**.<br>3. Check product stock in Admin Inventory. | Order status updates to `cancelled` and deducted stock is automatically restored (`InventoryTransaction` reason `order_cancelled`). Shipped/delivered orders cannot be cancelled. | | `[ ] Pass / [ ] Fail` |

---

### Module D: Cart, Stock Validation, Checkout & Order Emails

| Test ID | Test Scenario | Route / URL | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-14** | Repeated Stock Validation (Cart & Checkout) | `/cart`, `/checkout` | 1. Set a product stock to `2` in Admin.<br>2. Add qty `2` to cart.<br>3. Try increasing qty to `3` in Cart Drawer/Cart.<br>4. Reduce stock in Admin to `1`, then submit `/checkout`. | Cart rejects qty `> 2`. Checkout live pre-check (`/checkout/stock-check`) and server transaction (`lockForUpdate()`) block ordering more units than available in stock. | | `[ ] Pass / [ ] Fail` |
| **TC-15** | Compact Checkout Layout & Payment Modes | `/checkout` | 1. Add item to bag and open `/checkout`.<br>2. Inspect sections & payment options on desktop & mobile. | **Cash on Delivery (COD) is removed** (only `Manual UPI` & `Bank Transfer` available). **Shipping/Delivery Method section is removed**. Live stock pill (`X in stock`) shows per item; compact 2-column layout keeps **Place Order** visible without excessive scrolling. | | `[ ] Pass / [ ] Fail` |
| **TC-16** | Guest Checkout Auto-Account Creation | `/checkout` -> `/login` | 1. Log out and place order at `/checkout` with email `guest.qa@example.com` (leave custom password blank).<br>2. Log in at `/login` using `guest.qa@example.com` / `Divine@123`. | Customer account is auto-created before order placement; `/order-success/{token}` displays confirmation; order appears in `/my-orders` upon login. | | `[ ] Pass / [ ] Fail` |
| **TC-17** | Dual Order & Remaining Stock Emails | `/checkout` | 1. Verify product stock is `5`.<br>2. Place order for qty `2`.<br>3. Check customer inbox & Admin inbox (`infoharry@nimadtech.in`). | Customer receives `Order Confirmed` email. Admin (`ADMIN_MAIL`) receives `[New Order & Stock Update]` email showing ordered qty (`2`) and **`3 left`** remaining stock. | | `[ ] Pass / [ ] Fail` |

---

### Module E: Consultation Booking, AI Assistant & Date-Wise Slots

| Test ID | Test Scenario | Route / URL | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-18** | Admin Date-Wise Slot Management | `/admin/slots` | 1. Open `/admin/slots`.<br>2. Add single slot or use **Generate Slots** (`50 min`, `₹1,100`) for today/tomorrow.<br>3. Test date, status, and search filters. | Date-wise `50 min` / `₹1,100` slots are created and displayed with working filters (`Available` / `Booked` / `Hidden`) and pagination. | | `[ ] Pass / [ ] Fail` |
| **TC-19** | `/book` Single-Grid Consultation Page | `/book` | 1. Open `/book`.<br>2. Check hero and form layout. | Old `"A moment, just for you"` hero & 4-step wizard are removed. Single compact 2-column grid displays Date picker, Date-wise slot chips (`50m`, `₹1,100`), Manual UPI/UTR reference, Contact details, and 1 Submit button. | | `[ ] Pass / [ ] Fail` |
| **TC-20** | Slot Booking Lock & Double-Book Guard | `/book` | 1. Select Date `D`, pick available slot (e.g., `11:00 AM`), enter UTR/details, and submit.<br>2. Reload `/book` and select Date `D` again. | Booked slot displays red **`Booked`** badge and is disabled/unclickable. Attempting to submit the same `slot_id` via direct API POST is rejected by validation. | | `[ ] Pass / [ ] Fail` |
| **TC-21** | AI Assistant Direct Slot Booking | `/` (Dock Icon) | 1. Click AI Assistant icon in bottom-right dock.<br>2. Select Date `D`, pick slot, enter Name/Email/Phone/UTR, and submit. | Opens **directly** on **Step 1 of 2 • Date & Slot** (no welcome/topic selector), shows contrasting selected-button text, disables `Booked` slots, completes in Step 2, and records booking in `/admin/bookings`. | | `[ ] Pass / [ ] Fail` |
| **TC-22** | Dual Consultation Emails | `/book` or AI Assistant | 1. Complete a slot booking.<br>2. Check Customer email & `ADMIN_MAIL` (`infoharry@nimadtech.in`). | Both Customer and Admin receive confirmation emails containing selected date, slot time, `₹1,100` fee, and payment/UTR details. | | `[ ] Pass / [ ] Fail` |

---

### Module F: Newsletter & Admin Console

| Test ID | Test Scenario | Route / URL | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-23** | Footer Newsletter -> Admin Subscribers | `/` -> `/admin/subscribers` | 1. Enter email in Footer **Stay Connected** form and click **Join**.<br>2. Open `/admin/subscribers`. | Email saves (`is_active = true`) and appears in `/admin/subscribers` with Search, Status filter, Pagination, Quick View, and Delete icons. | | `[ ] Pass / [ ] Fail` |
| **TC-24** | Admin Sidebar & All Table Controls | `/admin` | 1. Check Admin left sidebar.<br>2. Visit `/admin/products`, `/admin/orders`, `/admin/payments`, `/admin/customers`, `/admin/coupons`, `/admin/reviews`, `/admin/bookings`, `/admin/slots`, `/admin/subscribers`, `/admin/inventory`, `/admin/shipping`, `/admin/users`. | **`Enquiries` is hidden** from sidebar. All admin tables render cleanly with Search, Filter controls, Pagination, and **View / Edit / Delete action icons**. | | `[ ] Pass / [ ] Fail` |
| **TC-25** | Product Name Display in Taxonomy Tables | `/admin/categories`, `/admin/meanings`, `/admin/crystals`, `/admin/gifting` | 1. Open each of the 4 admin taxonomy tables.<br>2. Inspect the `Products` column and click `+X more` if present. | Displays actual **product name chips** (plus `+X more` modal) instead of numeric product IDs or raw counts. | | `[ ] Pass / [ ] Fail` |

---

## 3. Cybersecurity Test Cases

| Test ID | Security Area | How Tester Should Verify | Expected Pass Criteria | Status |
| :--- | :--- | :--- | :--- | :--- |
| **SEC-01** | **Security Headers & CSP** | Inspect HTTP response headers in Browser DevTools (Network tab) on `/` and `/admin/login`. | Response includes `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Cross-Origin-Opener-Policy: same-origin`, `Content-Security-Policy` (`frame-ancestors 'self'`, `object-src 'none'`, `base-uri 'self'`, `form-action 'self'`), and `Strict-Transport-Security` on HTTPS. | `[ ] Pass / [ ] Fail` |
| **SEC-02** | **Stored & Reflected XSS** | Submit `<script>alert(1)</script>` and `"><img src=x onerror=alert(1)>` in `/book` notes, `/contact-us`, `/shop?q=`, and product reviews, then view in `/admin/bookings` & Quick View modal. | Payloads render harmlessly as plain escaped text; no JavaScript popup executes anywhere on Storefront or Admin. | `[ ] Pass / [ ] Fail` |
| **SEC-03** | **CSRF Token Enforcement** | Submit a POST request to `/checkout`, `/book`, or `/admin/products` without `_token` (via Postman/cURL). | Server rejects the request with HTTP `419 Page Expired`. | `[ ] Pass / [ ] Fail` |
| **SEC-04** | **SQL Injection (SQLi)** | Enter `' OR '1'='1` or `1; DROP TABLE users;--` in `/shop?q=`, `/track-order`, and `/admin/orders` search boxes. | No SQL error or unauthorized rows returned; Eloquent parameterized queries handle input safely. | `[ ] Pass / [ ] Fail` |
| **SEC-05** | **Broken Access Control / IDOR** | 1. While logged in as Customer A, try opening `/admin` or `/admin/orders`.<br>2. Try accessing Customer B's `/my-orders/{orderNumber}` or deleting Customer B's address ID. | Customer receives `403` / redirect to `/admin/login` for Admin routes, and `403` / `404` when attempting to access or modify another customer's order or address. | `[ ] Pass / [ ] Fail` |
| **SEC-06** | **Brute-Force Rate Limiting** | Attempt 11+ rapid failed logins on `/login` or `/admin/login`, or 6+ rapid submits on `/register` or `/contact-us`. | Server blocks excess requests with HTTP `429 Too Many Requests`. (`login`: `10/min`, `admin/login`: `10/min`, `register`: `5/min`, `contact-us`: `5/min`, `book`: `10/min`, `checkout`: `15/min`). | `[ ] Pass / [ ] Fail` |
| **SEC-07** | **Payment Tampering & Overselling** | Attempt to POST `payment_method=cod` on `/checkout`, or submit concurrent checkout/booking requests for the last 1 unit/slot. | `payment_method=cod` fails validation (`manual_upi` or `bank_transfer` only). DB transactions with `lockForUpdate()` block overselling and double-booking. | `[ ] Pass / [ ] Fail` |
| **SEC-08** | **Malicious File Upload** | In `/admin/products` or `/admin/certificates`, try uploading a `.php`, `.html`, `.exe`, or `.svg` file renamed as an image. | Upload is rejected by MIME & extension validation (`jpg,jpeg,png,webp` only, capped at `4096`/`6144` KB). | `[ ] Pass / [ ] Fail` |
| **SEC-09** | **Sensitive File & Installer Lock** | Try opening `/.env`, `/.git/config`, `/composer.json`, `/artisan`, and `/setup` in browser. | Dotfiles/config files return `403`/`404` and directory listing is disabled; `/setup` returns `404` once `installed.lock` exists. | `[ ] Pass / [ ] Fail` |

---

## 4. Astrology & Crystals SEO Verification Cases

| Test ID | SEO Check | URL to Inspect | Expected Result | Status |
| :--- | :--- | :--- | :--- | :--- |
| **SEO-01** | **Meta Tags & Checkout `noindex`** | View Page Source on `/`, `/shop`, `/checkout`, `/login` | Dynamic `<title>`, `meta_description`, `meta_keywords`, `canonical`, OpenGraph, and Twitter cards render cleanly. `/cart`, `/checkout`, `/login`, `/register` output `noindex, nofollow`. | `[ ] Pass / [ ] Fail` |
| **SEO-02** | **Homepage & Product JSON-LD** | View Page Source (`application/ld+json`) on `/` & `/product/{slug}` | `/` outputs `Store` & `WebSite` (`SearchAction`) schemas for **Divine Aura**. Product pages output `Product` (`INR`, `Offer`, availability, `aggregateRating`) and `BreadcrumbList` schemas. | `[ ] Pass / [ ] Fail` |
| **SEO-03** | **Crystal, Booking & Blog Schemas** | View Page Source on `/crystal/pyrite`, `/book`, `/blog/{slug}` | `/crystal/*` outputs `DefinedTerm` schema; `/book` outputs `Service` schema (`INR 1100`, `areaServed: IN`); `/blog/*` outputs `Article` schema. | `[ ] Pass / [ ] Fail` |
| **SEO-04** | **XML Sitemap & Robots.txt** | Open `/sitemap.xml` & `/robots.txt` | `/sitemap.xml` returns valid XML listing Storefront, Shop, `/book`, Categories, Meanings, Crystals, Gifting, Certificates, Gallery, Blogs, and CMS pages. `/robots.txt` disallows `/admin`, `/setup`, `/db-upgrade`, `/cart`, `/checkout` and declares `Sitemap:`. | `[ ] Pass / [ ] Fail` |

---

## 5. Automated Test Suite Baseline (Pre-Handover)

- **Command Executed:** `php artisan view:cache; php artisan view:clear; php artisan test`
- **Result:** **34 passed (533 assertions)** — Exit Code `0` (verified on latest build commit `6e81cbe`).

---

## 6. QA & Client Sign-Off

| Role | Name | Date | Signature / Approval |
| :--- | :--- | :--- | :--- |
| **QA Tester** | | | `[ ] Approved  [ ] Issues Logged` |
| **Client Reviewer** | | | `[ ] Approved  [ ] Changes Requested` |
