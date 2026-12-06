<?php
// Question 17 — Repeat First Two Characters
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q17 - Repeat First Two Characters</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 17: Repeat First Two Characters</h1><p>Repeat the first two characters four times; return the original if shorter than two characters.</p><hr>
<?php function repeatFirstTwo(string $s):string{return strlen($s)<2?$s:str_repeat(substr($s,0,2),4);}if(isset($_POST['value']))$result=repeatFirstTwo($_POST['value']); ?>
<form method="post">String <input name="value" required><button>Process</button></form><?php if(isset($result))echo htmlspecialchars($result); ?>
</body></html>