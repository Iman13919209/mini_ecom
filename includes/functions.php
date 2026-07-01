<?php
require_once __DIR__."/../config/config.php";
function sanitize($conn, $str){ return mysqli_real_escape_string($conn, trim($str ?? '')); }
function is_post(){ return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }
function price($n){ return '₹'.number_format((float)$n,2); }
function slugify($text){
  $text = preg_replace('~[\p{Pd}\s]+~u','-', trim($text));
  $text = preg_replace('~[^\w\-]+~u','', $text);
  return strtolower(trim($text,'-'));
}
function session_start_safe(){ if(session_status()===PHP_SESSION_NONE) session_start(); }
function redirect($url){
  // Accept absolute http(s) or relative paths, using global $base_url
  global $base_url;
  if(preg_match('~^https?://~i',$url)){ header("Location: $url"); exit; }
  // normalize
  $url = ltrim($url, '/');
  header("Location: ".$base_url.$url); exit;
}
?>
