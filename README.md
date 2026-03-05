# WebDev Auth MVC

A simple PHP MVC authentication app with:

- Email/password registration + email verification
- Email OTP login
- Google Sign-In (OAuth2)

## Requirements

- PHP (via XAMPP)
- MySQL / MariaDB (via XAMPP)
- Composer
- A Google Cloud OAuth client (for Google Sign-In)

## Setup (XAMPP)

1. **Clone / place project**

   Put this project folder under:

   `xampp/htdocs/webdev`

2. **Start services**

   In XAMPP Control Panel, start:

   - Apache
   - MySQL

3. **Create the database**

   Import the provided SQL file:

   - Open `http://localhost/phpmyadmin`
   - Create a database named: `webdev`
   - Import: `database.sql`

4. **Install PHP dependencies**

   In the project root (`webdev/`):

   ```bash
   composer install
   ```

## App Configuration

### Base URL

Check `app/config/config.php`:

- `app.base_url` should be:
  - `http://localhost/webdev`

### Database credentials

Update `app/config/config.php` if needed:

- `db.host`
- `db.name`
- `db.user`
- `db.pass`

### Mail (SMTP)

Email verification + OTP use SMTP settings in `app/config/config.php` under `mail`.

## Google Sign-In (OAuth2)

### 1) Create OAuth Client in Google Cloud

- Google Cloud Console → **APIs & Services** → **OAuth consent screen**
  - User type: **External**
- Google Cloud Console → **APIs & Services** → **Credentials**
  - Create Credentials → **OAuth client ID**
  - Application type: **Web application**

### 2) Add the correct Redirect URI

In the OAuth client settings:

- **Authorized JavaScript origins**
  - `http://localhost`

- **Authorized redirect URIs**
  - `http://localhost/webdev/public/login_auth/oauth2callback.php`

### 3) Put Client ID / Secret in the app

Fill `app/config/google.php`:

```php
<?php

declare(strict_types=1);

return [
    'client_id' => 'YOUR_CLIENT_ID.apps.googleusercontent.com',
    'client_secret' => 'YOUR_CLIENT_SECRET',
    'redirect_uri' => 'http://localhost/webdev/public/login_auth/oauth2callback.php',
];
```

> Note: `app/config/config.php` loads `app/config/google.php` automatically.

## Running the App

Open:

- Login: `http://localhost/webdev/index.php?r=auth/login`
- Register: `http://localhost/webdev/index.php?r=auth/register`

Google Sign-In button is on the login page.

## Notes

- If you change OAuth settings in Google Console, it may take ~30–60 seconds to apply.
- If Google shows `redirect_uri_mismatch`, the redirect URI in Google Console must exactly match the value in `app/config/google.php`.
