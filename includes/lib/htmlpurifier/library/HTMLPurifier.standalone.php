<?php
/**
 * HTMLPurifier Stub
 * This is a minimal implementation to prevent fatal errors when the full library is missing.
 * It provides a basic fallback using strip_tags.
 */

class HTMLPurifier_Config {
    public static function createDefault() {
        return new self();
    }
    public function set($name, $value) {
        // Stub implementation - does nothing
    }
}

class HTMLPurifier {
    private $config;

    public function __construct($config = null) {
        $this->config = $config;
    }

    public function purify($html) {
        // Fallback to basic tag stripping if the real library is missing
        $allowed_tags = '<p><b><strong><i><em><u><a><ul><ol><li><br><sup><sub><span><div>';
        return strip_tags($html, $allowed_tags);
    }
}
