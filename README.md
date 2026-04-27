# Laravel Tasks

Three practice tasks — a products CRUD, a post system with auth and roles, and two PHP algorithm problems.

---

## Task 1 — Products CRUD

Folder: `PRODUCTS-CRUD/`

Basic CRUD app for managing products. Built with Laravel and Blade.

**Database**

The `products` table has `name`, `price` (decimal), and `description` columns.

**How it works**

- `ProductController` handles all 7 actions: list, create, store, show, edit, update, delete
- Validation runs on every create/update — name, price, and description are all required
- Four views: product list, add form, single product page, edit form

**Routes**

```
GET    /                     list all products
GET    /products/create       show create form
POST   /products              save new product
GET    /products/{id}         show one product
GET    /products/{id}/edit    show edit form
PUT    /products/{id}         update product
GET    /products/{id}/delete  delete product
```

**Setup**

```bash
cd PRODUCTS-CRUD
composer install
cp .env.example .env
php artisan key:generate
# set DB credentials in .env
php artisan migrate
php artisan serve
```

---

## Task 2 — Post System with Auth and Roles

Folder: `POST-SYSTEM/`

Users register as either an admin or an author. Each role sees a different dashboard and has different permissions.

**Auth**

- Register with name, email, role (admin or author), and password
- After login or register, the user is sent to their role's dashboard
- `AuthController` handles register, login, and logout

**Roles**

- Authors can create posts and only see their own posts
- Admins see all posts with the author's name and are the only ones who can delete

**Models**

- `User` has a `role` column, a `posts()` relationship, and an `isAdmin()` method
- `Post` belongs to a user — deleting a user cascades and removes their posts too

**Views**

```
auth/login.blade.php
auth/register.blade.php
posts/create.blade.php
admin/dashboard.blade.php
author/dashboard.blade.php
layout.blade.php
```

**Routes**

```
GET    /register           show register form   (guest)
POST   /register           register             (guest)
GET    /login              show login form      (guest)
POST   /login              login                (guest)
POST   /logout             logout               (auth)
GET    /admin/dashboard    admin dashboard      (auth, admin only)
GET    /author/dashboard   author dashboard     (auth, authors only)
GET    /posts/create       create post form     (auth)
POST   /posts              save post            (auth)
DELETE /posts/{post}       delete post          (auth, admin only)
```

**Setup**

```bash
cd POST-SYSTEM
composer install
cp .env.example .env
php artisan key:generate
# set DB credentials in .env
php artisan migrate
php artisan serve
```

---

## Task 3 — Logical Questions

Folder: `LOGICAL QUESTIONS/`

Two algorithm problems written in plain PHP, each with test cases at the bottom of the file.

**Problem 1 — Longest Substring Without Repeating Characters** (`LogicalProblem1.php`)

Sliding window approach. Two pointers track the current window, and a map stores the last seen index of each character. When a repeat is found inside the window, the left pointer jumps past it. Runs in O(n).

```
"abcabcbb"  →  3
"bbbbb"     →  1
"pwwkew"    →  3
""          →  0
"abcdef"    →  6
```

**Problem 2 — Group Anagrams** (`LogicalProblem2.php`)

Sort each word's characters to get a key — all anagrams produce the same key. Group words by that key and return the groups. Runs in O(n * k log k).

```
["eat","tea","tan","ate","nat","bat"]  →  [eat,tea,ate] [tan,nat] [bat]
["listen","silent","enlist","inlets","google"]  →  [listen,silent,enlist,inlets] [google]
["abc","bca","cab","xyz","zyx","hello"]  →  [abc,bca,cab] [xyz,zyx] [hello]
```

**Run**

```bash
cd "LOGICAL QUESTIONS"
php LogicalProblem1.php
php LogicalProblem2.php
```

---

## Stack

- PHP 8.x / Laravel 11
- MySQL
- Blade
