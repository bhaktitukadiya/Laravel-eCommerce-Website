# 🛍️ YourWish (The Hanger) — Luxury E-Commerce Platform

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Razorpay](https://img.shields.io/badge/Razorpay-SDK_Integrated-0C2340?style=for-the-badge&logo=razorpay&logoColor=white)](https://razorpay.com)
[![GST Compliant](https://img.shields.io/badge/GST-Tax_Invoiced-10B981?style=for-the-badge)](https://gst.gov.in)

YourWish is a full-featured, luxury e-commerce web application built on **Laravel 12** and **PHP 8.2+**. It provides omnichannel retail capabilities, dual payment processing (official Razorpay SDK + zero-fee direct UPI QR codes), Indian GST tax compliance, fraud-proof verified customer reviews, and a comprehensive administrative portal.

---

## 🚀 Quick Navigation
- 📖 [Comprehensive Technical Documentation](PROJECT_DOCUMENTATION.md)
- 📽️ [Slide Deck Presentation (Markdown)](PRESENTATION.md)
- 🎬 [Interactive Animated Presentation (Web PPT)](http://10.189.48.210/laravel/public/presentation)

---

## ✨ Core Features

1. **Dual Payment Engine**:
   - **Razorpay Standard SDK**: Cards, NetBanking, Wallets with server-order creation & HMAC SHA-256 cryptographic verification.
   - **Direct UPI QR & App Intent**: Zero-fee client-side QR generation, mobile deep-linking for Google Pay, PhonePe, Paytm, and BHIM, with 12-digit UTR reference tracking.
   - **Cash on Delivery (COD)**.

2. **Automated Indian GST Tax Invoicing**:
   - Computes **CGST (9%) + SGST (9%)** for Intra-State supply and **IGST (18%)** for Inter-State supply.
   - Itemized HSN codes (`6203`), number-to-words currency translation, and print-ready A4 CSS.

3. **Verified-Only Customer Reviews**:
   - Reviews restricted to authenticated customers with verified `delivered` orders to eliminate spam.

4. **Real-Time Checkout Promo Engine**:
   - Instant AJAX coupon validation and discount calculation directly on the checkout page.

5. **Hybrid Route Resolution**:
   - Custom route resolver handles both SEO semantic slugs (`/products/shirt-slug`) and numeric IDs (`/cart/add/828`) with zero 404 errors.

---

## 🛠️ Quick Installation & Setup

```bash
# 1. Clone repository & install dependencies
cd /Volumes/laravel
composer install

# 2. Environment Configuration
cp .env.example .env
php artisan key:generate

# 3. Configure Database & Razorpay Keys in .env
# RAZORPAY_KEY=rzp_live_yourKey
# RAZORPAY_SECRET=yourSecretKey

# 4. Run Migrations & Seeders
php artisan migrate --seed
php artisan storage:link

# 5. Clear & Cache Configurations
php artisan optimize:clear
```

---

## 🧪 Automated Testing

```bash
# Run all feature tests
php artisan test

# Run individual test suites
php artisan test --filter="CartAddTest"
php artisan test --filter="GstInvoiceAndRazorpayTest"
php artisan test --filter="CheckoutCouponTest"
```

---
*Developed for YourWish Lifestyle Pvt. Ltd. — Version 2.0*
