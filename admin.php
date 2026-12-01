<?php require 'config.php'; $u=need_admin(); $pdo=db();
if(isset($_GET['csv'])){ $s=$pdo->prepare('SELECT code,points FROM box_codes WHERE batch=?'); $s->execute([$_GET['csv']]);
 header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="codes-'.preg_replace('/\W+/','_',$_GET['csv']).'.csv"'); echo "code,points\n"; foreach($s as $r) echo $r['code'].','.$r['points']."\n"; exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf(); $a=$_POST['a']??'';
 if($a==='codes'){ $n=max(1,min(1000,(int)$_POST['qty'])); $pts=max(1,(int)$_POST['points']); $b=trim($_POST['batch'])?:'batch-'.date('Ymd-His'); $al='ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; $made=0;
  $ins=$pdo->prepare('INSERT IGNORE INTO box_codes(code,points,batch) VALUES(?,?,?)');
  while($made<$n){ $c=''; for($i=0;$i<12;$i++){ $c.=$al[random_int(0,31)]; if($i%4==3&&$i<11)$c.='-'; } $ins->execute([$c,$pts,$b]); $made+=$ins->rowCount(); }
  flash("Created $n codes in batch “$b”."); }
 if($a==='reward'){ $pdo->prepare('INSERT INTO rewards(title,description,cost,stock) VALUES(?,?,?,?)')->execute([trim($_POST['title']),trim($_POST['description']),max(1,(int)$_POST['cost']),max(0,(int)$_POST['stock'])]); flash('Reward added.'); }
 if($a==='toggle'){ $pdo->prepare('UPDATE rewards SET active=1-active WHERE id=?')->execute([(int)$_POST['id']]); flash('Reward visibility changed.'); }
 if($a==='status'){ $st=$_POST['status']; $id=(int)$_POST['id']; if(in_array($st,['pending','shipped','cancelled'])){ $pdo->beginTransaction();
   $s=$pdo->prepare('SELECT * FROM redemptions WHERE id=? FOR UPDATE'); $s->execute([$id]); $x=$s->fetch();
   if($x&&$x['status']!=='cancelled'){ $pdo->prepare('UPDATE redemptions SET status=? WHERE id=?')->execute([$st,$id]);
    if($st==='cancelled'){ $pdo->prepare('UPDATE users SET points=points+? WHERE id=?')->execute([$x['cost'],$x['user_id']]); $pdo->prepare('UPDATE rewards SET stock=stock+1 WHERE id=?')->execute([$x['reward_id']]); $pdo->prepare("INSERT INTO transactions(user_id,type,points,note) VALUES(?,'refund',?,'Claim cancelled, points returned')")->execute([$x['user_id'],$x['cost']]); } }
   $pdo->commit(); flash('Claim updated.'); } }
 header('Location: admin.php'); exit; }
$st=$pdo->query("SELECT (SELECT COUNT(*) FROM users WHERE role='customer') cu,(SELECT COUNT(*) FROM box_codes) tc,(SELECT COUNT(*) FROM box_codes WHERE redeemed_by IS NOT NULL) rc,(SELECT COALESCE(SUM(cost),0) FROM redemptions WHERE status<>'cancelled') sp")->fetch();
$batches=$pdo->query('SELECT batch,COUNT(*) n,SUM(redeemed_by IS NOT NULL) used FROM box_codes GROUP BY batch ORDER BY MAX(id) DESC LIMIT 10')->fetchAll();
$rw=$pdo->query('SELECT * FROM rewards ORDER BY id')->fetchAll();
$rd=$pdo->query('SELECT x.*,u.name,u.email,r.title FROM redemptions x JOIN users u ON u.id=x.user_id JOIN rewards r ON r.id=x.reward_id ORDER BY x.id DESC LIMIT 30')->fetchAll();
head('Admin',$u); $T='<input type="hidden" name="csrf" value="'.csrf().'">'; ?>
<div class="grid4">
<div class="glass pad"><div class="big sm"><?=$st['cu']?></div><p class="muted">customers</p></div>
<div class="glass pad"><div class="big sm"><?=$st['tc']?></div><p class="muted">codes printed</p></div>
<div class="glass pad"><div class="big sm"><?=$st['rc']?></div><p class="muted">codes redeemed</p></div>
<div class="glass pad"><div class="big sm"><?=number_format($st['sp'])?></div><p class="muted">points spent on rewards</p></div></div>
<div class="two">
<section class="glass pad"><h2>Make box codes</h2><form method="post"><?=$T?><input type="hidden" name="a" value="codes">
<label>How many codes<input type="number" name="qty" value="100" min="1" max="1000"></label>
<label>Points per box<input type="number" name="points" value="10" min="1"></label>
<label>Batch name (e.g. the production run)<input name="batch" placeholder="Run 14, Nov 2026"></label><button class="btn">Create codes</button></form>
<?php foreach($batches as $b): ?><p class="muted"><?=e($b['batch'])?>: <?=$b['used']?>/<?=$b['n']?> used · <a href="?csv=<?=urlencode($b['batch'])?>">Download CSV for printing</a></p><?php endforeach; ?></section>
<section class="glass pad"><h2>Add a reward</h2><form method="post"><?=$T?><input type="hidden" name="a" value="reward">
<label>Title<input name="title" required></label><label>Description<input name="description"></label>
<label>Cost in points<input type="number" name="cost" min="1" required></label><label>Stock<input type="number" name="stock" min="0" required></label><button class="btn">Add reward</button></form></section></div>
<section class="glass pad"><h2>Rewards</h2><table><tr><th>Reward</th><th class="r">Cost</th><th class="r">Stock</th><th></th></tr>
<?php foreach($rw as $r): ?><tr><td><?=e($r['title'])?> <?=$r['active']?'':'<small class="muted">(hidden)</small>'?></td><td class="r"><?=$r['cost']?></td><td class="r"><?=$r['stock']?></td><td class="r"><form method="post"><?=$T?><input type="hidden" name="a" value="toggle"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn sm ghost"><?=$r['active']?'Hide':'Show'?></button></form></td></tr><?php endforeach; ?></table></section>
<section class="glass pad"><h2>Reward claims</h2><?php if(!$rd): ?><p class="muted">No claims yet.</p><?php else: ?><table><tr><th>Customer</th><th>Reward</th><th>Status</th></tr>
<?php foreach($rd as $x): ?><tr><td><?=e($x['name'])?><br><small class="muted"><?=e($x['email'])?></small></td><td><?=e($x['title'])?></td><td>
<?php if($x['status']==='cancelled'): ?>cancelled<?php else: ?><form method="post" class="inl"><?=$T?><input type="hidden" name="a" value="status"><input type="hidden" name="id" value="<?=$x['id']?>"><select name="status" onchange="this.form.submit()"><?php foreach(['pending','shipped','cancelled'] as $o): ?><option <?=$o===$x['status']?'selected':''?>><?=$o?></option><?php endforeach; ?></select></form><?php endif; ?></td></tr><?php endforeach; ?></table><?php endif; ?></section>
<?php foot();
