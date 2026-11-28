# Hachalu Hundessa School of Informatics and Electrical Engineering Website

> Group assignment · SDLC-based web project
> Stack: HTML5, CSS3, Bootstrap 5, JavaScript, PHP 8, MySQL (XAMPP)

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Phase 1 – Planning](#2-phase-1--planning)
3. [Phase 2 – Requirements](#3-phase-2--requirements)
4. [Phase 3 – Design](#4-phase-3--design)
5. [Phase 4 – Implementation](#5-phase-4--implementation)
6. [Phase 5 – Testing](#6-phase-5--testing)
7. [Phase 6 – Deployment](#7-phase-6--deployment)
8. [Report Outline (for submission)](#8-report-outline-for-submission)
9. [Team Checklist](#9-team-checklist)

---

## 1. Project Overview

### 1.1 Background
The Hachalu Hundessa School of Informatics and Electrical Engineering needs an official website where students, applicants, staff, and the public can find reliable information about the school: its departments, programs, staff, news, and events.

> **TODO (team):** Collect real background info (history, departments, contact details) from the school office before filling in the About page. Do not invent facts.

### 1.2 Problem Statement
Information about the school is currently scattered across notice boards, social media, and word of mouth. There is no single, up-to-date online source. Announcements reach students late, and prospective students cannot easily learn about programs.

### 1.3 Objectives
**General objective:** Design and develop a responsive, dynamic website for the school with a simple admin panel for content management.

**Specific objectives:**
- Present the school, its departments, and programs clearly.
- Display staff profiles and contact information.
- Publish news, events, and announcements through an admin panel.
- Allow visitors to send messages through a contact form.
- Work well on mobile, tablet, and desktop.

### 1.4 Scope
**In scope**
- Public pages: Home, About, Departments, Department Detail, Staff, News, News Detail, Events, Contact.
- Admin panel: login/logout, dashboard, manage news, events, staff, departments, and view contact messages.

**Out of scope (future work)**
- Student portal, grades, online registration, payments, e-learning, multilingual (Afaan Oromo / Amharic) support.

### 1.5 Methodology
- **Development model:** Waterfall (each phase finished and reviewed before the next).
- **Data collection:** Short interviews with school staff, observation of the current notice system, review of existing school materials.

---

## 2. Phase 1 – Planning

### 2.1 Team Roles

| Member | Role | Responsibilities |
|---|---|---|
| Member 1 | Team Leader | Coordination, deadlines, final report compilation |
| Member 2 | Frontend Developer | Public page layouts (HTML/CSS/Bootstrap/JS) |
| Member 3 | Frontend Developer | Admin panel UI, responsiveness |
| Member 4 | Backend Developer | PHP logic, authentication, CRUD |
| Member 5 | Database Designer | Schema, ER diagram, sample data |
| Member 6 | Tester / Documentation | Test cases, report writing |

> With 4 members: merge the two frontend roles, and merge Database + Testing.

### 2.2 Tools

| Purpose | Tool |
|---|---|
| Editor | VS Code |
| Local server | XAMPP (Apache + MySQL + phpMyAdmin) |
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript |
| Backend | PHP 8 (PDO) |
| Database | MySQL |
| Version control | Git + GitHub |
| Diagrams | draw.io |
| Mockups | Figma (optional) |

**Recommended VS Code extensions:** PHP Intelephense, Live Server, Prettier, GitLens, Markdown Preview Mermaid Support.

### 2.3 Schedule (4 weeks)

| Week | Phase | Output |
|---|---|---|
| 1 | Planning + Requirements | This document, requirements list, use cases |
| 2 | Design | Sitemap, wireframes, database schema |
| 3 | Implementation | Working website + admin panel |
| 4 | Testing + Deployment | Test results, hosted site, final report |

### 2.4 Feasibility
- **Technical:** The team knows HTML/CSS/PHP/MySQL; all tools are free.
- **Economic:** Near-zero cost (free tools, free hosting).
- **Operational:** Admin panel lets non-technical staff update content.
- **Schedule:** Scope is limited to fit 4 weeks.

### 2.5 Risks

| Risk | Mitigation |
|---|---|
| Real school content arrives late | Use clearly marked placeholder content; replace later |
| Team members unavailable | Share code on GitHub so anyone can continue |
| Code conflicts | Each member works on separate files/branches |
| Data loss | Commit and push to GitHub daily |

---

## 3. Phase 2 – Requirements

### 3.1 Actors

| Actor | Description |
|---|---|
| Visitor | Students, applicants, parents, public. Browses site, sends messages |
| Admin | School staff member who manages website content |

### 3.2 Functional Requirements

**Visitor**
- FR1: View home page with highlights, latest news, and upcoming events.
- FR2: View information about the school (history, mission, vision).
- FR3: View list of departments and details of each department.
- FR4: View staff list, filter by department.
- FR5: View news list and read a full news article.
- FR6: View upcoming and past events.
- FR7: Send a message through the contact form.
- FR8: Search news by keyword.

**Admin**
- FR9: Log in and log out securely.
- FR10: View dashboard with counts (news, events, staff, messages).
- FR11: Add, edit, delete news (with image).
- FR12: Add, edit, delete events.
- FR13: Add, edit, delete staff (with photo).
- FR14: Add, edit, delete departments.
- FR15: View and delete contact messages; mark as read.
- FR16: Change own password.

### 3.3 Non-Functional Requirements
- **Usability:** Simple navigation; any page reachable within 3 clicks.
- **Responsiveness:** Works on screens from 360px (phones) to desktop.
- **Performance:** Pages load in under 3 seconds on a normal connection; images compressed.
- **Security:** Hashed passwords, prepared SQL statements, input validation, protected admin pages.
- **Compatibility:** Works on Chrome, Firefox, Edge.
- **Maintainability:** Shared header/footer files, clear folder structure, commented code.

### 3.4 Use Cases (summary)

```mermaid
flowchart LR
    V((Visitor)) --> UC1[View Home]
    V --> UC2[View Departments]
    V --> UC3[View Staff]
    V --> UC4[Read News]
    V --> UC5[View Events]
    V --> UC6[Send Contact Message]
    A((Admin)) --> UC7[Login]
    A --> UC8[Manage News]
    A --> UC9[Manage Events]
    A --> UC10[Manage Staff]
    A --> UC11[Manage Departments]
    A --> UC12[View Messages]
```

**Example use case description: Login**

| Item | Description |
|---|---|
| Use case | Admin Login |
| Actor | Admin |
| Precondition | Admin account exists |
| Main flow | 1. Admin opens `/admin/login.php` 2. Enters username and password 3. System verifies credentials 4. System redirects to dashboard |
| Alternate flow | Wrong credentials → error message shown, stay on login page |
| Postcondition | Admin session started |

---

## 4. Phase 3 – Design

### 4.1 Architecture
Three-tier architecture:

```
[ Browser (HTML/CSS/JS) ]  <-->  [ Apache + PHP (logic) ]  <-->  [ MySQL (data) ]
     Presentation                    Application                     Data
```

### 4.2 Sitemap

```
Home
├── About
├── Departments
│   └── Department Detail
├── Staff
├── News
│   └── News Detail
├── Events
├── Contact
└── Admin (hidden link)
    ├── Login
    ├── Dashboard
    ├── News (list / add / edit)
    ├── Events (list / add / edit)
    ├── Staff (list / add / edit)
    ├── Departments (list / add / edit)
    ├── Messages
    └── Change Password
```

### 4.3 Page Layout (Wireframe Description)

**Every public page**
```
+--------------------------------------------------+
| Top bar: phone | email                           |
| Logo + School name        | Nav menu             |
+--------------------------------------------------+
|                 PAGE CONTENT                     |
+--------------------------------------------------+
| Footer: About | Quick links | Contact | © year   |
+--------------------------------------------------+
```

**Home page sections:** Hero banner with school name and call-to-action → Short welcome/about → Departments cards → Latest 3 news → Upcoming events → Quick stats → Contact strip.

### 4.4 Design Guidelines
- **Colors (suggested, adjust to school branding):** Primary dark blue `#0B3D91`, accent gold `#F2A900`, light background `#F7F9FC`, text `#222`.
- **Font:** One clean sans-serif font (e.g. *Poppins* or *Inter* from Google Fonts).
- **Components:** Bootstrap navbar, cards, grid, modals, forms.
- **Images:** Compressed, max ~200 KB each.

### 4.5 Departments (confirm with school)

> **TODO (team):** Confirm the actual department list with the school. Examples of departments commonly found in such schools: Computer Science, Information Technology, Information Systems, Software Engineering, Electrical and Computer Engineering.

### 4.6 Database Design

**Tables:** `admins`, `departments`, `staff`, `news`, `events`, `messages`

```mermaid
erDiagram
    DEPARTMENTS ||--o{ STAFF : has
    ADMINS ||--o{ NEWS : writes
    ADMINS ||--o{ EVENTS : creates

    ADMINS {
        int id PK
        varchar username
        varchar password_hash
        varchar full_name
        datetime created_at
    }
    DEPARTMENTS {
        int id PK
        varchar name
        varchar slug
        text description
        varchar head_name
        varchar image
    }
    STAFF {
        int id PK
        int department_id FK
        varchar full_name
        varchar title
        varchar email
        varchar photo
    }
    NEWS {
        int id PK
        int admin_id FK
        varchar title
        text body
        varchar image
        datetime published_at
    }
    EVENTS {
        int id PK
        int admin_id FK
        varchar title
        text description
        varchar location
        datetime event_date
    }
    MESSAGES {
        int id PK
        varchar name
        varchar email
        varchar subject
        text message
        tinyint is_read
        datetime created_at
    }
```

**SQL schema** – save as `database/schema.sql` and import via phpMyAdmin:

```sql
CREATE DATABASE IF NOT EXISTS hhsiee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hhsiee_db;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    head_name VARCHAR(100),
    image VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT,
    full_name VARCHAR(100) NOT NULL,
    title VARCHAR(100),
    email VARCHAR(100),
    photo VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image VARCHAR(255),
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(150),
    event_date DATETIME NOT NULL,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

**Creating the first admin:** don't insert a plain password. Run this once in a temporary PHP file, copy the hash into phpMyAdmin, then delete the file:

```php
<?php echo password_hash('ChangeMe123!', PASSWORD_DEFAULT);
```

```sql
INSERT INTO admins (username, password_hash, full_name)
VALUES ('admin', 'PASTE_HASH_HERE', 'Site Administrator');
```

---

## 5. Phase 4 – Implementation

### 5.1 Folder Structure

```
hhsiee-website/
├── index.php
├── about.php
├── departments.php
├── department.php          # ?slug=computer-science
├── staff.php
├── news.php
├── news-detail.php         # ?id=1
├── events.php
├── contact.php
│
├── includes/
│   ├── config.php          # DB credentials, site settings
│   ├── db.php              # PDO connection
│   ├── functions.php       # helpers (escape, redirect, upload)
│   ├── header.php
│   └── footer.php
│
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── change-password.php
│   ├── messages.php
│   ├── news/      (index.php, create.php, edit.php, delete.php)
│   ├── events/    (index.php, create.php, edit.php, delete.php)
│   ├── staff/     (index.php, create.php, edit.php, delete.php)
│   ├── departments/ (index.php, create.php, edit.php, delete.php)
│   └── includes/
│       ├── auth.php        # session check
│       ├── admin-header.php
│       └── admin-footer.php
│
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
│
├── uploads/                # user-uploaded images (news, staff)
├── database/schema.sql
├── docs/PROJECT.md         # this file
└── README.md
```

### 5.2 Setup Steps
1. Install XAMPP and start **Apache** and **MySQL**.
2. Clone the repo into `C:\xampp\htdocs\hhsiee-website`.
3. Open `http://localhost/phpmyadmin` → Import → `database/schema.sql`.
4. Edit `includes/config.php` with DB settings.
5. Create the first admin (see 4.6).
6. Visit `http://localhost/hhsiee-website`.

### 5.3 Core Files

**`includes/config.php`**
```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hhsiee_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'Hachalu Hundessa School of Informatics and Electrical Engineering');
define('BASE_URL', 'http://localhost/hhsiee-website/');
```

**`includes/db.php`**
```php
<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed.');
}
```

**`includes/functions.php`**
```php
<?php
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function upload_image($file, $folder = 'uploads/') {
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > 2 * 1024 * 1024) return null;           // 2 MB max
    $type = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$type])) return null;
    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$type];
    $target = __DIR__ . '/../' . $folder . $name;
    return move_uploaded_file($file['tmp_name'], $target) ? $name : null;
}
```

**`admin/includes/auth.php`** (include at the top of every admin page)
```php
<?php
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: /hhsiee-website/admin/login.php');
    exit;
}
```

**`admin/login.php`** (logic part)
```php
<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        redirect('dashboard.php');
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!-- Bootstrap login form here; show <?= e($error) ?> if not empty -->
```

**Example: listing latest news on `index.php`**
```php
<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$news = $pdo->query('SELECT id, title, image, published_at FROM news ORDER BY published_at DESC LIMIT 3')->fetchAll();
include 'includes/header.php';
?>
<section class="container py-5">
  <h2 class="mb-4">Latest News</h2>
  <div class="row g-4">
    <?php foreach ($news as $item): ?>
      <div class="col-md-4">
        <div class="card h-100">
          <?php if ($item['image']): ?>
            <img src="uploads/<?= e($item['image']) ?>" class="card-img-top" alt="<?= e($item['title']) ?>">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= e($item['title']) ?></h5>
            <small class="text-muted"><?= date('M d, Y', strtotime($item['published_at'])) ?></small>
            <a href="news-detail.php?id=<?= (int)$item['id'] ?>" class="stretched-link"></a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
```

### 5.4 Coding Rules (whole team)
- Always use **prepared statements** (`$pdo->prepare(...)`) — never put `$_POST`/`$_GET` directly into SQL.
- Always print user data with `e()` to prevent XSS.
- Put `require 'includes/auth.php'` at the top of **every** admin page.
- Use shared `header.php` / `footer.php`; do not copy navbars into each page.
- File names: lowercase with hyphens (`news-detail.php`).
- Comment any non-obvious code.
- Never commit real passwords.

### 5.5 Git Workflow
```bash
git clone https://github.com/<team>/hhsiee-website.git
git checkout -b feature/news-admin      # one branch per feature
# ...work...
git add .
git commit -m "Add news create and edit pages"
git push origin feature/news-admin
# open a Pull Request on GitHub, team leader merges
```
Pull from `main` before starting work each day: `git pull origin main`.

### 5.6 Task Assignment

| Task | Owner | Status |
|---|---|---|
| Header, footer, style.css | Frontend 1 | ☐ |
| Home, About, Contact pages | Frontend 1 | ☐ |
| Departments, Staff, News, Events pages | Frontend 2 | ☐ |
| Database schema + sample data | Database | ☐ |
| config, db, functions | Backend | ☐ |
| Admin login / logout / auth | Backend | ☐ |
| Admin CRUD: News, Events | Backend | ☐ |
| Admin CRUD: Staff, Departments | Backend + Frontend 2 | ☐ |
| Contact form + Messages page | Backend | ☐ |
| Testing + Report | Tester / Docs | ☐ |

---

## 6. Phase 5 – Testing

### 6.1 Testing Types
- **Unit testing:** Test each page/function on its own (e.g. login, upload).
- **Integration testing:** Admin adds news → appears on public News page.
- **System testing:** Whole site works end to end.
- **Usability testing:** Ask 3–5 classmates to use the site and give feedback.
- **Compatibility testing:** Chrome, Firefox, Edge; phone and desktop.

### 6.2 Test Cases

| ID | Test | Steps | Expected Result | Result |
|---|---|---|---|---|
| TC01 | Valid login | Enter correct username/password | Redirect to dashboard | ✅ Pass (2026-11-28) |
| TC02 | Invalid login | Enter wrong password | Error message, stay on login | ✅ Pass (2026-11-28) |
| TC03 | Protected page | Open `admin/dashboard.php` without login | Redirect to login | ✅ Pass (2026-11-28) |
| TC04 | Add news | Fill form with title, body, image | News saved, shows on site | ✅ Pass (2026-11-28) |
| TC05 | Add news empty | Submit with empty title | Validation error | ✅ Pass (2026-11-28) |
| TC06 | Invalid image | Upload `.exe` or `.pdf` as image | Upload rejected | ✅ Pass (2026-11-28) |
| TC07 | Edit staff | Change staff title | Updated on Staff page | ✅ Pass (2026-11-28) |
| TC08 | Delete event | Delete an event | Removed from list and site | ✅ Pass (2026-11-28) |
| TC09 | Contact form | Submit valid message | Success message; appears in admin Messages | ✅ Pass (2026-11-28) |
| TC10 | Contact invalid email | Enter `abc` as email | Validation error | ✅ Pass (2026-11-28) |
| TC11 | SQL injection | Enter `' OR 1=1 --` in login | Login fails | ✅ Pass (2026-11-28) |
| TC12 | XSS | Submit `<script>alert(1)</script>` in contact form | Shown as text, no alert | ✅ Pass (2026-11-28) |
| TC13 | Mobile view | Open site at 375px width | Layout adapts, menu collapses | ⏳ Markup OK — needs manual check at 375px |
| TC14 | Broken links | Click every nav link | All pages load, no 404 | ✅ Pass (2026-11-28) |
| TC15 | Logout | Click logout, press Back | Cannot access admin pages | ✅ Pass (2026-11-28) |

---

## 7. Phase 6 – Deployment

### 7.1 Option A – Free Hosting (for demo)
1. Create an account on a free PHP/MySQL host (e.g. InfinityFree).
2. Create a MySQL database in the hosting panel; note host, name, user, password.
3. Export local DB: phpMyAdmin → Export → SQL.
4. Import the SQL file into the hosting phpMyAdmin.
5. Update `includes/config.php` with hosting DB details and new `BASE_URL`.
6. Upload project files to `htdocs/` via the file manager or FTP (FileZilla).
7. Make sure `uploads/` is writable.
8. Visit the live URL and re-run key test cases (TC01, TC04, TC09, TC13).

### 7.2 Option B – Local Demo
Run on XAMPP on a team laptop during presentation. Keep a backup copy of the project and the `.sql` file on a flash drive.

### 7.3 Before Going Live
- Change the default admin password.
- Turn off PHP error display in production.
- Remove test/temporary files (e.g. the password-hash script).
- Replace all placeholder content with real school information.

---

## 8. Report Outline (for submission)

1. **Introduction** – background, problem statement, objectives, scope
2. **Planning** – team roles, tools, schedule, feasibility
3. **Requirements** – actors, functional & non-functional requirements, use case diagram
4. **Design** – architecture, sitemap, wireframes/screenshots, ER diagram
5. **Implementation** – folder structure, key code snippets, screenshots
6. **Testing** – test cases and results
7. **Deployment** – how and where it's hosted
8. **Conclusion & Future Work**
9. **References**

---

## 9. Team Checklist

- [ ] GitHub repo created, all members added
- [ ] XAMPP installed on all machines
- [ ] Real school info collected (about, departments, contacts)
- [ ] Database imported, first admin created
- [ ] All public pages done
- [ ] Admin panel done
- [ ] Test cases executed and recorded
- [ ] Site deployed / demo ready
- [ ] Report written and reviewed
- [ ] Presentation slides prepared
