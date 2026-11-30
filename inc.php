<?php
declare(strict_types=1);
if(session_status()!==PHP_SESSION_ACTIVE)session_start();
require_once __DIR__.'/config/database.php';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function go($p){header("Location: $p");exit;}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function postcheck(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals(csrf(),$_POST['csrf']??'')){http_response_code(419);exit('Invalid form token');}}
function user(){return $_SESSION['user']??null;}
function auth($role){$u=user();if(!$u||$u['role']!==$role){http_response_code(403);exit('Access denied');}return $u;}
function balance($id){global $pdo;$s=$pdo->prepare("SELECT COALESCE(SUM(CASE WHEN type IN ('earn','refund') THEN points WHEN type='spend' THEN -points ELSE 0 END),0) FROM point_transactions WHERE customer_id=?");$s->execute([$id]);return (int)$s->fetchColumn();}
function fraud($id,$event,$details){global $pdo;$s=$pdo->prepare("INSERT INTO fraud_logs(customer_id,event_type,details,ip_address) VALUES(?,?,?,?)");$s->execute([$id,$event,$details,$_SERVER['REMOTE_ADDR']??'']);}
function header_ui($title){$u=user();echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | Factory Rewards</title><link rel="stylesheet" href="style.css"></head><body><header><a class="logo" href="index.php">✦ Factory<span>Rewards</span></a><nav>'.($u?e($u['name']).' · <a href="logout.php">Sign out</a>':'<a href="login.php">Sign in</a> · <a href="register.php">Join</a>').'</nav></header><main>';}
function footer_ui(){echo '</main><footer>Factory Rewards · Secure loyalty platform</footer></body></html>';}
function msg(){if(!empty($_SESSION['msg'])){echo '<div class="msg">'.e($_SESSION['msg']).'</div>';unset($_SESSION['msg']);}}
