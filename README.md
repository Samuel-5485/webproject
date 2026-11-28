# Hachalu Hundessa School of Informatics and Electrical Engineering Website

Group assignment: a responsive school website with a simple admin panel.

- **Stack:** HTML5, CSS3, Bootstrap 5 (CDN), vanilla JavaScript, PHP 8 (PDO), MySQL
- **Runs on:** XAMPP (Apache + MySQL + phpMyAdmin)
- **Full specification:** [docs/PROJECT.md](docs/PROJECT.md)

> All content in the sample data is placeholder text marked
> "TODO: replace with real school info". Do not publish it as real information.

---

## Setup on XAMPP (Windows)

1. **Install XAMPP** (PHP 8.x) and open the XAMPP Control Panel.
   Start **Apache** and **MySQL**.

2. **Put the project in htdocs.** The folder must be named `hhsiee-website`:
   ```
   C:\xampp\htdocs\hhsiee-website
   ```
   Either clone the repo there:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/<team>/hhsiee-website.git
   ```
   or copy the project folder there.

3. **Create the database.**
   - Open http://localhost/phpmyadmin
   - Click **Import** → choose `database/schema.sql` → **Go**.
     This creates the `hhsiee_db` database and all tables.
   - (Optional, recommended for development) Click the `hhsiee_db` database →
     **Import** → choose `database/sample-data.sql` → **Go**.
     This adds placeholder departments, staff, news, events and one test message.

   > Importing `schema.sql` twice fails because the tables already exist.
   > To start over, drop the `hhsiee_db` database in phpMyAdmin first.

4. **Check the settings** in `includes/config.php`.
   The defaults match a fresh XAMPP install (user `root`, empty password).
   If your MySQL has a password, or your folder name is different, change
   `DB_PASS` / `BASE_URL` there.

5. **Create the first admin account.** Never store a plain password in the database.
   1. Create a temporary file `C:\xampp\htdocs\hhsiee-website\make-hash.php`:
      ```php
      <?php echo password_hash('ChangeMe123!', PASSWORD_DEFAULT);
      ```
   2. Open http://localhost/hhsiee-website/make-hash.php and copy the long text
      it prints (starts with `$2y$`).
   3. In phpMyAdmin, select `hhsiee_db` → **SQL** tab, and run:
      ```sql
      INSERT INTO admins (username, password_hash, full_name)
      VALUES ('admin', 'PASTE_HASH_HERE', 'Site Administrator');
      ```
   4. **Delete `make-hash.php`.**
   5. After logging in, change the password via *Change Password*.

6. **Open the site:** http://localhost/hhsiee-website/
   Admin panel: http://localhost/hhsiee-website/admin/login.php

### Notes

- **Uploads:** images are saved in `uploads/`. The folder must be writable by
  Apache (on Windows/XAMPP it is by default). Uploaded files are not committed
  to Git (see `.gitignore`).
- **Image rules:** JPG, PNG or WEBP only, max 2 MB. Files get a random name.
- **fileinfo extension:** image type checking uses PHP's `fileinfo` extension,
  which is enabled in XAMPP by default. If you see
  "Call to undefined function mime_content_type()", open
  `C:\xampp\php\php.ini`, remove the `;` in front of `extension=fileinfo`,
  and restart Apache.
- **Linux/macOS XAMPP:** the htdocs folder is `/opt/lampp/htdocs`
  (Linux) or `/Applications/XAMPP/htdocs` (macOS). On Linux, make `uploads/`
  writable: `chmod 777 uploads` (local development only).

---

## Folder structure

```
hhsiee-website/
├── index.php, about.php, departments.php, department.php, staff.php,
│   news.php, news-detail.php, events.php, contact.php   (public pages)
├── includes/        config.php, db.php, functions.php, header.php, footer.php
├── admin/           login, logout, dashboard, change-password, messages
│   ├── news/ events/ staff/ departments/   (index, create, edit, delete)
│   └── includes/    auth.php, admin-header.php, admin-footer.php
├── assets/          css/style.css, js/main.js, images/
├── uploads/         user-uploaded images
├── database/        schema.sql, sample-data.sql
└── docs/PROJECT.md  full project specification
```

## Coding rules (summary – see docs/PROJECT.md 5.4)

- Always use prepared statements; never put `$_POST` / `$_GET` directly into SQL.
- Print every user/database value with `e()`.
- `require` `admin/includes/auth.php` at the top of every admin page.
- Use the shared header/footer files; don't copy the navbar into pages.
- File names: lowercase with hyphens.

## Before going live

- Change the default admin password.
- In `includes/config.php`, set `display_errors` to `0`.
- Remove temporary files (e.g. `make-hash.php`).
- Replace all placeholder content with real school information.
