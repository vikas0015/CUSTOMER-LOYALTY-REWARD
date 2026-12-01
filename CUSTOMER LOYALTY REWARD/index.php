<?php require 'config.php'; $u=me(); head('Welcome',$u); ?>
<section class="hero glass">
<h1>Every box you open pays you back.</h1>
<p>Find the code printed inside your box, enter it, and the points are yours. Spend them on products, gifts and a visit to the factory.</p>
<p><?php if($u): ?><a class="btn" href="dashboard.php">Enter a box code</a><?php else: ?><a class="btn" href="register.php">Create an account</a> <a class="btn ghost" href="login.php">I already have one</a><?php endif; ?></p>
</section>
<section class="grid3">
<div class="glass pad"><h3>Bronze</h3><p>Start here. 1 point for every point printed in the box.</p></div>
<div class="glass pad"><h3>Silver</h3><p>After 500 lifetime points. Each code gives 10% extra.</p></div>
<div class="glass pad"><h3>Gold</h3><p>After 1,500 lifetime points. Each code gives 25% extra.</p></div>
</section>
<?php foot();
