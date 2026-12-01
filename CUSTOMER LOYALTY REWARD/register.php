<?php require 'config.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf();
 $n=trim($_POST['name']??''); $m=strtolower(trim($_POST['email']??'')); $p=$_POST['password']??'';
 if($n===''||!filter_var($m,FILTER_VALIDATE_EMAIL)) $err='Enter your name and a valid email.';
 elseif(strlen($p)<8) $err='Password needs at least 8 characters.';
 else{ $s=db()->prepare('SELECT 1 FROM users WHERE email=?'); $s->execute([$m]);
  if($s->fetch()) $err='That email already has an account. Try logging in.';
  else{ db()->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)')->execute([$n,$m,password_hash($p,PASSWORD_DEFAULT)]);
   session_regenerate_id(true); $_SESSION['uid']=db()->lastInsertId(); flash('Welcome aboard. Enter your first box code below.'); header('Location: dashboard.php'); exit; } } }
head('Join'); ?>
<div class="glass pad narrow"><h2>Create your account</h2><?php if($err): ?><p class="err"><?=e($err)?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf()?>">
<label>Name<input name="name" required value="<?=e($_POST['name']??'')?>"></label>
<label>Email<input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<button class="btn">Create account</button></form></div>
<?php foot();
