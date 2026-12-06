<?php
// Question 08 — Compare String Lengths
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q08 - Compare String Lengths</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 08: Compare String Lengths</h1><p>Return true when two strings have the same number of characters; otherwise false.</p><hr>
<?php function sameLength(string $a,string $b):bool{return strlen($a)===strlen($b);} $result=null;if(isset($_POST['a'],$_POST['b']))$result=sameLength($_POST['a'],$_POST['b']); ?>
<form method="post">First string <input name="a" required> Second string <input name="b" required><button>Compare</button></form><?php if($result!==null)echo $result?"Both strings have equal length.":"The strings have different lengths."; ?>
</body></html>