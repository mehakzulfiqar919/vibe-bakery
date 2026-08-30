# 🍰 Vibe Baker — Standard Version (PHP + MySQL Admin Panel)

A premium bakery website with a **secure, full-featured Admin Panel**.
The bakery owner can manage the *entire* website — products, categories,
gallery, FAQs, About Us, Hero section, contact info, and branding —
without touching any code.

**Customer orders are never stored in the database.** Every order is
built as a formatted message in the browser and sent straight to
WhatsApp.

---

## 1. Setup (XAMPP)

1. Copy the whole `vibe-baker-standard` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open **phpMyAdmin** → `Import` tab → choose `database/install.sql` → Go.
   This creates the `vibe_baker` database and all tables (the `admins` table starts empty on purpose — no password is hardcoded anywhere in the project).
4. Visit this page **once** to choose your own admin username and password:
   ```
   http://localhost/vibe-baker-standard/admin/create-password.php
   ```
   Type whatever username and password you want. It gets securely hashed and saved — the real password is never stored anywhere, only a one-way hash.
5. Log in at:
   ```
   http://localhost/vibe-baker-standard/admin/login.php
   ```
   using exactly what you just typed.
6. Visit `http://localhost/vibe-baker-standard/` for the public site.

If your MySQL username/password differ from XAMPP's defaults (`root` / no password), edit `config/database.php`.

**Changing your password later:** log in, then go to **Change Password** in the sidebar. Type your current password + a new one — works the same on localhost and on any live/deployed server, no database access needed.

**Security note:** `create-password.php` automatically locks itself the moment an admin account exists — visiting it again just shows a "locked" message with a link back to login, it will never overwrite your password silently. To set a different password later, delete the row in the `admins` table via phpMyAdmin first, then this page unlocks again for one more use.

---

## 2. Using Git / Pushing to GitHub

This project includes a `.gitignore` that keeps the following out of your repository automatically:
- Anything inside `/uploads` (your product photos, gallery images, etc. — these are specific to your machine, not code)
- OS junk (`.DS_Store`, `Thumbs.db`)
- Editor folders (`.vscode/`, `.idea/`)

**Nothing in this project stores your admin password in plain text in any file that gets committed.** The password is only ever kept in the MySQL database as a one-way bcrypt hash — it cannot be reversed back into the original password even if someone saw the database.

To push to GitHub:
```bash
cd vibe-baker-standard
git init
git add .
git commit -m "Initial commit"
git remote add origin <your-repo-url>
git push -u origin main
```

---

## 3. Deploying to a Live Server / Hosting

1. Upload all files to your hosting (via FTP, or your host's File Manager).
2. Open `config/database.php` and replace the values with the database credentials your **hosting provider** gives you (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` — these are almost never `localhost` / `root` / empty on real hosting).
3. In your host's database tool (phpMyAdmin or similar), import `database/install.sql` the same way you did locally.
4. Visit `https://yourdomain.com/admin/create-password.php` once to set your admin username/password.
5. Log in at `https://yourdomain.com/admin/login.php`.
6. Whenever you need to change your password after that — on the live site or locally — log in and use **Change Password** in the sidebar. No file editing or database access needed for that part ever again.

---

## 4. Folder Structure (MVC-style)

```
/config
  database.php     → PDO connection (edit DB credentials here)
  security.php     → CSRF, sessions, sanitization, upload validation
  auth.php         → requireAdminLogin() middleware

/admin
  /models          → one class per database table (Model layer)
  /includes        → bootstrap.php, header.php, footer.php, flash.php
  /assets          → admin panel's own CSS/JS
  login.php        → admin login (auto-creates the account on first visit)
  logout.php
  index.php        → dashboard
  products.php     → product management (list/add/edit/delete)
  categories.php   → category management + drag-reorder
  gallery.php      → gallery management
  faqs.php         → FAQ management
  about.php        → About Us content
  hero.php         → Hero section content
  contact.php      → contact info + WhatsApp number
  settings.php     → branding (logo, favicon, footer)

/includes
  bootstrap.php    → loads DB + models for the PUBLIC site

/uploads           → all admin-uploaded images (products, gallery, hero, about, logo)
/database
  install.sql      → run this once in phpMyAdmin
/assets            → public site's CSS/JS (style.css, app.js)
index.php          → the public homepage (pulls everything from MySQL)
```

Each admin page (e.g. `products.php`) acts as a lightweight **Controller + View**: it handles the POST logic at the top, then renders HTML below. The actual database logic lives in `/admin/models/*.php`.

---

## 5. What Each Function Does

### `config/database.php`
- **`getDB()`** — Opens (or reuses) a single PDO connection with `ERRMODE_EXCEPTION` and real prepared statements (`EMULATE_PREPARES => false`). Every database query in the project goes through this connection.

### `config/security.php`
- **`secureSessionStart()`** — Starts a PHP session with hardened cookie flags (`httponly`, `samesite=Lax`, secure-if-HTTPS) and regenerates the session ID every 15 minutes.
- **`csrfToken()` / `csrfField()` / `verifyCsrf()`** — Generates a per-session CSRF token, prints it as a hidden form field, and verifies it on every POST — stops Cross-Site Request Forgery.
- **`e($value)`** — Escapes any string for safe HTML output. Used everywhere content is printed — this is what stops **XSS**.
- **`cleanInput($value)`** — Trims whitespace and strips HTML tags from form input before it's saved.
- **`handleImageUpload($file, $destDir, $maxBytes)`** — Validates uploads: checks size, verifies it's a real image via `getimagesize()`, whitelists MIME types, and generates a random filename.
- **`deleteUploadedFile($dir, $filename)`** — Removes an old image file when it's replaced or deleted.

### `config/auth.php`
- **`requireAdminLogin()`** — The route guard. Every protected admin page calls this first; redirects to login if there's no valid session.
- **`currentAdminName()`** — Returns the logged-in admin's display name.

### `admin/create-password.php`
- A simple form where **you** type your own username and password. Hashes it with `password_hash()` and saves it as the admin account. **Self-locks** the moment an account exists — visiting it again just shows a locked message instead of a form, so it can never be used to silently overwrite your login, even if left on a live server. This is the only place a password is ever typed into this project — it's never hardcoded in any file.

### `admin/change-password.php`
- The permanent, day-to-day way to change your password once you're up and running (including after deploying to a live server). Requires you to be logged in AND to type your **current** password correctly before accepting a new one — so someone with a stolen/open session alone still can't change it without knowing the current password.

### `admin/login.php`
- **Login handler** — Verifies CSRF, looks up the username, checks the password with `password_verify()`, and starts a session on success. Wrong username and wrong password both show the same generic error, so nobody can figure out which usernames exist.

### `admin/models/AdminModel.php`
- **`attemptLogin($username, $password)`** — Looks up the username, verifies the password against the bcrypt hash, updates `last_login` on success.
- **`updatePassword($adminId, $newPassword)`** — Re-hashes and stores a new password.

### `admin/models/CategoryModel.php` / `ProductModel.php` / `GalleryModel.php` / `FaqModel.php`
Each follows the same predictable pattern:
- **`getAll()`** — Fetch all rows, ordered for display.
- **`find($id)`** — Fetch one row by ID.
- **`create(...)`** — Insert a new row, returns the new ID.
- **`update($id, ...)`** — Update a row by ID.
- **`delete($id)`** — Remove a row by ID.
- **`reorder($orderedIds)`** *(Category & FAQ)* — Rewrites `sort_order` based on drag-and-drop order.
- **`toggleStock($id)` / `toggleFeatured($id)`** *(Product only)* — Flip a single field with one click.

Every query uses `?` placeholders with `PDO::prepare()` + `execute([...])` — this is what stops **SQL Injection**.

### `admin/models/SettingsModel.php`
A key→value store powering Hero, About, Contact, and Website branding sections.
- **`getAll()` / `get($key, $default)` / `set($key, $value)` / `setMany($data)`** — Read/write one or many settings at once.

### `admin/contact.php`
- Validates the WhatsApp number (digits only, minimum length).
- **Smart Google Maps handling**: if you paste the full `<iframe src="...">` embed code from Google Maps instead of just the URL, it automatically extracts the link. Also validates the link is a real URL before saving, with a clear error message if not.

### `admin/includes/bootstrap.php`
Included at the top of every protected admin page — loads DB, security helpers, auth guard, and instantiates every model into ready-to-use variables.

### `admin/includes/flash.php`
- **`setFlash($type, $message)` / `renderFlash()`** — Implements the Post/Redirect/Get pattern: after saving a form, the page redirects, and the next page load shows a one-time success/error banner.

### `includes/bootstrap.php` (public site)
Connects to the DB, loads all 5 models, and fetches `$settings`, `$categories`, `$products`, `$gallery`, `$faqs` for `index.php` to render.
- **`setting($settings, $key, $default)`** — A helper for safe fallback text.

### `index.php` (public homepage)
Renders the full site design with every dynamic piece — hero, about, categories, products, gallery, FAQs, contact details, WhatsApp number, footer — echoed from the database. JSON-encodes products/gallery/settings into JS variables at the bottom for `assets/js/app.js` to consume.

### `assets/js/app.js` (cart, checkout, WhatsApp order)
- Reads the WhatsApp number from `SITE_SETTINGS.whatsapp_number` (admin-editable).
- Uses each product's exact admin-set price.
- Shows out-of-stock products with a disabled "Currently Unavailable" state.
- Builds the formatted WhatsApp order message client-side and opens `wa.me/...` — no order data ever touches the database.

---

## 6. Security Checklist

| Requirement | Implementation |
|---|---|
| Prepared Statements | Every query in every model uses PDO `prepare()`/`execute()` with bound parameters. |
| Input Validation | `cleanInput()` strips tags/whitespace; numeric fields are cast; category/stock values checked against a whitelist. |
| Image Upload Validation | `handleImageUpload()` checks size, verifies real image data, whitelists MIME types, renames files randomly. |
| Secure Sessions | `httponly`, `samesite=Lax`, conditional `secure`, periodic session ID regeneration. |
| CSRF Protection | Every admin form includes a hidden token; every POST handler verifies it. |
| XSS Protection | Every piece of dynamic content passes through `e()` before being printed. |
| Protected Admin Routes | `requireAdminLogin()` is the first line of every admin page. |
| No Hardcoded Password | The admin password is never written into any code file — you choose it yourself via `create-password.php`, and only its one-way bcrypt hash is stored in the database. |
| No PHP Execution in Uploads | `uploads/.htaccess` blocks script extensions from executing. |
| DB Credentials Not Publicly Servable | `config/.htaccess` blocks direct web access to the config folder. |
| Git-Safe | `.gitignore` keeps uploaded images and OS/editor junk out of version control; the admin password only ever exists in the database as a one-way bcrypt hash. |

---

## 7. Orders Still Go Straight to WhatsApp

`sendOrderToWhatsApp()` in `assets/js/app.js` builds the message client-side from the cart + form fields and opens `https://wa.me/<number>?text=...`. The number comes from **Admin Panel → Contact Info → WhatsApp Number** — never hardcoded, never stored as an order record.

---

Made with 🍓 for **Vibe Baker**.
