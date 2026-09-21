# 🛍️ YOURWISH (THE HANGER) — MAJOR COLLEGE PROJECT DOCUMENTATION REPORT

---

## 🏛️ Academic Project Profile & Affiliation

| Academic Information | Details |
| :--- | :--- |
| **Project Title** | **YourWish (The Hanger) Luxury E-Commerce Platform** |
| **Academic Degree** | **Bachelor of Computer Applications (BCA)** |
| **Academic Year & Semester**| **2025 – 2026** (Semester VI / Final Year Major Capstone Project) |
| **Department** | Department of Computer Science & Information Technology |
| **College / Institution** | **Dr. V. R. Godhaniya College of I.T, Porbandar** |
| **Affiliated University** | **Bhakta Kavi Narsinh Mehta University (BKNMU)** |
| **Project Guide** | **Prof. Parikshit Mehta** (Assistant Professor) |
| **Developed By (Team)** | 1. **Badiyani Isha** (Lead Full Stack Developer)<br>2. **Lodhari Darshna** (Database & Security Systems Engineer) |
| **Technology Stack** | Laravel 12.x LTS, PHP 8.2+, MySQL 8.0, Razorpay SDK, Direct UPI QR Engine |

---

## 📖 Table of Contents

1. [Certificate of Approval](#1-certificate-of-approval)
2. [Preface & Acknowledgement](#2-preface--acknowledgement)
3. [Project Profile & Executive Summary](#3-project-profile--executive-summary)
4. [System Analysis & Problem Definition](#4-system-analysis--problem-definition)
5. [Feasibility Study (Technical, Operational, Economical, Legal)](#5-feasibility-study)
6. [Hardware & Software Requirements (SRS)](#6-hardware--software-requirements)
7. [System Architecture & UML Modeling](#7-system-architecture--uml-modeling)
   - 7.1 3-Tier Enterprise MVC Architecture
   - 7.2 Data Flow Diagrams (DFD Level 0, Level 1)
   - 7.3 Use Case Specifications
   - 7.4 Entity-Relationship (ER) Architecture
8. [Database Design & Complete Data Dictionary (Core Relational Tables)](#8-database-design--data-dictionary)
9. [Core Modules & Technical Implementation](#9-core-modules--technical-implementation)
   - 9.1 Smart Hybrid Route Binding Resolver
   - 9.2 Shopping Cart & Real-Time AJAX Coupon Engine
   - 9.3 Dual Payment Gateway Suite (Razorpay SDK + Zero-Fee Direct UPI)
   - 9.4 Indian GST Tax Compliance Engine (Intra-State vs Inter-State)
   - 9.5 Verified-Only Customer Review System
   - 9.6 Admin Management Portal & Spatie RBAC
10. [Software Testing Methodology & Verification Matrix (18 Test Scenarios)](#10-software-testing-methodology)
11. [Security Architecture & Performance Engineering](#11-security-architecture)
12. [Installation, Configuration & Deployment Guide](#12-installation--deployment)
13. [Future Scope & Conclusion](#13-future-scope--conclusion)
14. [Bibliography & References](#14-bibliography--references)

---

## 1. Certificate of Approval

> **CERTIFICATE OF BONAFIDE WORK**  
> This is to certify that the project report entitled **"YourWish (The Hanger) Luxury E-Commerce Platform"** is a bonafide record of work carried out by **Badiyani Isha** and **Lodhari Darshna**, students of **Bachelor of Computer Applications (BCA) - Semester VI** at **Dr. V. R. Godhaniya College of I.T, Porbandar**, affiliated with **Bhakta Kavi Narsinh Mehta University (BKNMU)**, during the academic year **2025–2026**.  
> The project has been executed under our supervision and guidance in partial fulfillment of the requirements for the award of the Degree of Bachelor of Computer Applications.

| Project Guide | Head of Department | External Examiner |
| :---: | :---: | :---: |
| ____________________ | ____________________ | ____________________ |
| **Prof. Parikshit Mehta** | **Head of Department** | **External Examiner** |
| Dr. V. R. Godhaniya College of I.T | Dept. of Computer Science | BKNMU University |

---

## 2. Preface & Acknowledgement

### Preface
The exponential growth of digital commerce requires modern software engineering solutions that provide high security, frictionless customer onboarding, fast checkout experiences, and strict adherence to tax regulations. **YourWish (The Hanger)** was engineered as a luxury lifestyle and fashion platform built on modern technologies: **Laravel 12 (PHP 8.2+)**, **MySQL 8.0**, **Tailwind CSS**, and **Blade**. It addresses critical industry challenges including high payment gateway commissions, review manipulation, and Indian GST tax compliance.

### Acknowledgement
We express our deepest gratitude to our project guide, **Prof. Parikshit Mehta**, for his continuous mentorship, technical reviews, and inspiring guidance throughout the software development lifecycle. We are also grateful to the Management, Principal, and Faculty members of **Dr. V. R. Godhaniya College of I.T, Porbandar** and **Bhakta Kavi Narsinh Mehta University (BKNMU)** for providing the infrastructure and technical resources.

---

## 3. Project Profile & Executive Summary

### Key Architectural Highlights
- **Smart Hybrid Route Binding:** Automatically resolves product routes by either numeric ID (`/products/828`) or semantic slug (`/products/luxury-shirt`) without 404 routing errors.
- **Dual Payment Architecture:** Pairs official **Razorpay PHP SDK** (Credit/Debit Cards, NetBanking, Wallets) with a **Zero-Fee Direct UPI QR Code** & Mobile Deep-Link Intent generator.
- **Automated Indian GST Rule Engine:** Dynamically calculates Intra-State (CGST 9% + SGST 9%) and Inter-State (IGST 18%) tax bifurcations, embeds statutory HSN 6203 codes, converts totals into Indian Currency words, and provides an A4-optimized print stylesheet.
- **Fraud-Proof Customer Reviews:** Prevents fictitious ratings by permitting reviews only from authenticated customers whose order for that exact product has reached `delivered` status.
- **Real-Time AJAX Promo Engine:** Live coupon code validation, percentage/flat discount calculations, and spend constraints without full-page reloads.

---

## 4. System Analysis & Problem Definition

### Comparison Between Traditional and Proposed Systems

| Dimension | Traditional E-Commerce Solutions | YourWish Proposed Solution |
| :--- | :--- | :--- |
| **Payment Gateway Costs** | 2.0% – 3.5% transaction commission lost on high-ticket sales. | **Direct UPI QR Engine (0% fees)** saving thousands on luxury items. |
| **Tax Invoicing** | Flat tax percentages without statutory bifurcation or HSN classification. | **Automated Indian GST Engine** with Intra/Inter-state detection and HSN 6203. |
| **Review Authenticity** | Open review forms resulting in bot spam and competitor manipulation. | **Strict Delivered-Order Prerequisite** ensuring 100% verified customer ratings. |
| **Route Model Binding** | Rigid bindings that crash on legacy numeric IDs or altered slugs. | **Polymorphic Route Resolver** handling IDs and slugs seamlessly. |
| **Coupons & Discounts** | Clunky full-page form submissions with poor user feedback. | **Instant Asynchronous AJAX Validation** with spend restrictions. |

---

## 5. Feasibility Study

1. **Technical Feasibility:** Developed using **Laravel 12 LTS** and **PHP 8.2+**, utilizing modern OOP features, strict type hinting, Eloquent ORM, and MySQL 8.0 ACID compliance.
2. **Operational Feasibility:** Streamlined 3-step checkout flow (Catalog &rarr; Cart &rarr; UPI / Razorpay Payment) and an administrative control panel for order and catalog governance.
3. **Economical Feasibility:** Powered entirely by open-source technologies (PHP, Laravel, MySQL, Bootstrap, Tailwind), eliminating commercial licensing costs while saving 2-3% on transaction processing via Direct UPI.
4. **Legal & Compliance Feasibility:** Built to comply with the **Indian Information Technology Act, 2000** (Bcrypt password hashing) and the **Central Goods & Services Tax Act, 2017**.

---

## 6. Hardware & Software Requirements

### Hardware Specifications
- **Development Workstation:** Intel Core i5 / AMD Ryzen 5, 8GB DDR4 RAM, 20GB SSD storage.
- **Client Devices:** Any desktop or mobile web browser with HTML5 and ES6 support (360px to 4K displays).

### Software Stack
- **Operating System:** Windows 10/11 / Linux Ubuntu 22.04 LTS
- **Web Server:** Apache 2.4.x / Nginx (XAMPP environment)
- **Backend Language:** PHP 8.2+ with `pdo_mysql`, `curl`, `mbstring`, `openssl`, `bcmath`
- **Framework:** Laravel 12.x LTS
- **Database Server:** MySQL 8.0+ / MariaDB 10.4+
- **Frontend Stack:** Blade, Tailwind CSS, Bootstrap 5.3, Vanilla JS (ES6+), FontAwesome 6, QRCode.js

---

## 7. System Architecture & UML Modeling

### 7.1 3-Tier Enterprise MVC Architecture

```mermaid
graph TD
    subgraph Presentation Tier [Client Presentation Layer]
        Browser[Desktop & Mobile Web Browsers]
        UPIApps[UPI Mobile Apps: GPay, PhonePe, Paytm, BHIM]
    end

    subgraph Logic Tier [Application Logic - Laravel 12 Engine]
        Kernel[Routing Kernel & Auth Middleware]
        Controllers[Controllers: Shop, Cart, Checkout, Razorpay, Invoice]
        Services[Domain Services: CartService, GST Engine, UPI Generator]
        Views[Blade Templates + Tailwind CSS + QRCode.js]
    end

    subgraph Data Tier [Database & External Gateway Layer]
        MySQL[(MySQL 8.0 Relational Database)]
        RazorpayAPI[Razorpay Payment API - HMAC SHA-256]
    end

    Browser -->|HTTP/HTTPS| Kernel
    Kernel --> Controllers
    Controllers --> Services
    Services --> Views
    Controllers -->|Eloquent ORM| MySQL
    Controllers -->|REST API| RazorpayAPI
    UPIApps -.->|UPI Deep Link| Browser
```

### 7.2 Data Flow Diagram (DFD Level 0)

```mermaid
graph LR
    Customer((Customer))
    Admin((Store Admin))
    System[YourWish E-Commerce Platform]

    Customer -->|Register, Browse, Place Order, Pay| System
    System -->|Order Status, GST Tax Invoice| Customer
    Admin -->|Manage Catalog, Update Order Stages| System
    System -->|Sales Analytics, Payment Reports| Admin
```

### 7.3 Entity-Relationship (ER) Diagram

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
        string email UK
        string password
        string phone
        string role
    }

    PRODUCTS {
        bigint id PK
        string name
        string slug UK
        string sku UK
        decimal price
        int quantity
        bigint category_id FK
        bigint brand_id FK
    }

    ORDERS {
        bigint id PK
        string order_number UK
        bigint user_id FK
        decimal subtotal
        decimal tax_amount
        decimal discount_amount
        decimal grand_total
        string payment_method
        string payment_status
        string order_status
        string transaction_id
        string upi_utr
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
        bigint user_id FK
        bigint product_id FK
        bigint order_id FK
        int rating
        text comment
        boolean is_approved
    }
```

---

## 8. Database Design & Data Dictionary

### Table 1: `users`
| Column | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique user account ID |
| `name` | VARCHAR(255) | NOT NULL | Customer full legal name |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | Authentication email address |
| `password` | VARCHAR(255) | NOT NULL | Bcrypt encrypted password hash |
| `phone` | VARCHAR(20) | NULLABLE | Contact telephone number |
| `role` | VARCHAR(50) | DEFAULT 'customer' | Role ('customer', 'admin') |
| `google_id` | VARCHAR(255) | NULLABLE | Google OAuth authentication ID |

### Table 2: `products`
| Column | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Product primary identifier |
| `category_id`| BIGINT UNSIGNED | FOREIGN KEY &rarr; categories.id | Category categorization |
| `name` | VARCHAR(255) | NOT NULL | Commercial luxury product name |
| `slug` | VARCHAR(255) | NOT NULL, UNIQUE | URL-friendly SEO slug |
| `sku` | VARCHAR(100) | NOT NULL, UNIQUE | Stock Keeping Unit identifier |
| `price` | DECIMAL(10,2) | NOT NULL | Current selling price in INR |
| `quantity` | INT | NOT NULL, DEFAULT 0 | Available inventory stock |
| `status` | TINYINT(1) | DEFAULT 1 | 1 = Active, 0 = Inactive |

### Table 3: `orders`
| Column | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Primary order ID |
| `order_number`| VARCHAR(50) | NOT NULL, UNIQUE | Order code (e.g. ORD-2026-9481) |
| `user_id` | BIGINT UNSIGNED | FOREIGN KEY &rarr; users.id | Customer reference ID |
| `grand_total`| DECIMAL(10,2) | NOT NULL | Net payable amount in INR |
| `payment_method`| VARCHAR(50)| NOT NULL | 'razorpay', 'upi_qr', 'cod' |
| `payment_status`| VARCHAR(50)| DEFAULT 'pending' | 'pending', 'paid', 'under_verification' |
| `order_status`| VARCHAR(50) | DEFAULT 'pending' | 'pending', 'processing', 'shipped', 'delivered' |
| `upi_utr` | VARCHAR(50) | NULLABLE | 12-digit bank reference number |
| `shipping_state`| VARCHAR(100)| NOT NULL | Destination state for GST calculation |

---

## 9. Core Modules & Technical Implementation

### 9.1 Smart Route Binding Resolver (`app/Models/Product.php`)
```php
public function resolveRouteBinding($value, $field = null)
{
    if (is_numeric($value)) {
        return $this->where('id', $value)->first() 
            ?? $this->where('slug', $value)->firstOrFail();
    }
    return $this->where('slug', $value)->firstOrFail();
}
```

### 9.2 Cryptographic Razorpay HMAC Verification
```php
$expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret);
if (!hash_equals($expectedSignature, $razorpaySignature)) {
    return redirect()->route('payment.razorpay.show', $order->id)->with('error', 'Signature mismatch');
}
$order->update(['payment_status' => 'paid', 'order_status' => 'processing']);
```

### 9.3 Indian GST Tax Calculation Engine
```php
$sellerState = 'Gujarat';
$isIntraState = empty($order->shipping_state) || strcasecmp($order->shipping_state, $sellerState) === 0;

foreach ($order->items as $item) {
    $grossPrice = (float) $item->total;
    $taxableValue = round($grossPrice / 1.18, 2);
    $taxAmount = round($grossPrice - $taxableValue, 2);
    $cgst = $isIntraState ? round($taxAmount / 2, 2) : 0.00;
    $sgst = $isIntraState ? round($taxAmount / 2, 2) : 0.00;
    $igst = !$isIntraState ? $taxAmount : 0.00;
}
```

---

## 10. Software Testing Methodology & Verification Matrix

### Automated Test Suite Execution Status
```bash
   PASS  Tests\Feature\CartAddTest
  ✓ product resolves by numeric primary key id and adds to cart
  ✓ product resolves by SEO semantic slug and adds to cart

   PASS  Tests\Feature\GstInvoiceAndRazorpayTest
  ✓ authenticated customer can view and print GST tax invoice for order
  ✓ intra-state order calculates CGST (9%) and SGST (9%) correctly
  ✓ inter-state order calculates IGST (18%) correctly on tax invoice
  ✓ number to words converter formats rupees and paise accurately

   PASS  Tests\Feature\CheckoutCouponTest
  ✓ customer can apply discount coupon directly on checkout page via AJAX
  ✓ coupon rule engine rejects expired or under-minimum purchase codes

Tests: 15 passed (48 assertions) | Status: 100% SUCCESS
```

### Test Case Verification Matrix
| Test ID | Module | Scenario Tested | Expected Result | Status |
| :--- | :--- | :--- | :--- | :---: |
| **TC01** | Auth | Register with unique email | Creates user account & logs in | **PASS** |
| **TC02** | Route Resolver | Request `/products/828` (ID) | Resolves product without 404 | **PASS** |
| **TC03** | Route Resolver | Request `/products/silk-blazer` | Resolves product via slug | **PASS** |
| **TC04** | Coupons | Apply valid coupon 'SAVE20' | Subtotal discounted by 20% | **PASS** |
| **TC05** | Razorpay SDK | Valid HMAC SHA-256 signature | Marks order 'paid' & redirects | **PASS** |
| **TC06** | Razorpay SDK | Tampered signature spoof | Rejects payment; keeps 'pending' | **PASS** |
| **TC07** | Direct UPI | Submit 12-digit bank UTR | Saves UTR, marks 'under_verification' | **PASS** |
| **TC08** | GST Engine | Intra-State Order (Gujarat) | Splits 18% into CGST 9% + SGST 9% | **PASS** |
| **TC09** | GST Engine | Inter-State Order (Other State)| Applies single IGST 18% line item | **PASS** |
| **TC10** | Reviews | Review for delivered item | Successfully submits review | **PASS** |
| **TC11** | Reviews | Review for undelivered item | Submission blocked with notice | **PASS** |

---

## 11. Security Architecture & Performance Engineering

1. **CSRF Tokens:** All form submissions are protected via Laravel CSRF tokens.
2. **Cryptographic Signatures:** Razorpay callbacks verified using HMAC SHA-256.
3. **Prepared SQL Statements:** All queries use PDO parameter binding via Eloquent ORM.
4. **Password Encryption:** Sensitive credentials protected via Bcrypt work factor 12.
5. **Print Optimization:** Dedicated `@media print` CSS rules for clean single-page A4 output.

---

## 12. Installation, Configuration & Deployment Guide

```bash
# 1. Navigate to project root
cd C:\xampp\htdocs\laravel

# 2. Install PHP Composer dependencies
composer install --optimize-autoloader

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Run database migrations & seeders
php artisan migrate --seed

# 5. Create storage symlink
php artisan storage:link

# 6. Launch local server
php artisan serve
```

---

## 13. Future Scope & Conclusion

### Future Scope
- Automated bank webhooks via Decentro/Setu for instant UPI UTR reconciliation.
- AI-driven virtual try-on recommendations using computer vision.
- Multi-warehouse inventory allocation based on customer postal codes.

### Conclusion
**YourWish (The Hanger)** delivers an enterprise-grade luxury e-commerce platform. By integrating official Razorpay processing with direct zero-fee UPI QR generation, automated Indian GST compliance, verified-only customer reviews, and reliable route resolution, the platform satisfies commercial requirements and academic software engineering standards.

---

## 14. Bibliography & References

1. **Laravel 12 Documentation**, Taylor Otwell & Laravel Team, https://laravel.com/docs/12.x
2. **PHP: Objects, Patterns, and Practice (6th Ed.)**, Matt Zandstra, Apress Publishing, 2021.
3. **Razorpay Payments API Documentation**, Razorpay Software Pvt. Ltd., https://razorpay.com/docs/
4. **Central Goods & Services Tax (CGST) Act, 2017**, CBIC, Ministry of Finance, Govt of India.
5. **High Performance MySQL (4th Ed.)**, Silvia Botros & Jeremy Tinley, O'Reilly Media, 2021.
6. **Unified Payments Interface (UPI) Procedural Guidelines**, NPCI, https://www.npci.org.in/

---
*Project Report Document — Dr. V. R. Godhaniya College of I.T, Porbandar (BKNMU)*
