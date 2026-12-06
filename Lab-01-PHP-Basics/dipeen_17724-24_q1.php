<?php
// Question 01 — PHP Data Types
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q01 - PHP Data Types</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 01: PHP Data Types</h1><p>Create variables using different PHP data types. Display with echo and print, display arrays with print_r() and var_dump(), and check variable data types.</p><hr>
<?php
$studentName = "Dipeen"; $age = 21; $price = 99.50; $isStudent = true;
$subjects = ["PHP", "DBMS", "Networking"];
echo "Name: "; print $studentName; echo "<br>Age: $age<br>Price: $price<br>Student: "; var_export($isStudent);
echo "<h3>Array using print_r()</h3><pre>"; print_r($subjects); echo "</pre><h3>Array using var_dump()</h3><pre>"; var_dump($subjects); echo "</pre>";
echo "Age type: ".gettype($age)."<br>Price type: ".gettype($price)."<br>Is age integer? ".(is_int($age)?"Yes":"No");
?>
</body></html>