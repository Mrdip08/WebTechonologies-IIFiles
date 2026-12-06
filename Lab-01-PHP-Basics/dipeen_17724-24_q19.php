<?php
// Question 19 — Add First Three Characters at Both Ends
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q19 - Add First Three Characters at Both Ends</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 19: Add First Three Characters at Both Ends</h1><p>Add the first three characters to both ends; use all available characters if shorter.</p><hr>
<?php function wrapFirstThree(string $s):string{$part=substr($s,0,3);return $part.$s.$part;}if(isset($_POST['value']))$result=wrapFirstThree($_POST['value']); ?>
<form method="post">String <input name="value" required><button>Process</button></form><?php if(isset($result))echo htmlspecialchars($result); ?>
</body></html>