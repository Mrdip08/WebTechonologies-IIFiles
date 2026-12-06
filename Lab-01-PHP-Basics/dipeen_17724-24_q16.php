<?php
// Question 16 — Add if Prefix
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q16 - Add if Prefix</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 16: Add if Prefix</h1><p>Add “if” to the beginning of a string unless it already begins with “if”.</p><hr>
<?php function addIf(string $s):string{return str_starts_with($s,"if")?$s:"if ".$s;}if(isset($_POST['value']))$result=addIf($_POST['value']); ?>
<form method="post">Enter text <input name="value" required><button>Process</button></form><?php if(isset($result))echo htmlspecialchars($result); ?>
</body></html>