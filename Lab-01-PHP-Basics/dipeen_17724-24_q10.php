<?php
// Question 10 — Recursive String Length
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q10 - Recursive String Length</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 10: Recursive String Length</h1><p>Use recursion to return the length of a string.</p><hr>
<?php function recursiveLength(string $s):int{if($s==='')return 0;return 1+recursiveLength(substr($s,1));} $result=null;if(isset($_POST['value']))$result=recursiveLength($_POST['value']); ?>
<form method="post">String <input name="value" required><button>Find length</button></form><?php if($result!==null)echo "Length: $result"; ?>
</body></html>