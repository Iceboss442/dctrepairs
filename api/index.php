<?php
declare(strict_types=1);
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH) ?: '/';
$path=trim($path,'/');
$routes=[''=>'index.php','index.php'=>'index.php','repairs'=>'repairs.php','repairs.php'=>'repairs.php','booking'=>'booking.php','booking.php'=>'booking.php','request-repair'=>'request-repair.php','request-repair.php'=>'request-repair.php','repair-tracking'=>'repair-tracking.php','repair-tracking.php'=>'repair-tracking.php','contact-us'=>'contact-us.php','contact-us.php'=>'contact-us.php','terms'=>'terms.php','terms.php'=>'terms.php','admin-repair'=>'admin-repair.php','admin-repair.php'=>'admin-repair.php'];
$file=$routes[$path]??null;
if(!$file){http_response_code(404); echo 'Not found'; exit;}
$_SERVER['PHP_SELF']='/'.$file;
require dirname(__DIR__).DIRECTORY_SEPARATOR.$file;
