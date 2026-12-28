<?php
declare(strict_types=1);
require dirname(__DIR__).'/vendor/autoload.php';
spl_autoload_register(static function(string $class):void{$prefix='VehiQo\\';if(str_starts_with($class,$prefix)){$path=dirname(__DIR__).'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';if(is_file($path))require $path;}});
use VehiQo\Controllers\ApiController;use VehiQo\Controllers\PasseportController;
try{$db=new PDO(getenv('VEHIQO_DSN')?:'mysql:host=127.0.0.1;dbname=vehiqo;charset=utf8mb4',getenv('VEHIQO_DB_USER')?:'root',getenv('VEHIQO_DB_PASSWORD')?:'', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$token=trim((string)($_GET['token']??''));if($token===''){http_response_code(400);header('Content-Type: application/json');echo '{"erreur":"Token requis."}';exit;}(new ApiController(new PasseportController($db,getenv('APP_URL')?:'http://localhost')))->reponse($token);}catch(Throwable $e){http_response_code(500);header('Content-Type: application/json; charset=utf-8');echo '{"erreur":"API indisponible."}';}
