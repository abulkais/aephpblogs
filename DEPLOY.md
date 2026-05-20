# Deploy blog (Core PHP + MongoDB) on shared hosting

## What you upload

Upload the whole `blogs` folder to hosting, for example:

- `public_html/blogs/` → site URLs: `https://yoursite.com/blogs/`, `https://yoursite.com/blogs/my-post-slug`
- Or subdomain document root → URLs: `https://blog.yoursite.com/`, `https://blog.yoursite.com/my-post-slug`

Include: `admin/`, `api/`, `config/`, `css/`, `js/`, `includes/`, `pages/`, `uploads/`, `authorImg/`, `uploadsBodyImages/`, `vendor/` (after Composer), `.htaccess`, `composer.json`, `index.php`.

Do **not** upload: `.env.local`, `node_modules/`, `src/` (React – optional), `.git/`.

## 1. Server requirements

- **PHP 8.1+** (8.2 recommended)
- **MongoDB PHP extension** (`mongodb`) – many shared hosts do not include it. Ask support to enable it, or use a host that supports MongoDB (e.g. some cPanel hosts with “MongoDB” or VPS).
- **Composer** on server (SSH) or run `composer install --no-dev` locally and upload `vendor/`
- **mod_rewrite** (Apache) enabled

## 2. `.htaccess` RewriteBase

Edit the first lines of `.htaccess` to match where the app lives:

```apache
RewriteBase /blogs/
```

Examples:

| Install path | RewriteBase |
|--------------|-------------|
| `public_html/blogs/` | `/blogs/` |
| Local XAMPP `htdocs/sisgainae/blogs/` | `/sisgainae/blogs/` |
| Blog is document root | `/` |

Wrong `RewriteBase` causes 404 on pretty URLs like `/blogs/my-slug`.

## 3. Environment variables

Create `.env` in the `blogs` folder (or set in cPanel → Environment / PHP-FPM):

```env
MONGO_URI=mongodb+srv://USER:PASS@cluster.mongodb.net/?appName=YourApp
MONGO_DB=aeblogs
SITE_PUBLIC_URL=https://sisgain.ae
BLOG_PUBLIC_PATH=/blogs
MEDIA_BASE_URL=https://blogbackend.sisgain.com
```

- **MONGO_URI** / **MONGO_DB** – MongoDB Atlas (allow your server IP in Atlas Network Access).
- **MEDIA_BASE_URL** – used when an image file is not on disk (legacy CDN). After you copy all `uploads/` and `authorImg/` to the server, images load from your domain instead.

Load `.env` in `config/config.php` if not already (use `vlucas/phpdotenv` or parse manually).

## 4. URL structure (no double `blogs/blogs`)

| Page | URL (app in `/blogs/`) |
|------|-------------------------|
| List | `https://sisgain.ae/blogs/` |
| Single post | `https://sisgain.ae/blogs/{slug}` |
| Category | `https://sisgain.ae/blogs/category/{slug}` |
| Admin | `https://sisgain.ae/blogs/blogs-admin` |

Locally (XAMPP): `http://localhost/sisgainae/blogs/{slug}` — one `blogs` is the folder name, not repeated in the path.

## 5. Deploy steps (cPanel-style)

1. Create MongoDB Atlas cluster + database `aeblogs`; import data or run `php scripts/import-sql-to-mongo.php`.
2. Upload files to `public_html/blogs/`.
3. SSH or Terminal: `cd public_html/blogs && composer install --no-dev`.
4. Set `.env` with production Mongo URI and URLs.
5. Set folder permissions: `uploads/`, `authorImg/`, `uploadsBodyImages/` writable (755 or 775).
6. Update `.htaccess` `RewriteBase` to `/blogs/`.
7. In Atlas → Network Access → add hosting server IP (or `0.0.0.0/0` temporarily for testing).
8. Test: `/blogs/`, `/blogs/cost-build-doctor-appointment-app-uae`, `/blogs/blogs-admin`.

## 6. Images (author / banner)

Paths in DB look like `/uploads/...webp` and `/authorImg/...webp`.

- Copy `uploads/`, `authorImg/`, `uploadsBodyImages/` from old server or use `MEDIA_BASE_URL=https://blogbackend.sisgain.com` until migrated.
- Filenames with spaces are URL-encoded automatically.

## 7. If MongoDB extension is missing

Shared hosting without `mongodb` cannot run this app as-is. Options:

- Switch to VPS / Cloudways / DigitalOcean with PHP + `mongodb` extension
- Ask host to enable `php_mongodb`
- Last resort: rewrite data layer to MySQL (not included in this project)

## 8. Security checklist

- Remove `display_errors` on production (already off when host is not localhost in `config/config.php`).
- Strong admin password in Atlas `users` collection.
- Do not commit `.env` with real passwords.
- Restrict Atlas IP whitelist to production server.
