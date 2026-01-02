<?php
// validate ID
function validateNum($num){
  if(!isset($num) || empty($num) || !is_numeric($num)){ 
    return false;
  } else {
    return floatval($num);
  }
}

// CACHE Responses
function retrieveAndCacheResponse($url, $cacheDuration = 120) {
  
  $cacheKey = md5($url); // Generate a unique cache key based on the API URL

  // Check if the cached response is still fresh on the client side
  if (isset($_SESSION['api_cache'][$cacheKey]) && (time() - $_SESSION['api_cache'][$cacheKey]['timestamp']) < $cacheDuration) {
      $jsonData = $_SESSION['api_cache'][$cacheKey]['response'];
  } else {
    
    $jsonData = json_decode(file_get_contents($url), false); // Make the API request and get the JSON data

    // Set cache-related headers
    ob_start();
    header('Cache-Control: public, max-age=' . $cacheDuration);
    header('ETag: ' . $cacheKey);
    ob_end_clean();

    // Cache the response on the server side for future requests within the same session
    $_SESSION['api_cache'][$cacheKey] = array(
        'timestamp' => time(),
        'response' => $jsonData
    );
  }
  
  return $jsonData;
}

// Get JSON as either php object($stat = false) or array($stat = true)
function retrieveDataFrom($url='php://input', $stat = false, $auth=false){
  if($auth !== true){
    //for the rare case where we don't want to authenticate the GET request
    return json_decode(file_get_contents($url), $stat); 

  } else {
    global $logToken; //= $_SESSION[$sitecode."token"];
    $context = stream_context_create([
      'http' => ['header' => "Authorization: $logToken\r\n",],
    ]);

    return json_decode(file_get_contents($url, false, $context), $stat);
  }
}

// Get church data
function getChurchData($cid, $data = "all"){
  global $appURL;
  $church = retrieveAndCacheResponse($appURL.'controllers/church.php?cid='.intval($cid), 60);
  if($data === 'all' || empty($data)){
    $churchdata = (($church -> data !== null) ? $church->data : null);
  } else {
    $churchdata = (($church -> data !== null) ? $church->data->$data : null);
  }
  return $churchdata;
}

function readableDateTime($timeString, $show=null) {
  global $dateformat;
  global $mysql_dateformat;

  $dateTime = DateTime::createFromFormat($dateformat, $timeString);
  if (!$dateTime) {
    $dateTime = DateTime::createFromFormat($mysql_dateformat, $timeString);
  }

  $formattedDate = $dateTime->format('jS M Y'); // Format date with ordinal suffix
  $formattedTime = $dateTime->format('g:ia'); // Format time with 12-hour clock and am/pm
  // Combine formatted date and time
  if ($show==='dateonly'){
    $formattedDateTime = $formattedDate;
  } else if ($show==='timeonly'){
    $formattedDateTime = $formattedTime;
  } else {
    $formattedDateTime = $formattedDate . ' at ' . $formattedTime;
  }

  return $formattedDateTime;
}

function limit_text($text, $limit) {
  if (str_word_count($text, 0) > $limit) {
      $words = str_word_count($text, 2);
      $pos = array_keys($words);
      $text = substr($text, 0, $pos[$limit]) . '...';
  }
  return $text;
}