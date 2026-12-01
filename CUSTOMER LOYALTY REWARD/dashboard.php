<?php require 'config.php'; $u=need_login();
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf();
 $_SESSION['fails']=array_filter($_SESSION['fails']??[],fn($t)=>$t>time()-600);
 if(count($_SESSION['fails'])>=5){ flash('Too many wrong codes. Wait 10 minutes and try again.','bad'); header('Location: dashboard.php'); exit; }
 $code=strtoupper(preg_replace('/[^A-Za-z0-9]/','',$_POST['code']??'')); $code=implode('-',str_split($code,4));
 $pdo=db(); $pdo->beginTransaction();
 $s=$pdo->prepare('SELECT * FROM box_codes WHERE code=? FOR UPDATE'); $s->execute([$code]); $c=$s->fetch();
 if(!$c){ $pdo->rollBack(); $_SESSION['fails'][]=time(); flash('That code was not found. Check the code printed inside your box.','bad'); }
 elseif($c['redeemed_by']){ $pdo->rollBack(); flash('That code was already used.','bad'); }
 else{ $t=tier($u['lifetime_points']); $pts=(int)floor($c['points']*$t[1]);
  $pdo->prepare('UPDATE box_codes SET redeemed_by=?,redeemed_at=NOW() WHERE id=?')->execute([$u['id'],$c['id']]);
  $pdo->prepare('UPDATE users SET points=points+?,lifetime_points=lifetime_points+? WHERE id=?')->execute([$pts,$pts,$u['id']]);
  $pdo->prepare("INSERT INTO transactions(user_id,type,points,note) VALUES(?,'earn',?,?)")->execute([$u['id'],$pts,'Box code '.$code.($t[1]>1?' ('.$t[0].' bonus)':'')]);
  $pdo->commit(); flash("You earned $pts points."); }
 header('Location: dashboard.php'); exit; }
$t=tier($u['lifetime_points']); $next=$t[2]; $pct=$next?min(100,round($u['lifetime_points']/$next*100)):100;
$h=db()->prepare('SELECT * FROM transactions WHERE user_id=? ORDER BY id DESC LIMIT 15'); $h->execute([$u['id']]); $rows=$h->fetchAll();
head('My points',$u); ?>
<div class="two">
<section class="glass pad balance"><p class="muted">Hello, <?=e($u['name'])?></p><div class="big"><?=number_format($u['points'])?></div><p>points to spend</p>
<p><span class="tier <?=strtolower($t[0])?>"><?=$t[0]?></span></p>
<div class="bar-track" aria-label="Progress to next tier"><span style="width:<?=$pct?>%"></span></div>
<p class="muted"><?=$next?number_format($next-$u['lifetime_points']).' more points to the next tier.':'You are at the top tier.'?></p></section>
<section class="glass pad"><h2>Enter a box code</h2><p class="muted">Found inside the lid, like <b>K7M2-9PQX-4TWB</b>.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf()?>"><label>Code<input name="code" placeholder="XXXX-XXXX-XXXX" maxlength="14" required autocomplete="off"></label><button class="btn">Add points</button></form></section>
</div>
<section class="glass pad"><h2>Recent activity</h2>
<?php if(!$rows): ?><p class="muted">Nothing yet. Open a box and enter its code to get started.</p><?php else: ?>
<table><tr><th>When</th><th>What</th><th class="r">Points</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=date('d M Y',strtotime($r['created_at']))?></td><td><?=e($r['note'])?></td><td class="r <?=$r['type']==='spend'?'neg':'pos'?>"><?=$r['type']==='spend'?'−':'+'?><?=number_format($r['points'])?></td></tr><?php endforeach; ?></table><?php endif; ?></section>
<?php foot();
