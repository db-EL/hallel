Hall-EL Omotayo — Website Setup Guide

PROJECT NAME
- Folder name: hallel
- Database name: hallel
- Local URL: http://localhost/hallel

SETUP STEPS
1. Copy the folder `hallel` into `C:/xampp/htdocs/`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin.
4. Create a database named `hallel` if it does not already exist.
5. Import `hallel/database/schema.sql` into the `hallel` database.
6. Visit `http://localhost/hallel`.

DEMO ACCOUNTS
These accounts are seeded by the SQL file after import.

1. Designer account (Hall-EL Omotayo)
- Email: kabash.hallel@outlook.com
- Password: password
- Login URL: http://localhost/hallel/login.php
- Redirects to: Designer Dashboard
- What this account can do:
  - edit the About write-up
  - upload/change profile photo from device
  - add and edit works
  - add and edit services
  - review comments

2. Admin account
- Email: admin@hallel.local
- Password: password
- Login URL: http://localhost/hallel/login.php
- Redirects to: Admin Dashboard
- What this account can do:
  - review platform overview
  - update platform bank details
  - review fee settings and admin metrics

PUBLIC WEBSITE NAVIGATION
Home
- URL: `http://localhost/hallel/`
- What to see:
  - animated Hall-EL Omotayo branding in the navbar
  - glowing circular hero image
  - featured work area
  - about section
  - social icons for Instagram, Behance, and Email
  - scroll progress bar and on-scroll effects

Works
- URL: `http://localhost/hallel/gallery.php`
- What to do:
  - browse portfolio items by category
  - open any work card to see full details

Work Detail
- Open any work from the gallery
- What to do:
  - like the work
  - see visible likes, views, and comments beside each other
  - post a public comment
  - view other users’ comments
  - pay for a paid work if Paystack is configured

Services
- URL: `http://localhost/hallel/services.php`
- What to do:
  - view service offers and attached media/files
  - see delivery time, concepts, revisions, and offer details
  - like a service
  - see visible likes, views, and comments beside each other
  - post a public comment on a service
  - view other users’ comments
  - send a message/brief for a service

Contact
- URL: `http://localhost/hallel/contact.php`
- What to do:
  - send a project brief directly to `kabash.hallel@outlook.com`

HIDDEN LOGIN ACCESS
- The login page is intentionally not shown in the public navigation.
- Visit `http://localhost/hallel/login.php` directly to sign in as Designer or Admin.

DESIGNER DASHBOARD NAVIGATION
Dashboard
- Overview of works, comments, earnings, likes, views, and notifications.

Profile
- Edit name, title, bio/about write-up, social links, email, bank details, and profile image.

Manage Works
- Add, edit, and delete works.
- Architecture and Motion categories accept video uploads.

Services
- Add, edit, and manage services.
- Upload images, PDFs, and videos for service entries.

Manage Comments
- Review comments and reply where needed.

ADMIN DASHBOARD NAVIGATION
Admin Dashboard
- View platform overview.
- Update platform bank details used for platform fee handling.

PAYMENT SETUP
- This version includes Paystack integration.
- Update these values before testing real or sandbox payments:
  - `paystack_public_key`
  - `paystack_secret_key`
  - `paystack_webhook_secret`
- Update them in the `settings` table or `includes/config.php`.
- Webhook URL for deployment:
  `https://your-domain.com/hallel/api/paystack-webhook.php`
- Callback URL:
  `https://your-domain.com/hallel/payment-callback.php`

IMPORTANT NOTES
- Likes and comments on Works and Services are now styled to feel closer to Instagram-style engagement.
- Comments on Works and Services are stored as immediately visible comments in this version.
- Email delivery on localhost depends on your PHP mail configuration, but the brief/contact records are still stored in the database.
- For localhost testing, Paystack callback can return to localhost in test mode, but webhooks require a public URL.
