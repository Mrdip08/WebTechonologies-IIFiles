<?php
// Question 42 — Static Properties and Methods
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q42 - Static Properties and Methods</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 42: Static Properties and Methods</h1><p>Demonstrate static properties and methods.</p><hr>
<?php class Counter{public static int $count=0;public function __construct(){self::$count++;}public static function showCount():void{echo "Objects created: ".self::$count;}}$a=new Counter();$b=new Counter();$c=new Counter();Counter::showCount();?>
</body></html>