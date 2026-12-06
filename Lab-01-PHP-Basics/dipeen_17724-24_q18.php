<?php
// Question 18 — Add Last Character at Both Ends
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q18 - Add Last Character at Both Ends</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 18: Add Last Character at Both Ends</h1><p>Add the last character to both ends of the original string.</p><hr>
<?php function wrapLast(string $s):string{if($s==='')return ''; $c=substr($s,-1);return $c.$s.$c;}if(isset($_POST['value']))$result=wrapLast($_POST['value']); ?>
<form method="post">String <input name="value" required><button>Process</button></form><?php if(isset($result))echo htmlspecialchars($result); ?>
</body></html>