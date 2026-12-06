<?php
// Question 12 — Find String in Array
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q12 - Find String in Array</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 12: Find String in Array</h1><p>Find and return the index of a specified string in an array.</p><hr>
<?php function findString(array $items,string $search):int|string{return array_search($search,$items,true)===false?"Not found":array_search($search,$items,true);} $items=["Ram","Sita","Hari","Gita"];if(isset($_POST['search']))$result=findString($items,$_POST['search']);echo "Array: ".implode(', ',$items); ?>
<form method="post">Search name <input name="search" required><button>Search</button></form><?php if(isset($result))echo "<br>Index: $result"; ?>
</body></html>