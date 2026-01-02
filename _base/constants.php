<?php
session_start();
date_default_timezone_set('Africa/Lagos');
//error_reporting(0);

$appURL     = "http://localhost/2026/churchapp/";
$cid        = null; //use a specific cid for standalone deployments

$dev_shop       = "ChurchApp";
$dev_shop_url   = "https://dnelix.com";

// Pages
$pageurl        = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pageurlParts   = explode('/', $pageurl);
$page           = str_replace("_", " ", end($pageurlParts));

// Date formats
$dateformat         = 'd/m/Y H:i';
$mysql_dateformat   = 'Y-m-d H:i:s';
