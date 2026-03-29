<?php
/**
 * Cron-based Retry Script for CRM Persistence
 * Usage: php retry.php?key=YOUR_SECRET_KEY
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/validator.php';
require_once __DIR__ . '/crm.php';

// --- 1. SECURITY: CLI Only OR Secret Key ---
$isCli = (php_sapi_name() === 'cli');
$providedKey = $_GET['key'] ?? ($_SERVER['argv'][1] ?? '');

if (!$isCli && $providedKey !== RETRY_SECRET_KEY) {
    die("Unauthorized access.");
}

// --- 2. RETRY LOGIC ---
$leadsContent = Validator::safeFileOperation(STORAGE_PATH);
$leads = json_decode($leadsContent, true) ?: [];
$remainingLeads = [];
$processedCount = 0;

foreach ($leads as $lead) {
    if ($lead['status'] === 'pending' && $lead['retry_count'] < 3) {
        $lead['retry_count']++;
        
        echo "Retrying lead {$lead['id']} (Attempt {$lead['retry_count']})...\n";
        
        $crmResult = CRM::sendLead($lead['data'], 1); // Skip internal retry to avoid nesting

        if ($crmResult['success']) {
            $lead['status'] = 'success';
            echo "Success!\n";
            // Update analytics
            $analyticsContent = Validator::safeFileOperation(ANALYTICS_PATH);
            $analytics = json_decode($analyticsContent, true);
            $analytics['success']++;
            $analytics['failed']--;
            Validator::safeFileOperation(ANALYTICS_PATH, json_encode($analytics));
            // Don't add to remainingLeads (remove from file)
            $processedCount++;
            continue;
        } else {
            echo "Failed: {$crmResult['error']}\n";
            if ($lead['retry_count'] >= 3) {
                $lead['status'] = 'failed';
            }
        }
    }
    $remainingLeads[] = $lead;
}

// Update file with remaining pending/failed leads
if ($processedCount > 0 || count($remainingLeads) !== count($leads)) {
    Validator::safeFileOperation(STORAGE_PATH, json_encode($remainingLeads));
}

echo "Retry process complete. Processed $processedCount leads.\n";
