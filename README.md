# ITox HTML Themes Customization

ITox is a raw PHP admin dashboard project customized from the Rixzo theme base. It keeps the polished theme shell while using a simple include-based PHP structure, a setup wizard, organized CRUD modules, and publish-ready project organization.

## Highlights

- Raw PHP architecture with clean folders for auth, includes, modules, pages, config, database, installer and assets
- Three working CRUD modules for products, customers and categories
- Dashboard, reports and settings pages with active menu state support
- Setup wizard that writes config, checks environment, creates the database and imports the schema
- Custom ITox branding and footer credit
- Theme switcher panel for quick layout changes
- WAMP-friendly structure with minimal root wrappers for stable URLs

## Folder Structure

```text
assets/
  branding/
  custom.css
  switcher.js
auth/
config/
database/
dist/
includes/
installer/
modules/
  products/
  customers/
  categories/
pages/
  dashboard/
  reports/
  settings/
login.php
dashboard.php
products.php
customers.php
categories.php
reports.php
settings.php
setup.php
```

## Requirements

- PHP 8.0+
- MySQL or MariaDB
- PDO extension
- PDO MySQL extension
- fileinfo extension
- Writable `config/` and `assets/uploads/` folders
- Apache or equivalent local server

## Quick Start

1. Copy the project into your web root, for example `C:\wamp64\www\itox_html_themes_customization`.
2. Open `http://localhost/itox_html_themes_customization/setup.php`.
3. Fill in the project name, database connection and admin credentials.
4. Submit the wizard to create the database and import the schema automatically.
5. Log in with the admin email and password you entered during setup.

## Demo Modules

- `Products CRUD`
  Create, update and delete product records.
- `Customers CRUD`
  Manage customer details and status values.
- `Categories CRUD`
  Organize product categories with active and inactive states.
- `Reports`
  Includes a sample summary page ready for expansion.
- `Settings`
  Includes app configuration placeholders and setup wizard access.

## Setup Wizard

The setup wizard performs the following tasks:

- Verifies required PHP extensions and writable directories
- Accepts project name, tagline and optional custom logo
- Creates the selected database if it does not exist
- Imports the SQL schema from `database/schema.sql`
- Creates or updates the first admin user
- Writes a runtime config file after successful installation

For publishing, the generated runtime config is ignored and not committed.

## Branding

The project ships with custom ITox SVG logos in `assets/branding/`.

- `itox-logo-dark.svg`
- `itox-logo-light.svg`

You can also upload your own logo from the setup wizard.

## Database

The installer uses `database/schema.sql` as the base schema. It includes tables for:

- `users`
- `products`
- `customers`
- `categories`

The schema also includes sample seed data for testing.

## Security Notes

- Passwords are hashed with PHP `password_hash()`
- Runtime config is excluded through `.gitignore`
- Database credentials are provided at setup time instead of being hard-coded for distribution

## Recommended Next Improvements

- Add invoice and PDF export demo page
- Add richer form demos with toasts, alerts and modal patterns
- Add pagination and search to CRUD tables
- Add logo variants for favicon and mobile header if needed

## Credit

Customized by [ARG RABBI](https://github.com/itrabbi24)
