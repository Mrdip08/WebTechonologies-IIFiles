<?php
// Question 31 — Compare Two Class Arrays
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q31 - Compare Two Class Arrays</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 31: Compare Two Class Arrays</h1><p>Use array_merge(), array_intersect() and array_diff() on Class A and Class B student arrays.</p><hr>
<?php $classA=['Ram','Sita','Hari','Gita'];$classB=['Sita','Mina','Hari','Nabin']; ?>
Class A: <?=implode(', ',$classA)?><br>Class B: <?=implode(', ',$classB)?><br>Merged: <?=implode(', ',array_merge($classA,$classB))?><br>Common: <?=implode(', ',array_intersect($classA,$classB))?><br>Only in A: <?=implode(', ',array_diff($classA,$classB))?>
</body></html>