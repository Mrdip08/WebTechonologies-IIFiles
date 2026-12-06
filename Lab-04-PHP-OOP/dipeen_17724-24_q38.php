<?php
// Question 38 — Constructor and Destructor
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q38 - Constructor and Destructor</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 38: Constructor and Destructor</h1><p>Demonstrate constructors and destructors with a real-world class.</p><hr>
<?php class Product{public function __construct(public string $name){echo "Object created for ".htmlspecialchars($name)."<br>";}public function __destruct(){echo "Object destroyed.";}}$item=new Product('Laptop');echo "Working with object...<br>";?>
</body></html>