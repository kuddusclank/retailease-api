# RetailEase API

The core backend API for the RetailEase platform - A comprehensive retail management and marketplace solution connecting retailers, customers, and delivery partners.

## Overview

RetailEase API (`api.retailease.com`) serves as the central data layer and business logic hub for the entire RetailEase ecosystem. Built with Laravel 12, it provides RESTful APIs for managing stores, products, orders, deliveries, and user operations across multiple frontend applications.

## Project Structure

### Technology Stack

- **Framework:** Laravel 12 (PHP 8.2+)
- **Authentication:** Laravel Sanctum (Token-based API authentication)
- **Database:** PostgreSQL (AWS RDS)
- **Storage:** AWS S3 (Product images and media)
- **Deployment:** Laravel Forge
- **Testing:** PHPUnit

### Core Data Models

The application uses UUID-based primary keys for all models:

- **User** - Multi-role user system (admin, retailer, customer, delivery_partner)
- **Store** - Retailer store information with geolocation support
- **Product** - Product catalog with SKU and inventory management
- **Order** - Customer orders linked to stores
- **OrderItem** - Individual items within orders
- **Delivery** - Delivery job assignments and tracking
- **Subscription** - Subscription plans for retailers
- **Referral** - Referral program tracking
- **KycVerification** - KYC verification status and data

## Project Components

RetailEase is organized into several interconnected services:

### 1. Central Auth System (`account.retailease.com`)
Handles user authentication, JWT-based SSO, and refresh tokens. All other services rely on this for identity verification.

**Priority:** High

### 2. User Onboarding & KYC (`start.retailease.com`)
Manages signup and identity verification (KYC) process for all user types (retailers, customers, delivery partners).

**Priority:** High

### 3. Core API & Data Models (`api.retailease.com` - This Repository)
Provides all necessary data models and business logic via RESTful API.

**Priority:** High

### 4. Retailer Dashboard (`app.retailease.com`)
Provides retailers with tools to manage their store, inventory, orders, and view analytics.

**Priority:** High

### 5. Customer Marketplace (`shop.retailease.com`)
Public-facing marketplace where customers can browse stores and purchase products.

**Priority:** Medium

### 6. Delivery Partner App (`delivery.retailease.com`)
Mobile-first web app for delivery partners to see and accept delivery jobs.

**Priority:** Medium

### 7. Admin & Monitoring (`admin.retailease.com`)
Internal dashboard for admins to monitor the platform, manage users, and handle support requests.

**Priority:** Low

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- PostgreSQL
- Node.js & NPM

### Quick Setup

```bash
# Clone the repository
git clone git@github.com:kuddusclank/retailease-api.git
cd retailease-api

# Install dependencies and setup
composer run setup

# Configure your environment
cp .env.example .env
# Edit .env with your database credentials and AWS settings

# Run migrations
php artisan migrate

# Seed the database (optional)
php artisan db:seed
```

### Development Server

```bash
# Run the development environment with hot reload
composer run dev

# This starts:
# - Laravel development server (port 8000)
# - Queue worker
# - Log viewer (Pail)
# - Vite dev server
```

## API Architecture

### Authentication Flow

1. Users authenticate via `account.retailease.com`
2. JWT tokens are issued with short-lived access tokens (15 minutes)
3. Refresh tokens stored in HttpOnly cookies for security
4. All API requests include JWT in Authorization header
5. Role-based access control (RBAC) enforces permissions

### User Roles

- **admin** - Full platform access and management
- **retailer** - Store and product management, order fulfillment
- **customer** - Browse and purchase products
- **delivery_partner** - Accept and complete delivery jobs

### Key Endpoints (Planned)

#### Public Endpoints
- `GET /stores` - List stores with filtering
- `GET /stores/{id}` - Store details
- `GET /products` - Search products
- `GET /products/{id}` - Product details

#### Protected Endpoints (Retailer)
- `POST /products` - Create product
- `PUT /products/{id}` - Update product
- `DELETE /products/{id}` - Delete product
- `GET /orders` - List retailer's orders
- `PATCH /orders/{id}/status` - Update order status

#### Protected Endpoints (Customer)
- `POST /orders` - Create order
- `GET /orders` - List customer's orders

#### Protected Endpoints (Delivery)
- `GET /delivery-jobs` - List available jobs
- `POST /delivery-jobs/{id}/accept` - Accept job
- `PATCH /delivery-jobs/{id}/status` - Update delivery status

#### Admin Endpoints
- `GET /admin/users` - Search users
- `PATCH /admin/users/{id}` - Manage user account
- `GET /admin/health` - System health check

## Database Schema

The database uses PostgreSQL with the following key tables:

### Users Table
- Primary authentication and profile data
- Role-based access control
- UUID primary keys
- Email verification and phone number support

### Stores Table
- Retailer store information
- Geolocation (latitude/longitude) for proximity search
- Store status tracking (open/closed)

### Products Table
- Product catalog with rich metadata
- SKU and inventory management
- Price and availability tracking
- Linked to stores via foreign key

### Orders & Order Items
- Order management with status tracking
- Line item details with pricing snapshot
- Linked to users and stores

### Deliveries Table
- Delivery job assignments
- Status tracking throughout delivery lifecycle
- Partner assignment and completion tracking

### KYC Verifications
- Identity verification status
- Integration with third-party KYC providers
- Document and verification data storage

## Development Workflow

### Running Tests

```bash
composer run test
```

### Code Style

This project uses Laravel Pint for code formatting:

```bash
./vendor/bin/pint
```

### Database Migrations

```bash
# Create a new migration
php artisan make:migration create_table_name

# Run migrations
php artisan migrate

# Rollback
php artisan migrate:rollback

# Fresh migration with seed
php artisan migrate:fresh --seed
```

## MVP Development Timeline

**Project:** RetailEase – MVP Launch  
**Status:** Backlog  
**Timeline:** January 1, 2026 - March 31, 2026  
**Priority:** Urgent

### Current Sprint Focus

**Epic:** Core API & Data Models (RET-48)  
**Status:** In Progress

- [x] Initial project setup
- [ ] Define core database schema (RET-76) - In Progress
- [ ] Implement Eloquent data models (RET-78)
- [ ] Set up user roles and permissions (RET-77)
- [ ] Set up PostgreSQL on AWS RDS (RET-79)
- [ ] Write unit tests for data models (RET-80)

## Environment Configuration

### Required Environment Variables

```env
APP_NAME=RetailEase
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://api.retailease.local

DB_CONNECTION=pgsql
DB_HOST=your-rds-endpoint
DB_PORT=5432
DB_DATABASE=retailease
DB_USERNAME=your-username
DB_PASSWORD=your-password

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=retailease-products

SANCTUM_STATEFUL_DOMAINS=account.retailease.com,app.retailease.com,shop.retailease.com,delivery.retailease.com
SESSION_DOMAIN=.retailease.com
```

## Deployment

The application is deployed using Laravel Forge with:

- Zero-downtime deployments
- Automatic migrations on deploy
- Queue worker management
- SSL certificates via Let's Encrypt

## Contributing

This is a private project for RetailEase MVP development. For team members:

1. Create a feature branch from `main`
2. Follow the Linear issue workflow
3. Write tests for new features
4. Submit PR with Linear issue reference
5. Ensure CI passes before requesting review

## Security

For security concerns, please contact the development team directly. Do not create public issues for security vulnerabilities.

## License

Proprietary - All rights reserved © 2026 RetailEase

## Support

For questions or support:
- Linear Project: [RetailEase – MVP Launch](https://linear.app/retailease/project/retailease-mvp-launch-8740094ab427)
- GitHub: [kuddusclank/retailease-api](https://github.com/kuddusclank/retailease-api)
