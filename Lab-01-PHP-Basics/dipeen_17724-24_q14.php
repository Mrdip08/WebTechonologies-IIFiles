<?php
// Question 14 — Minimum Cars Required
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q14 - Minimum Cars Required</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 14: Minimum Cars Required</h1><p>Calculate minimum cars needed when each car holds four passengers and one driver.</p><hr>
<?php function carsNeeded(int $people):int{return (int)ceil($people/5);}if(isset($_POST['people'])){$p=(int)$_POST['people'];if($p<0)$error="People cannot be negative.";else $cars=carsNeeded($p);} ?>
<form method="post">Number of people (4 passengers + 1 driver per car) <input type="number" min="0" name="people" required><button>Calculate</button></form><?php if(isset($error))echo $error;if(isset($cars))echo "Minimum cars required: $cars"; ?>
</body></html>