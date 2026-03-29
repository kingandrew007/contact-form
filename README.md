# 🚀 Premium Contact Form System (Local Setup)

This is a production-grade, hardened contact form system built with PHP 7.4+ and Tailwind CSS v4.

---

## ✨ Features
- **Phone Validation**: Professional formatting using `libphonenumber`.
- **Anti-Spam**: Dynamic honeypots & Fingerprint-based rate limiting.
- **Reliability**: Local backup (`leads.json`) if CRM is down + Auto-retry script.
- **Premium UI**: Modern Tailwind CSS v4 interface with success/error toasts.

---

## 🛠️ Local Setup Instructions

### 1. Prerequisites
- **PHP 7.4 or higher** installed on your system.
- **Composer** (PHP Package Manager) installed.

### 2. Install Dependencies
Open your terminal in the project folder and run:
```bash
composer install
```
*This installs the `libphonenumber` library required for phone validation.*

### 3. Folder Permissions
Ensure the following folders are **writable** by your web server:
- `/storage`
- `/logs`

### 4. Configuration
Open `php/config.php` and update your CRM credentials:
- `CRM_API_KEY`: Your API key.
- `CRM_API_URL`: Your CRM endpoint.

### 5. Running the App
**Option A: Using PHP Built-in Server (Quickest)**
```bash
php -S localhost:8000
```
Then visit `http://localhost:8000` in your browser.

**Option B: Using XAMPP/WAMP/MAMP**
- Move the `contact-form` folder to `htdocs` (XAMPP) or `www` (WAMP).
- Access via `http://localhost/contact-form/index.php`.

---

## 🔄 How to process failed leads
If submissions fail due to network issues, they are saved in `storage/leads.json`. To retry them manually:
```bash
php php/retry.php super_secret_retry_key_123
```
*(Replace the key with the one defined in your config.php)*

---

## 🔧 Troubleshooting
- **'php' or 'composer' not recognized**: You must add PHP and Composer to your Windows System PATH.
- **Missing index.php**: If using XAMPP, ensure you navigate to the correct folder.
