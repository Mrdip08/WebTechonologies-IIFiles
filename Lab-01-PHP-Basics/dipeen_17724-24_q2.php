<?php
// Question 02 — Area of a Circle
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q02 - Area of a Circle</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 02: Area of a Circle</h1><p>Accept a radius and calculate the area of a circle using PI as a constant.</p><hr>
<?php $area=null; if($_SERVER['REQUEST_METHOD']==='POST'){ $r=(float)$_POST['radius']; if($r<0){$error="Radius cannot be negative.";}else{$area=3.14159*$r*$r;} } ?>
<form method="post">Radius: <input type="number" name="radius" min="0" step="any" required><button>Calculate</button></form><?php if(isset($error))echo $error; if($area!==null)echo "Area = ".number_format($area,2); ?>
</body></html>