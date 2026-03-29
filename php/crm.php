<?php
/**
 * CRM Integration Module (Web 365 CRM)
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/validator.php';

class CRM {
    
    /**
     * Send lead data to CRM via cURL with timeout and retry
     */
    public static function sendLead($data, $retryCount = 0) {
        $ch = curl_init(CRM_API_ENDPOINT);
        
        $payload = json_encode([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone_e164'],
            'message' => $data['message'],
            'source' => CRM_SOURCE_TAG,
            'timestamp' => date('c') // ISO8601
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_TIMEOUT, CRM_TIMEOUT);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . CRM_API_KEY
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        // Success condition (assuming 200 or 201)
        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'response' => json_decode($response, true)
            ];
        }

        // Retry logic if below max retries
        if ($retryCount < CRM_RETRIES) {
            Validator::logError("CRM Failure ($httpCode): $error. Retrying...");
            return self::sendLead($data, $retryCount + 1);
        }

        Validator::logError("CRM Final Failure ($httpCode): $error. Data: " . $payload);
        
        return [
            'success' => false,
            'http_code' => $httpCode,
            'error' => $error
        ];
    }
}
