<?php
require_once 'constants.php';
require_once 'functions.php';

//Get cid if not already set in constants
if($cid = validateNum($cid)) {
    $_SESSION["churchid"] = $cid;
} else if(isset($_SESSION["churchid"])){
    $cid = intval($_SESSION["churchid"]);
} else {
    echo 'NO/INVALID IDENTIFIER!'; exit();
}

// Church data
$church = retrieveDataFrom($appURL.'controllers/church.php?cid='.$cid); //change to retrieveAndCacheResponse later
$church = !empty($church) ? $church->data : null;

$uploadRetPath  = $appURL.'assets/uploads/';

$churchcode     = $church->churchid;
$resources      = $uploadRetPath.$churchcode.'/';
$theme          = $church->webtheme;

$company        = $church->name;
$c_website      = $church->weburl;
$c_logo         = !empty($church->logo) ? $resources.$church->logo : $uploadRetPath.'default-logo.png';
$c_favicon      = $c_logo;
$c_title        = $company." - ".$church->motto;
$c_tagline      = $church->motto;
$c_description  = $church->about;
$c_keywords     = $church->motto;
$c_email        = $church->email;
$c_phone        = $church->phone;
$c_address      = $church->address.", ".$church->city.", ".$church->state.", ".$church->country;

$theme_colors   = [$church->color_pri, $church->color_sec, $church->color_tet];
$pri_color = (!empty($theme_colors) && !empty($theme_colors[0])) ? $theme_colors[0] : '#000';
$sec_color = (!empty($theme_colors) && !empty($theme_colors[1])) ? $theme_colors[1] : '#333';
$tet_color = (!empty($theme_colors) && !empty($theme_colors[2])) ? $theme_colors[2] : '#fff';

$pastor = retrieveAndCacheResponse($appURL.'controllers/members.php?head&cid='.$cid);
$pastor = !empty($pastor) ? $pastor->data : null;

//css file
if(!empty($theme_colors) && !empty($theme_colors[0]) && file_exists('assets/css/main/'.$theme_colors[0].'.css')){
    $css_file = $theme_colors[0].'.css';
} else {
    $css_file = 'main.css';
}

// Payment Gateways
$payRespURL   = $church->weburl."&payref=";

$paystackTest = 'pk_test_15221301afb7d835a228b154f5f17dd562cb5d08';
$paystackLive = 'pk_live_7d8a337cab426efebadfcc204358b2685c45cb4b';
$flutterTest  = 'FLWPUBK_TEST-e94b95c3357ce3471d21ff168aa2832b-X';
$flutterLive  = 'FLWPUBK-b6347a1cac24081d4e25b55f3ed57d11-X';