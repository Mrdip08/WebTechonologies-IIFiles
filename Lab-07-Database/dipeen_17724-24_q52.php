<?php
// Question 52 — PHP MySQL Connection
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q52 - PHP MySQL Connection</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 52: PHP MySQL Connection</h1><p>Connect PHP to MySQL and display whether the connection succeeds.</p><hr>
<?php $host='localhost';$user='root';$password='';$database='web_lab';$conn=new mysqli($host,$user,$password);if($conn->connect_error){die('Connection failed: '.htmlspecialchars($conn->connect_error));}echo 'Successfully connected to MySQL server.';$conn->close();?>
</body></html>