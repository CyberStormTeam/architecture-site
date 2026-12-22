<?php require 'config.php';require 'art.php';
$p=$_GET['p']??'home';
$T=['home'=>'خانه','about'=>'درباره ما','services'=>'خدمات','process'=>'مراحل کار','projects'=>'پروژه‌ها','team'=>'تیم ما','pricing'=>'تعرفه‌ها','blog'=>'مقالات و اخبار','post'=>'نوشته','faq'=>'سوالات متداول','contact'=>'تماس با ما','careers'=>'فرصت‌های شغلی','testimonials'=>'نظرات مشتریان','gallery'=>'گالری','privacy'=>'حریم خصوصی','terms'=>'قوانین و مقررات','sitemap'=>'نقشه سایت','404'=>'صفحه پیدا نشد'];
if(!isset($T[$p])){$p='404';http_response_code(404);}
$title=$T[$p];
ob_start(function($h){$i=0;$j=0;
 $h=preg_replace_callback("#<div class='ph2'></div>#u",function()use(&$j){return avatar($j++);},$h);
 return preg_replace_callback("#<div class='ph'[^>]*></div>#u",function()use(&$i){return art($i++);},$h);});
include 'inc/header.php';
$f=__DIR__."/pages/$p.php";if(file_exists($f))include $f;
include 'inc/footer.php';
