<?php
// Question 23 — Associative Array in HTML Table
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q23 - Associative Array in HTML Table</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 23: Associative Array in HTML Table</h1><p>Create an associative person/student array and display it in an HTML table.</p><hr>
<?php $info=['name'=>'Ram Bahadur','address'=>'Lalitpur','email'=>'info@ram.com','phone'=>'98454545','website'=>'www.ram.com']; ?>
<table border="1" cellpadding="8"><tr><th>Field</th><th>Information</th></tr><?php foreach($info as $key=>$value): ?><tr><td><?=htmlspecialchars(ucfirst($key))?></td><td><?=htmlspecialchars((string)$value)?></td></tr><?php endforeach; ?></table>
</body></html>