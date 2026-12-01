<?php require 'config.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf();
 $s=db()->prepare('SELECT * FROM users WHERE email=?'); $s->execute([strtolower(trim($_POST['email']??''))]); $u=$s->fetch();
 if($u&&password_verify($_POST['password']??'',$u['password'])){ session_regenerate_id(true); $_SESSION['uid']=$u['id']; header('Location: '.($u['role']==='admin'?'admin.php':'dashboard.php')); exit; }
 $err='Email or password is wrong.'; }
head('Log in'); ?>
<div class="glass pad narrow"><h2>Log in</h2><?php if($err): ?><p class="err"><?=e($err)?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf()?>">
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" required></label>
<button class="btn">Log in</button></form></div>
<?php foot();
