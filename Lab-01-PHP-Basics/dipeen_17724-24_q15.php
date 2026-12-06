<?php
// Question 15 — Sum or Triple Sum
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q15 - Sum or Triple Sum</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 15: Sum or Triple Sum</h1><p>Return the sum of two integers, or three times the sum when they are equal.</p><hr>
<?php function specialSum(int $a,int $b):int{$sum=$a+$b;return $a===$b?3*$sum:$sum;}if(isset($_POST['a'],$_POST['b']))$result=specialSum((int)$_POST['a'],(int)$_POST['b']); ?>
<form method="post">A <input type="number" name="a" required> B <input type="number" name="b" required><button>Calculate</button></form><?php if(isset($result))echo "Result: $result"; ?>
</body></html>