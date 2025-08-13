<?php


$name = $_GET['name'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>greet Page</title>
        <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
       
    </style>
</head>
<body>
    <h1 class="hh">Hello, <?php echo htmlspecialchars($name); ?></h1>
</body>
</html>
