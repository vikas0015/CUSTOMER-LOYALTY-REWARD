<?php require 'config.php'; $u=need_login();
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf(); $pdo=db(); $pdo->beginTransaction();
 $s=$pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE'); $s->execute([$u['id']]); $usr=$s->fetch();
 $s=$pdo->prepare('SELECT * FROM rewards WHERE id=? AND active=1 FOR UPDATE'); $s->execute([(int)$_POST['reward']]); $r=$s->fetch();
 if(!$r||$r['stock']<1){ $pdo->rollBack(); flash('That reward is out of stock.','bad'); }
 elseif($usr['points']<$r['cost']){ $pdo->rollBack(); flash('You need '.($r['cost']-$usr['points']).' more points for that reward.','bad'); }
 else{ $pdo->prepare('UPDATE users SET points=points-? WHERE id=?')->execute([$r['cost'],$u['id']]);
  $pdo->prepare('UPDATE rewards SET stock=stock-1 WHERE id=?')->execute([$r['id']]);
  $pdo->prepare('INSERT INTO redemptions(user_id,reward_id,cost) VALUES(?,?,?)')->execute([$u['id'],$r['id'],$r['cost']]);
  $pdo->prepare("INSERT INTO transactions(user_id,type,points,note) VALUES(?,'spend',?,?)")->execute([$u['id'],$r['cost'],'Reward: '.$r['title']]);
  $pdo->commit(); flash('Reward claimed: '.$r['title'].'. We will contact you about delivery.'); }
 header('Location: rewards.php'); exit; }
$list=db()->query('SELECT * FROM rewards WHERE active=1 ORDER BY cost')->fetchAll();
$my=db()->prepare('SELECT r.title,x.cost,x.status,x.created_at FROM redemptions x JOIN rewards r ON r.id=x.reward_id WHERE x.user_id=? ORDER BY x.id DESC'); $my->execute([$u['id']]); $my=$my->fetchAll();
head('Rewards',$u); ?>
<h2 class="ph">Rewards <span class="muted">You have <?=number_format($u['points'])?> points</span></h2>
<div class="grid3">
<?php foreach($list as $r): $ok=$u['points']>=$r['cost']&&$r['stock']>0; ?>
<div class="glass pad reward"><h3><?=e($r['title'])?></h3><p class="muted"><?=e($r['description'])?></p><p class="cost"><?=number_format($r['cost'])?> pts <small><?=$r['stock']>0?$r['stock'].' left':'sold out'?></small></p>
<form method="post" onsubmit="return confirm('Spend <?=$r['cost']?> points on this reward?')"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="reward" value="<?=$r['id']?>"><button class="btn <?=$ok?'':'off'?>" <?=$ok?'':'disabled'?>><?=$ok?'Claim reward':'Not enough points'?></button></form></div>
<?php endforeach; ?></div>
<?php if($my): ?><section class="glass pad"><h2>Your claims</h2><table><tr><th>Date</th><th>Reward</th><th>Status</th></tr>
<?php foreach($my as $m): ?><tr><td><?=date('d M Y',strtotime($m['created_at']))?></td><td><?=e($m['title'])?></td><td><?=e($m['status'])?></td></tr><?php endforeach; ?></table></section><?php endif; ?>
<?php foot();
