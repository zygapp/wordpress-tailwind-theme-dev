<?php
/**
 * WordPress Configuration for SQLite
 */

// SQLite Database Settings
define('DB_DIR', '/var/www/html/wp-content/database/');
define('DB_FILE', '.ht.sqlite');

// Dummy MySQL settings (required but not used with SQLite)
define('DB_NAME', 'wordpress');
define('DB_USER', '');
define('DB_PASSWORD', '');
define('DB_HOST', '');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

// Authentication Unique Keys and Salts
define('AUTH_KEY',         ']ZSdmYdJN.xPv yS_k7u}[Dr2r4`Q/UQWU}9bu{+RZ$11$K2+]{hySa49X+MxycN');
define('SECURE_AUTH_KEY',  '?UYfRtnD {P-,us-2Z#)@TOeQ)$W^r*5J~kS,9t-Laen`s(-t1Yf(Z!4g}y^[#6:');
define('LOGGED_IN_KEY',    '`+DggU-=gonnKoh(8 B+G+[<>NTX5,+lNM ixEtj#M,VDC[1[92_0@|i]d%E.c}W');
define('NONCE_KEY',        'Z:uH]*~]YTrb3SvJ_RLV41OX)h2(hs!{8<@%vyHIvlu2=#|-qz*NTJtsj[A-SJ|L');
define('AUTH_SALT',        'gy0($-A&;fT5cq4#3 =B^Hk3Ji>B+h4dTg!cp}dhor4&^#mYG~C&y)O=xVahSM9q');
define('SECURE_AUTH_SALT', 'dm(2rkb7*es:F;nPa$[5x|]_V/p@U~W}:=l+`2LM!H=P NEVmfu*TM&ZF-?}EXp2');
define('LOGGED_IN_SALT',   '[MPGz]Wgg cM.U8lBmRD[fx6Vr|B+CXN_sji*b;k9-hUZcRWHY!>LC$LM]9RxO?+');
define('NONCE_SALT',       'I|d?+;NCG@>8wb4rwl@ByyN%[e h>K|.bl1pH-1J`84:P@z~.,,Fv};#gG`Yb++3');

// Database Table prefix
$table_prefix = 'wp_';

// Debug Mode
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

// Absolute path to the WordPress directory
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

// Sets up WordPress vars and included files
require_once ABSPATH . 'wp-settings.php';
