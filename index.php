<?php
require_once '_base/constants.php';
require_once '_base/functions.php';

//Get cid if not already set in constants
    if($cid = validateNum($cid)) {
        $_SESSION["churchid"] = $cid;
    } else if ($cid = validateNum($_GET['cid'])) {
        $_SESSION["churchid"] = $cid;
    } else if(isset($_SESSION["churchid"])){
        $cid = intval($_SESSION["churchid"]);
    } else {
        echo 'NO/INVALID IDENTIFIER!'; exit();
    }

//Get church details by cid
$theme      = getChurchData($cid, 'webtheme');
$theme      = (empty($theme) || !is_dir("$theme/")) ? 'swift' : $theme;

//Handle payment redirect
$payref     = isset($_GET['payref']) ? $_GET['payref'] : '';

//Build siteurl
$siteurl    = !empty($payref) ? "$theme/give?payref=$payref" : "$theme/";
$redirectTo = '<script>window.location.href="'.$siteurl.'";</script>';
echo $redirectTo;
?>