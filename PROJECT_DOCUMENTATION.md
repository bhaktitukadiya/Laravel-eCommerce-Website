# 🛍️ YourWish Luxury E-Commerce Platform — Comprehensive Project Documentation

---

## 📖 Table of Contents
1. [Executive Summary](#1-executive-summary)
2. [Technology Stack & Architecture](#2-technology-stack--architecture)
3. [System Architecture Diagram](#3-system-architecture-diagram)
4. [Core Modules & Features](#4-core-modules--features)
   - [A. Storefront & Catalog Browsing](#a-storefront--catalog-browsing)
   - [B. Shopping Cart & Checkout with Promo Engine](#b-shopping-cart--checkout-with-promo-engine)
   - [C. Payment Gateway Suite (Razorpay & Direct UPI)](#c-payment-gateway-suite-razorpay--direct-upi)
   - [D. Verified-Only Customer Review System](#d-verified-only-customer-review-system)
   - [E. GST Compliant Tax Invoice Generator](#e-gst-compliant-tax-invoice-generator)
   - [F. Admin Management Portal & Control Panel](#f-admin-management-portal--control-panel)
5. [Database Architecture & Entity Relationships](#5-database-architecture--entity-relationships)
6. [API & Web Routes Reference](#6-api--web-routes-reference)
7. [Installation, Configuration & Deployment](#7-installation-configuration--deployment)
8. [Security & Performance Best Practices](#8-security--performance-best-practices)

---

## 1. Executive Summary

**YourWish (The Hanger)** is an enterprise-grade, luxury fashion & lifestyle e-commerce web application built on **Laravel 12** and **PHP 8.2+**. The platform delivers a seamless, mobile-optimized omnichannel shopping experience with luxury UI aesthetics, robust multi-channel payment integrations (Razorpay, Direct UPI QR & App Intent), compliant Indian GST tax invoicing, verified-only customer reviews, and comprehensive administrative governance.

### 🌟 Key Highlights
- **Universal Route Resolution**: Supports both SEO-friendly semantic slugs and legacy numeric product IDs seamlessly.
- **Dual Payment Engine**: Official Razorpay SDK integration (Cards, NetBanking, Wallets) paired with Direct Zero-Fee UPI QR code and deep-link payment automation.
- **Automated GST Tax Invoicing**: Intelligent Intra-State (CGST 9% + SGST 9%) and Inter-State (IGST 18%) tax computation, itemized HSN codes, Indian number-to-words currency conversion, and dedicated A4 print stylesheet.
- **Fraud-Proof Review Ecosystem**: Public review forms are restricted; only authenticated customers with verified `delivered` orders can rate and review purchased items.
- **Real-Time Checkout Promo Engine**: Instant AJAX coupon code validation, discount calculation, and one-click removal directly on the checkout page.

---

## 2. Technology Stack & Architecture

| Layer | Technologies / Packages |
| :--- | :--- |
| **Backend Framework** | Laravel 12.x (PHP 8.2+) |
| **Database** | MySQL 8.0+ / SQLite (Testing) |
| **Frontend Templates** | Blade Templating Engine, Bootstrap 5.3, CoreUI 5, FontAwesome 6 |
| **Client-Side Scripts** | Vanilla JavaScript (ES6+), QRCode.js, Razorpay Checkout JS v1 |
| **Payment Gateway** | Official `razorpay/razorpay` PHP SDK (`Razorpay\Api\Api`), HMAC SHA-256 |
| **Access Control** | Spatie Laravel Permission (`spatie/laravel-permission`) |
| **Authentication** | Laravel Breeze & Laravel Socialite (Google, Facebook OAuth) |
| **Asset Storage** | Local Public Disk (`storage/app/public` symlinked to `public/storage`) |

---

## 3. System Architecture Diagram

```mermaid
graph TD
    User([Customer / User])
    Admin([Store Administrator])

    subgraph Frontend Storefront
        Home[Home / Catalog / Filters]
        ProductDetail[Product Detail Page]
        Cart[Cart & Promo Engine]
        Checkout[Checkout Page]
        InvoiceView[GST Tax Invoice View]
        CustomerOrders[Customer Order History]
    end

    subgraph Payment Processing
        RzpGateway[Razorpay Payment Gateway]
        DirectUpi[Direct UPI QR & App Intent]
        COD[Cash on Delivery]
    end

    subgraph Backend Core (Laravel 12)
        Router[Route Resolution Engine]
        ShopCtrl[Shop & Product Controllers]
        CartCtrl[Cart & Checkout Controllers]
        PayCtrl[Razorpay & UPI Controllers]
        InvCtrl[GST Invoice Controller]
        AdminCtrl[Admin Management Controllers]
    end

    subgraph Database
        DB[(MySQL Database)]
    end

    User --> Home
    Home --> ProductDetail
    ProductDetail --> Cart
    Cart --> Checkout
    Checkout --> RzpGateway
    Checkout --> DirectUpi
    Checkout --> COD

    RzpGateway --> PayCtrl
    DirectUpi --> PayCtrl
    COD --> CartCtrl

    PayCtrl --> DB
    CartCtrl --> DB
    ShopCtrl --> DB
    InvCtrl --> DB

    User --> CustomerOrders
    CustomerOrders --> InvoiceView
    InvCtrl --> InvoiceView

    Admin --> AdminCtrl
    AdminCtrl --> DB
```

---

## 4. Core Modules & Features

### A. Storefront & Catalog Browsing
- **Luxury Underline Tab Interface**: Custom tab styling (`.th-product-tabs`) providing clean 2px active indicator lines without visual box border collision.
- **Deep-Link Auto Tab Switching**: Clicking `(X customer reviews)` anywhere on the product page instantly focuses and activates the **Customer Reviews** tab.
- **Flexible Route Model Binding**: Customized `resolveRouteBinding()` in `Product.php` ensures `/cart/add/828` and `/products/luxury-shirt-828` resolve with 100% reliability.

### B. Shopping Cart & Checkout with Promo Engine
- **Session-Persistent Cart**: Database-backed cart storage for authenticated users and cookie session binding for guests.
- **Inline Checkout Promo Code Box**:
  - Live AJAX validation for promo codes (`/checkout/coupon/apply`).
  - Automatically calculates percentage-based or flat currency discounts.
  - One-click coupon removal (`/checkout/coupon/remove`).
  - Enforces minimum purchase order values and maximum discount caps.

### C. Payment Gateway Suite (Razorpay & Direct UPI)
- **1. Razorpay Official SDK Integration**:
  - Creates server-side orders via `Razorpay\Api\Api`.
  - Verifies payment authenticity via SDK `verifyPaymentSignature` with bulletproof fallback HMAC SHA-256 verification.
  - Automatically transitions orders to `payment_status: paid` and `order_status: processing`.
- **2. Direct UPI QR & Mobile App Intent (Zero Fee)**:
  - Generates standard UPI URI: `upi://pay?pa={upi_id}&pn={name}&am={amount}&tn={order_no}&tr={order_no}&cu=INR`.
  - Client-side Canvas QR generation via `qrcode.min.js` (eliminates external API failure points).
  - Deep-link mobile button to open GPay, PhonePe, Paytm, or BHIM directly on iOS/Android.
  - Customer UTR submission form (12-digit bank reference) for manual or automated reconciliation.
- **3. Admin Gateway Management**:
  - Configurable via **Admin &rarr; Settings &rarr; Payment Gateway Management** (`/admin/settings/payment`).

### D. Verified-Only Customer Review System
- **Anti-Spam Verification**: Public review forms are disabled on the product page.
- **Delivered Order Prerequisite**: Reviews can only be submitted by logged-in customers for products in orders marked as `delivered`.
- **Interactive Star Rating & Comments**: Ratings (1 to 5 stars) and feedback comments are moderated from the Admin Control Panel.

### E. GST Compliant Tax Invoice Generator
- **Tax Rules Implemented**:
  - **Intra-State Supply (e.g. Gujarat &rarr; Gujarat)**: Splits 18% GST into **CGST 9%** and **SGST 9%**.
  - **Inter-State Supply (e.g. Gujarat &rarr; Other States)**: Applies full **IGST 18%**.
- **Tax Calculation Formula**:
  $$\text{Taxable Value} = \frac{\text{Gross Amount}}{1 + (\text{GST Rate} / 100)}$$
  $$\text{Tax Amount} = \text{Gross Amount} - \text{Taxable Value}$$
- **Key Invoice Elements**:
  - Seller Legal Name, Registered Address, GSTIN, PAN, State Code (`24` for Gujarat).
  - Buyer Billing and Shipping addresses with Place of Supply.
  - Itemized table with HSN codes (`6203`), Unit Price, Quantity, Taxable Value, Tax Rates, and Total.
  - Automatic Number-to-Words translation (e.g. *"Two Hundred and Twenty-Six Rupees and Ninety-Three Paise Only"*).
  - Print-optimized CSS (`@media print`) for clean A4 single-page printing and PDF download.

### F. Admin Management Portal & Control Panel
- **Order Operations**: View order details, update delivery stages (`pending` &rarr; `processing` &rarr; `shipped` &rarr; `delivered` &rarr; `cancelled`), verify UTR reference numbers, and print GST Tax Invoices.
- **Catalog Management**: CRUD operations for Categories, Brands, Products (images, stock, pricing, SKUs), and Discount Coupons.
- **Store & GST Settings**: Dynamic management of Business Legal Name, GSTIN, PAN, Currency Symbol, and Contact Details.

---

## 5. Database Architecture & Entity Relationships

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ REVIEWS : writes
    CATEGORIES ||--o{ PRODUCTS : categorizes
    BRANDS ||--o{ PRODUCTS : manufactures
    PRODUCTS ||--o{ ORDER_ITEMS : contains
    ORDERS ||--|{ ORDER_ITEMS : includes
    ORDERS ||--o{ REVIEWS : validates
    COUPONS ||--o{ CARTS : applies

    USERS {
        bigint id PK
        string name
        string email
        string password
        string phone
    }

    PRODUCTS {
        bigint id PK
        string name
        string slug
        string sku
        decimal price
        decimal compare_price
        int quantity
        bigint category_id FK
        bigint brand_id FK
    }

    ORDERS {
        bigint id PK
        string order_number
        bigint user_id FK
        decimal subtotal
        decimal discount_amount
        decimal shipping_cost
        decimal grand_total
        string payment_method
        string payment_status
        string order_status
        string transaction_id
        string upi_utr
        string shipping_name
        string shipping_state
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        decimal price
        int quantity
        decimal total
    }

    REVIEWS {
        bigint id PK
        bigint product_id FK
        bigint user_id FK
        bigint order_id FK
        int rating
        text comment
        boolean is_approved
    }

    COUPONS {
        bigint id PK
        string code
        string discount_type
        decimal discount_value
        decimal min_purchase
        decimal max_discount
        boolean status
    }
```

---

## 6. API & Web Routes Reference

### Public & Customer Routes
| Method | URI | Controller Action | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `ShopController@index` | Storefront Homepage |
| `GET` | `/products/{product}` | `ShopController@show` | Product Details (by Slug or ID) |
| `POST` | `/cart/add/{product}` | `CartController@add` | Add Item to Shopping Cart |
| `POST` | `/cart/update/{item}` | `CartController@update` | Update Quantity |
| `POST` | `/cart/remove/{item}` | `CartController@remove` | Remove Cart Item |
| `POST` | `/checkout/coupon/apply` | `CartController@applyCoupon` | Apply Promo Coupon (AJAX/Post) |
| `POST` | `/checkout/coupon/remove`| `CartController@removeCoupon`| Remove Promo Coupon |
| `GET` | `/checkout` | `CheckoutController@index` | Checkout & Delivery Form |
| `POST` | `/checkout` | `CheckoutController@process` | Process & Place Order |
| `GET` | `/payment/razorpay/{order}` | `RazorpayPaymentController@show` | Razorpay / UPI Checkout Page |
| `POST` | `/payment/razorpay/{order}/callback` | `RazorpayPaymentController@callback` | Razorpay HMAC Callback |
| `GET` | `/payment/upi/{order}` | `UpiPaymentController@show` | Direct UPI QR Page |
| `POST` | `/payment/upi/{order}/confirm` | `UpiPaymentController@confirm` | Submit UPI UTR Number |
| `GET` | `/customer/orders/{order}/invoice` | `InvoiceController@show` | GST Tax Invoice Generator |

### Admin Control Panel Routes
| Method | URI | Controller Action | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `AdminDashboardController@index` | Analytics Dashboard |
| `GET` | `/admin/orders` | `AdminOrderController@index` | Orders Management Table |
| `GET` | `/admin/orders/{order}` | `AdminOrderController@show` | Order Details & Status Update |
| `GET` | `/admin/orders/{order}/invoice` | `InvoiceController@show` | Admin GST Invoice Print |
| `GET` | `/admin/settings/payment` | `PaymentSettingController@index` | Gateway API Configuration |
| `POST`| `/admin/settings/payment` | `PaymentSettingController@update`| Save Gateway Credentials |
| `GET` | `/admin/settings/general` | `GeneralSettingController@index` | Store & GST Legal Settings |
| `POST`| `/admin/settings/general` | `GeneralSettingController@update`| Save Business & GST Info |

---

## 7. Installation, Configuration & Deployment

### Prerequisites
- PHP $\ge$ 8.2 with `pdo_mysql`, `curl`, `mbstring`, `openssl`, `bcmath`, `xml` extensions.
- Composer 2.x
- MySQL 8.0+
- Web Server (Apache / Nginx / Caddy)

### Setup Instructions
```bash
# 1. Clone or navigate to the project directory
cd laravel

# 2. Install Composer dependencies
composer install --no-dev --optimize-autoloader

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Configure Database and Payment keys in .env
# RAZORPAY_KEY=rzp_live_yourKey
# RAZORPAY_SECRET=yourSecretKey

# 5. Run Database Migrations and Seeders
php artisan migrate --seed

# 6. Create Storage Symlink
php artisan storage:link

# 7. Clear and Optimize Cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 8. Security & Performance Best Practices

1. **CSRF Protection**: All state-modifying requests (`POST`, `PUT`, `DELETE`) are strictly guarded with Laravel CSRF tokens.
2. **Payment Signature Verification**: Razorpay transactions undergo cryptographic HMAC SHA-256 signature verification prior to updating order status.
3. **Mass-Assignment Guard**: Eloquent models utilize explicit `$fillable` definitions to prevent unauthorized field mutation.
4. **SQL Injection Prevention**: PDO prepared statements are utilized across all query builders.
5. **Print Optimization**: Invoice views are isolated with zero-script overhead and pure CSS print rules for instant high-resolution rendering.

---
*Generated for YourWish Lifestyle Pvt. Ltd. — Version 2.0*
