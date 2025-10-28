<?php 
/* Initial Timezoone */
date_default_timezone_set('Asia/Phnom_Penh');
/* Enable verbose errors on local/dev environment only */
if (php_sapi_name() !== 'cli' && isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || $_SERVER['HTTP_HOST'] === '127.0.0.1' || strpos($_SERVER['HTTP_HOST'], '::1') !== false)) {
	ini_set('display_errors', '1');
	ini_set('display_startup_errors', '1');
	error_reporting(E_ALL);
}
/* Application path */
define('BASE_PATH', str_replace("\\", "/", dirname(__FILE__)).'/'); 
//define('ADMIN_PATH',BASE_PATH . 'sp-admin/'); 
$selfPath  = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https://'?'https://':'http://';
$selfPath .= $_SERVER['HTTP_HOST'].'/';
$selfPath .= trim(str_replace($_SERVER['DOCUMENT_ROOT'],'',BASE_PATH),"/");
// define('BASE_URL',$selfPath); 
define('BASE_URL',$selfPath.'/'); 
define('ADMIN_URL',BASE_URL . 'admin/'); 
unset($selfPath);