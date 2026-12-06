<?php
// Question 03 — Minutes to Seconds
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q03 - Minutes to Seconds</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 03: Minutes to Seconds</h1><p>Create a function that converts minutes to seconds.</p><hr>
<?php function minutesToSeconds(int $minutes): int { return $minutes * 60; } $result=null; if(isset($_POST['minutes'])){$m=(int)$_POST['minutes']; if($m>=0)$result=minutesToSeconds($m); else $error="Enter a non-negative number.";} ?>
<form method="post">Minutes: <input type="number" name="minutes" min="0" required><button>Convert</button></form><?php if(isset($error))echo $error; if($result!==null)echo "Seconds: $result"; ?>
</body></html>