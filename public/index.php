<?php
// Start Session
session_start();

// Define Base URL dynamically
// Define Base URL dynamically
// This handles running in root, subfolders (SECON), or public_html
// $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
// Normalize Windows paths and ensure no trailing slash
// $scriptDir = str_replace('\\', '/', $scriptDir);
// define('BASE_URL', rtrim($scriptDir, '/'));

// HARDCODED BASE URL AS REQUESTED BY USER
define('BASE_URL', '/public');

// Autoload Core Classes
require_once '../app/Config/Database.php';
require_once '../app/Core/Router.php';
require_once '../app/Core/Controller.php';

// Initialize Router
$router = new Router();

// Define Routes
$router->add('GET', '', 'HomeController', 'index');
$router->add('GET', 'home', 'HomeController', 'index');
$router->add('GET', 'register', 'AuthController', 'register');
$router->add('POST', 'register', 'AuthController', 'store');
$router->add('GET', 'login', 'AuthController', 'login');
$router->add('POST', 'login', 'AuthController', 'authenticate');
$router->add('GET', 'logout', 'AuthController', 'logout');

// Applicant Routes
$router->add('GET', 'dashboard', 'DashboardController', 'index');
$router->add('GET', 'apply', 'ApplicationController', 'create');
$router->add('POST', 'apply', 'ApplicationController', 'store');

// Admin Routes
$router->add('GET', 'admin/dashboard', 'AdminController', 'index');
$router->add('GET', 'admin/schools', 'AdminController', 'schools');
$router->add('POST', 'admin/run-admission', 'AdminController', 'runAdmission');
$router->add('POST', 'admin/update-school', 'AdminController', 'updateSchool');
$router->add('POST', 'admin/store-school', 'AdminController', 'storeSchool');
$router->add('POST', 'admin/suspend-school', 'AdminController', 'suspendSchool');
$router->add('POST', 'admin/delete-school', 'AdminController', 'deleteSchool');
$router->add('POST', 'admin/admit-application', 'AdminController', 'admitApplication');
$router->add('POST', 'admin/reject-application', 'AdminController', 'rejectApplication');
$router->add('POST', 'admin/export-report', 'AdminController', 'exportReport');
$router->add('POST', 'admin/export-report-pdf', 'AdminController', 'exportReportPdf');

// School Portal Routes
$router->add('GET', 'school/dashboard', 'SchoolController', 'dashboard');

// Dispatch
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
