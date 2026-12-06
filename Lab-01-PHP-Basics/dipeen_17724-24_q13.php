<?php
// Question 13 — Get Array Element by Index
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q13 - Get Array Element by Index</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 13: Get Array Element by Index</h1><p>Accept an array and index and return the value at that index.</p><hr>
<?php $items=["PHP","HTML","CSS","JavaScript"];if(isset($_POST['index'])){$i=filter_var($_POST['index'],FILTER_VALIDATE_INT);if($i===false||!array_key_exists($i,$items))$error="Invalid index.";else $result=$items[$i];}echo "Array: ".implode(', ',$items); ?>
<form method="post">Index <input type="number" name="index" required><button>Get value</button></form><?php if(isset($error))echo $error;if(isset($result))echo "Value: ".htmlspecialchars($result); ?>
</body></html>