# BizSupply – B2B Wholesale Stationery Marketplace

BizSupply is a full-stack, database-driven B2B wholesale stationery marketplace built with **Laravel 12**, **MySQL**, **Tailwind CSS**, **Blade**, **Lucide Icons**, **Chart.js**, and **Fetch API AJAX**. It connects stationery manufacturers, wholesalers, distributors, and retail/corporate buyers across India with tiered bulk pricing slabs, structured RFQ inquiry/quotation workflows, and multi-vendor order management.

---

## Key Features

### Public Storefront
- Responsive marketplace homepage with search bar, featured categories, featured & popular wholesale deals, verified supplier showcase, How It Works, and registration CTAs.
- **AJAX Product Catalog**: Live keyword/SKU/brand search, category filtering, price-range filtering, MOQ filtering, sorting, and dynamic AJAX pagination without page reloads.
- **Product Details**: Image gallery, bulk pricing slab table, **live AJAX bulk price & GST calculator**, wishlist toggle, buyer inquiry modal, technical specifications, and verified buyer reviews.
- **Supplier Directory & Storefronts**: Filter verified Indian suppliers by business type and location.
- **Database-backed Contact Us & About Us** pages.

### Buyer Portal (`/buyer/*`)
- Registration & login with automatic company profile linking.
- **AJAX Inquiry & Quotation Workflow**: Submit bulk RFQs directly from product pages, review received quotations, compare multiple quotations side-by-side, accept/reject offers via AJAX, and convert accepted quotations into confirmed orders in a single database transaction.
- **Bulk Procurement Cart**: Add to cart, update quantities with automatic slab recalculation, remove items via AJAX, and place multi-supplier bulk orders with shipping address & payment method selection.
- Order history, live status progress tracker, order cancellation, and product review submission.
- Dynamic buyer dashboard statistics via AJAX & wishlist management.

### Supplier Portal (`/supplier/*`)
- Company profile management with GST/PAN details, logo/banner uploads, and admin verification status.
- **Product & Inventory Management**: Create, edit, and delete products via AJAX; configure Minimum Order Quantities (MOQ), GST%, HSN codes, technical specifications, and **tiered bulk pricing slabs**.
- **AJAX Multi-Image Upload** with real-time progress bar (`XMLHttpRequest`) and instant image removal.
- Receive buyer inquiries, respond with itemized quotations (unit price, available quantity, shipping, delivery days, validity, T&C) via AJAX.
- Manage wholesale orders and update fulfillment statuses (`pending → confirmed → processing → packed → shipped → delivered`) via AJAX.
- Supplier sales analytics dashboard with **Chart.js**.

### Admin Portal (`/admin/*`)
- **Control Tower Dashboard**: Dynamic KPI cards loaded via AJAX and Chart.js monthly user registration & revenue charts.
- **Verification & Governance**: Approve/reject supplier accounts and product listings via AJAX, toggle featured products, manage categories, suspend/activate buyers, monitor inquiries/quotations/orders, update payment settlement statuses, and moderate reviews.

---

## Tech Stack
- **Backend**: PHP 8.2+, Laravel 12, MySQL 8.0, Eloquent ORM, Form Requests, Middleware, Policies & Gates, Service Layer, Database Transactions
- **Frontend**: Laravel Blade Components, Tailwind CSS v4 (Vite), Vanilla JavaScript + Fetch API AJAX, Lucide Icons, Chart.js

---

## Installation & Setup

### Prerequisites
- PHP 8.2+ (with `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2.x
- MySQL 8.0+
- Node.js 20+ & npm

### Steps
1. **Configure Environment**
   ```bash
   cp .env.example .env
   ```
   Update `.env` with your MySQL credentials:
   ```env
   APP_NAME=BizSupply
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bizsupply
   DB_USERNAME=root
   DB_PASSWORD=
   FILESYSTEM_DISK=public
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Generate Application Key & Storage Symlink**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

4. **Create MySQL Database, Run Migrations & Seed Sample Data**
   ```sql
   CREATE DATABASE bizsupply CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   ```bash
   php artisan migrate --seed
   ```

5. **Build Frontend Assets & Start Server**
   ```bash
   npm run build
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## Development Demo Credentials

All seeded demo accounts use the password: **`password`**

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Vikram Deshpande | `admin@bizsupply.in` | `password` |
| **Supplier (Paper)** | Suresh Mehta (Navneet Paper Mills Pvt. Ltd.) | `sales@navneetpaper.in` | `password` |
| **Supplier (Pens)** | Anand Kapoor (Kapoor Writing Instruments Co.) | `orders@luxorwriting.in` | `password` |
| **Supplier (Office)** | Harpreet Singh (Ludhiana Office Essentials Ltd.) | `b2b@kangarooffice.in` | `password` |
| **Supplier (Packaging)** | Prakash Kulkarni (Deshmukh Packaging & Tapes) | `trade@deshmukhpackaging.in` | `password` |
| **Supplier (Files/Boards)** | Ramesh Agarwal (Bharat Stationery Emporium) | `wholesale@bharatstationery.in` | `password` |
| **Buyer** | Aarti Joshi (Vidya Books & Stationery Mart) | `procurement@vidyabooks.in` | `password` |
| **Buyer** | Manoj Tiwari (Sharma Retail Stationers) | `purchase@sharmamart.in` | `password` |

---

## Automated Tests

Run the PHPUnit test suite covering authentication, role authorization, product CRUD, AJAX search/filtering, bulk slab pricing, inquiries, quotations, cart checkout, order conversion, and admin approvals:

```bash
php artisan test
```
