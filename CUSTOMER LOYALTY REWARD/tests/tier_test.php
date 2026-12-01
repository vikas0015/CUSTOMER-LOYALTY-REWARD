<?php // Run: php tests/tier_test.php   (no database needed)
require __DIR__.'/../config.php';
$cases=[[0,'Bronze',1.0],[499,'Bronze',1.0],[500,'Silver',1.10],[1499,'Silver',1.10],[1500,'Gold',1.25],[99999,'Gold',1.25]];
$fail=0; foreach($cases as [$lp,$name,$m]){ $t=tier($lp); $ok=$t[0]===$name&&$t[1]===$m; echo ($ok?'PASS':'FAIL')." lifetime=$lp -> {$t[0]} x{$t[1]}\n"; $fail+=!$ok; }
// bonus rounds down: 15 pts at Silver = 16 (floor 16.5)
$b=(int)floor(15*tier(500)[1]); echo ($b===16?'PASS':'FAIL')." bonus floor 15*1.10=$b\n"; $fail+=($b!==16);
exit($fail?1:0);
