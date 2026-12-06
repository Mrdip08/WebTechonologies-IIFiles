<?php
// Question 06 — Age in Days
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q06 - Age in Days</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 06: Age in Days</h1><p>Create a function that converts age in years to approximate days.</p><hr>
<?php function ageInDays(int $years):int{return $years*365;} $days=null;if(isset($_POST['age'])){$age=(int)$_POST['age'];if($age>=0)$days=ageInDays($age);else $error="Age cannot be negative.";} ?>
<form method="post">Age in years <input type="number" min="0" name="age" required><button>Calculate</button></form><?php if(isset($error))echo $error;if($days!==null)echo "Approximate age in days: $days"; ?>
</body></html>