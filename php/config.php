<?php
/**
 * Global Configuration for Contact Form System
 */

// Deployment Mode (set to 'production' for live use)
define('APP_MODE', 'development');

// File Paths
define('STORAGE_PATH', __DIR__ . '/../storage/leads.json');
define('LOG_PATH', __DIR__ . '/../logs/error.log');

// CRM Configuration (Web 365 CRM)
// For local use: replace 'YOUR_API_KEY_HERE' with your real key if not using environment variables.
define('CRM_API_ENDPOINT', getenv('CRM_API_URL') ?: 'https://api.web365crm.com/v1/leads'); 
define('CRM_API_KEY', getenv('CRM_API_KEY') ?: 'YOUR_API_KEY_HERE');
define('CRM_SOURCE_TAG', 'website_contact_form');
define('RETRY_SECRET_KEY', 'super_secret_retry_key_123'); // For retry.php security

// Storage Files
define('RATE_LIMIT_PATH', __DIR__ . '/../storage/rate_limits.json');
define('ANALYTICS_PATH', __DIR__ . '/../storage/analytics.json');

// Request Constraints
define('MAX_NAME_LENGTH', 100);
define('MAX_MESSAGE_LENGTH', 1000);
define('CRM_TIMEOUT', 3); 
define('CRM_RETRIES', 1); 
define('RATE_LIMIT_MAX', 5); // 5 requests
define('RATE_LIMIT_WINDOW', 60); // 60 seconds
define('DUPLICATE_WINDOW', 60); // 60 seconds

// HTTP Status Codes
define('HTTP_OK', 200);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_METHOD_NOT_ALLOWED', 405);
define('HTTP_INTERNAL_SERVER_ERROR', 500);
