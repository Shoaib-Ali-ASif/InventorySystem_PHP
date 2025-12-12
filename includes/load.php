<?php
// -----------------------------------------------------------------------
// DEFINE SEPARATOR ALIASES
// -----------------------------------------------------------------------
define("URL_SEPARATOR", '/');
define("DS", DIRECTORY_SEPARATOR);

// -----------------------------------------------------------------------
// DEFINE ROOT PATHS
// -----------------------------------------------------------------------
// Define SITE_ROOT as the current directory (includes folder)
defined('SITE_ROOT') ? null : define('SITE_ROOT', realpath(dirname(__FILE__)));

// Define LIBS_ROOT as the sibling 'libs' directory (one level above includes + /libs)
defined('LIBS_ROOT') ? null : define('LIBS_ROOT', realpath(SITE_ROOT . '/../libs') . DS);

// Define LIB_PATH_INC as includes folder path with directory separator
defined('LIB_PATH_INC') ? null : define('LIB_PATH_INC', SITE_ROOT . DS);

// -----------------------------------------------------------------------
// FUNCTION(S)
// -----------------------------------------------------------------------
function generate_invoice_number()
{
    return 'INV-' . time(); // Example: INV-173314234
}

// -----------------------------------------------------------------------
// REQUIRE NECESSARY FILES
// -----------------------------------------------------------------------
require_once(LIB_PATH_INC . 'config.php');
require_once(LIB_PATH_INC . 'functions.php');
require_once(LIB_PATH_INC . 'session.php');
require_once(LIB_PATH_INC . 'upload.php');
require_once(LIB_PATH_INC . 'database.php');
require_once(LIB_PATH_INC . 'sql.php');

// Load audit.php from libs directory
require_once(LIBS_ROOT . 'audit.php');
