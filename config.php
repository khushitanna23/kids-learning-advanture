<?php
/**
 * SparkleSprout - Application Configuration
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sparklesprout_db');

define('SITE_NAME', 'SparkleSprout');
define('SITE_TAGLINE', 'Fun Learning For Kids');
define('BASE_URL', '/sparklesprout-kids'); // Adjust to your local path

// Session settings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('UTC');
