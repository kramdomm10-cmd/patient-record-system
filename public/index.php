<?php
/**
 * PATIENT RECORD SYSTEM - ENTRY POINT
 * This file bootstraps the application by loading the config,
 * helpers, and the Core library which handles routing.
 */

// 1. Load Configuration
require_once '../app/config/config.php';

// 2. Load Helpers
// session_helper.php: Manages flash messages and login sessions
require_once '../app/helpers/session_helper.php';

// audit_helper.php: Essential for HIPAA/GDPR Compliance logs
require_once '../app/helpers/audit_helper.php';

// 3. Autoload Core Libraries
// Automatically requires files from app/libraries/ (Core, Controller, Database)
spl_autoload_register(function($className){
    require_once '../app/libraries/' . $className . '.php';
});

// 4. Initialize the Core Library
$init = new Core;