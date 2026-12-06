<?php
// Question 09 — Divisible by Five
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q09 - Divisible by Five</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 09: Divisible by Five</h1><p>Return true if an integer is divisible by 5; otherwise false.</p><hr>
<?php function divisibleByFive(int $n):bool{return $n%5===0;} if(isset($_POST['number'])){$n=(int)$_POST['number'];$result=divisibleByFive($n);} ?>
<form method="post">Integer <input type="number" name="number" required><button>Check</button></form><?php if(isset($result))echo $result?"Divisible by 5":"Not divisible by 5"; ?>
</body></html>