<?php
// بدء الجلسة للوصول إلى البيانات المحفوظة
session_start();

// التحقق من وجود البيانات في الجلسة
if (!isset($_SESSION['name']) || !isset($_SESSION['color'])) {
    header("Location: index.php");
    exit;
}

$name = $_SESSION['name'];
$color = $_SESSION['color'];
?>

<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>result </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
      <h1> the result</h1>
        
        <div class="result-section">
         <p style="color: <?php echo $color; ?>">
         Welcome <?php echo $name; ?><br><br> Your Favorite Color is <?php echo $color; ?>
      </p>
            
    <p>Thank you</p>
            
   <a href="index.php" class="back-link"> index page</a>
        </div>
    </div>
</body>
</html>
