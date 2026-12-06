<?php
// Question 30 — Student Marks Statistics
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q30 - Student Marks Statistics</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 30: Student Marks Statistics</h1><p>Calculate total, average, highest, lowest and sorted marks for ten students.</p><hr>
<?php $marks=[78,85,92,67,88,74,95,81,69,90];$asc=$marks;$desc=$marks;sort($asc);rsort($desc); ?>
Marks: <?=implode(', ',$marks)?><br>Students: <?=count($marks)?><br>Total: <?=array_sum($marks)?><br>Average: <?=number_format(array_sum($marks)/count($marks),2)?><br>Highest: <?=max($marks)?><br>Lowest: <?=min($marks)?><br>Ascending: <?=implode(', ',$asc)?><br>Descending: <?=implode(', ',$desc)?>
</body></html>