<?php
// Question 21 — Uppercase Last Three Characters
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q21 - Uppercase Last Three Characters</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 21: Uppercase Last Three Characters</h1><p>Convert the last three characters to uppercase, or the whole string if shorter.</p><hr>
<?php function upperLastThree(string $s):string{$n=strlen($s);return $n<3?strtoupper($s):substr($s,0,$n-3).strtoupper(substr($s,-3));}if(isset($_POST['value']))$result=upperLastThree($_POST['value']); ?>
<form method="post">String <input name="value" required><button>Convert</button></form><?php if(isset($result))echo htmlspecialchars($result); ?>
</body></html>