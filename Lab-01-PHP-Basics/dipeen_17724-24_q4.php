<?php
// Question 04 — Sum of Two Numbers
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q04 - Sum of Two Numbers</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 04: Sum of Two Numbers</h1><p>Create a function that accepts two numbers and returns their sum.</p><hr>
<?php function addNumbers(float $a,float $b):float{return $a+$b;} $answer=null; if(isset($_POST['a'],$_POST['b']))$answer=addNumbers((float)$_POST['a'],(float)$_POST['b']); ?>
<form method="post">First number <input type="number" step="any" name="a" required> Second number <input type="number" step="any" name="b" required><button>Add</button></form><?php if($answer!==null)echo "Sum: $answer"; ?>
</body></html>