<?php
session_start();
// Settings come from .env (copy .env.example to .env). Defaults suit a fresh XAMPP install.
$env=is_file(__DIR__.'/.env')?parse_ini_file(__DIR__.'/.env'):[];
define('DB_HOST',$env['DB_HOST']??'localhost'); define('DB_NAME',$env['DB_NAME']??'boxback');
define('DB_USER',$env['DB_USER']??'root'); define('DB_PASS',$env['DB_PASS']??'');
function db(): PDO { static $p; if(!$p){ $p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); } return $p; }
function e($s){ return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8'); }
function me(){ if(empty($_SESSION['uid'])) return null; $s=db()->prepare('SELECT * FROM users WHERE id=?'); $s->execute([$_SESSION['uid']]); return $s->fetch()?:null; }
function need_login(){ $u=me(); if(!$u){ header('Location: login.php'); exit; } return $u; }
function need_admin(){ $u=need_login(); if($u['role']!=='admin'){ http_response_code(403); exit('Admins only.'); } return $u; }
function csrf(){ return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function check_csrf(){ if(($_POST['csrf']??'')!==($_SESSION['csrf']??'x')){ http_response_code(400); exit('Session expired. Go back and try again.'); } }
function flash($m=null,$t='ok'){ if($m){ $_SESSION['f']=[$m,$t]; return; } $f=$_SESSION['f']??null; unset($_SESSION['f']); return $f; }
// Tiers are based on lifetime points, so spending points never lowers a tier.
function tier($lp){ return $lp>=1500?['Gold',1.25,null]:($lp>=500?['Silver',1.10,1500]:['Bronze',1.0,500]); }
function head($title,$u=null){ $f=flash(); ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> · Boxback</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="bg" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
<header class="glass bar"><a class="logo" href="index.php">Boxback</a><nav>
<?php if($u): ?><a href="dashboard.php">My points</a><a href="rewards.php">Rewards</a><?php if($u['role']==='admin'): ?><a href="admin.php">Admin</a><?php endif; ?><a href="logout.php">Log out</a>
<?php else: ?><a href="login.php">Log in</a><a class="btn sm" href="register.php">Join</a><?php endif; ?></nav></header><main>
<?php if($f): ?><div class="glass note <?=$f[1]?>" role="status"><?=e($f[0])?></div><?php endif;
}
function foot(){ ?></main><footer>Boxback loyalty programme for our customers.</footer></body></html><?php }
