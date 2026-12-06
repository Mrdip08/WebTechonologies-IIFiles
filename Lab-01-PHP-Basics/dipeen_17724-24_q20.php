<?php
// Question 20 — Largest of Three Integers
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q20 - Largest of Three Integers</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 20: Largest of Three Integers</h1><p>Accept three integers and display the largest.</p><hr>
<?php if(isset($_POST['a'],$_POST['b'],$_POST['c']))$largest=max((int)$_POST['a'],(int)$_POST['b'],(int)$_POST['c']); ?>
<form method="post">Enter three integers: <input type="number" name="a" required><input type="number" name="b" required><input type="number" name="c" required><button>Find largest</button></form><?php if(isset($largest))echo "Largest number: $largest"; ?>
</body></html>