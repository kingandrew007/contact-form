<?php
/**
 * Refined Validator and File Helper with flock()
 */

require_once __DIR__ . '/config.php';

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\NumberParseException;

class Validator {
    
    /**
     * File operation wrapper with flock() to prevent race conditions
     */
    public static function safeFileOperation($path, $data = null, $append = false) {
        $mode = $data === null ? 'rb' : ($append ? 'ab' : 'cb');
        $handle = fopen($path, $mode);
        
        if (!$handle) return false;

        // Shared lock for reading, Exclusive lock for writing
        $lockMode = $data === null ? LOCK_SH : LOCK_EX;
        
        if (flock($handle, $lockMode)) {
            if ($data === null) {
                // Read
                $content = stream_get_contents($handle);
                flock($handle, LOCK_UN);
                fclose($handle);
                return $content;
            } else {
                // Write
                if (!$append) ftruncate($handle, 0);
                fwrite($handle, $data);
                fflush($handle);
                flock($handle, LOCK_UN);
                fclose($handle);
                return true;
            }
        }
        
        fclose($handle);
        return false;
    }

    public static function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function validatePhone($rawNumber, $dialCode, $countryIso) {
        $cleanNumber = preg_replace('/[^0-9]/', '', $rawNumber);
        $dialCode = (strpos($dialCode, '+') === 0) ? $dialCode : '+' . $dialCode;
        $fullNumber = $dialCode . $cleanNumber;

        if (!class_exists('libphonenumber\PhoneNumberUtil')) {
            return (preg_match('/^\+[1-9]\d{1,14}$/', $fullNumber)) ? $fullNumber : false;
        }

        $phoneUtil = PhoneNumberUtil::getInstance();
        try {
            $numberProto = $phoneUtil->parse($fullNumber, strtoupper($countryIso));
            if ($phoneUtil->isValidNumber($numberProto)) {
                return $phoneUtil->format($numberProto, PhoneNumberFormat::E164);
            }
        } catch (NumberParseException $e) {
            return false;
        }
        return false;
    }

    /**
     * Advanced Rate Limiter (IP + User-Agent + Identifier)
     */
    public static function checkRateLimit($identifier) {
        if (!file_exists(RATE_LIMIT_PATH)) {
            self::safeFileOperation(RATE_LIMIT_PATH, json_encode([]));
        }

        $content = self::safeFileOperation(RATE_LIMIT_PATH);
        $limits = json_decode($content, true) ?: [];
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        $fingerprint = md5($ip . $ua . $identifier);
        
        $now = time();
        $userRequests = $limits[$fingerprint] ?? [];
        
        // Filter requests within window
        $userRequests = array_filter($userRequests, function($ts) use ($now) {
            return ($now - $ts) < RATE_LIMIT_WINDOW;
        });
        
        if (count($userRequests) >= RATE_LIMIT_MAX) {
            return false;
        }
        
        $userRequests[] = $now;
        $limits[$fingerprint] = array_values($userRequests);
        
        self::safeFileOperation(RATE_LIMIT_PATH, json_encode($limits));
        return true;
    }

    public static function logError($message) {
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] ERROR: $message" . PHP_EOL;
        self::safeFileOperation(LOG_PATH, $logEntry, true); // Append
    }
}
