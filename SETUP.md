# SISGAIN Blog – Core PHP + MySQL

## Database structure (MySQL – database: `ae_blog_db`)

### `users` (only 2 fields)
```json
{
  "email": "admin@sisgain.ae",
  "password": "$2y$10$..." 
}
```
Insert user in Atlas or run: `php scripts/seed-user.php admin@sisgain.ae YourPassword`

### `posts`
| Field | Type |
|-------|------|
| legacy_id | int (same as old MySQL `id`) |
| keywords, title, description | string |
| banner_image, url, authorName, authorImg | string |
| content | string (HTML) |
| slug | string |
| createdDate | date |
| status | `enabled` \| `disabled` |
| category_id | int (matches categories.legacy_id) |
| faqs | string (JSON) or null |

### `categories`
| Field | Type |
|-------|------|
| legacy_id | int |
| name | string |
| slug | string |
| created_at | date |

### `body_images`
| Field | Type |
|-------|------|
| legacy_id | int |
| image_path | string e.g. `/uploadsBodyImages/file.webp` |
| created_at | date |

### `comments` (optional, for future use)
| Field | Type |
|-------|------|
| post_id | int |
| name, email, comment | string |
| created_at | date |

## Requirements
1. PHP 8.x with **PDO MySQL** enabled in `C:\xampp\php\php.ini`:
   ```ini
   extension=pdo_mysql
   ```

2. Composer dependencies (already in project):
   ```bash
   composer install
   ```

3. Apache `mod_rewrite` enabled; app URL example:
   `http://localhost/sisgainae/blogs/`

4. Update `.htaccess` `RewriteBase` if your path differs.

## Routes (same as React)
| URL | Page |
|-----|------|
| `/blogs` | Blog list |
| `/blogs/{slug}` | Single post |
| `/blogs/category/{slug}` | Category |
| `/blogs-admin` | Admin login |
| `/admin/dashboard` | Dashboard |
| `/admin/blogmanage` | Manage posts |
| `/admin/posts` | Add post |
| `/api/*` | JSON API |

## Default admin user
Create in MySQL `users` table (or run):
`php scripts/seed-user.php your@email.com yourpassword`
