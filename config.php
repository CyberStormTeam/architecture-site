<?php
session_start();
if(!function_exists('mb_substr')){function mb_substr($s,$a,$l=null){return preg_match_all('/./us',$s,$m)?implode('',array_slice($m[0],$a,$l)):$s;}}
if(!function_exists('mb_strpos')){function mb_strpos($h,$n){return strpos($h,$n);}}
define('SITE','استودیو معماری سنگ‌وسایه');
define('ADMIN_USER','admin');
define('ADMIN_PASS','admin1234'); // حتماً بعد از نصب تغییر دهید
function load($f){$p=__DIR__."/data/$f.json";return file_exists($p)?(json_decode(file_get_contents($p),true)?:[]):[];}
function save($f,$d){file_put_contents(__DIR__."/data/$f.json",json_encode($d,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT),LOCK_EX);}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){if(empty($_SESSION['t']))$_SESSION['t']=bin2hex(random_bytes(16));return $_SESSION['t'];}
function chk(){if(!hash_equals($_SESSION['t']??'',$_POST['t']??''))die('درخواست نامعتبر');}
