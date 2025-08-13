<?php
// declare(strict_types=1);

/**
* Student Portal - Form Page
* Day 1 Lab Starter
*/
?>

<!-- <!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Info Portal</title>
</head>
<body>

<h1>Welcome to Student Info Portal</h1>
<form method="POST" action="process.php">
    
<label>Your Name:</label>

<input type="text" name="student_name" placeholder="Enter your name"
required><br><br>
<label>Subjects (comma separated):</label>

<input type="text" name="subjects" placeholder="Math, English,
Science"><br><br>
<button type="submit">Submit</button>

</form>
<p>Tip: After submitting, try adding <code>?json=1</code> to the URL in
the results page to see JSON output.</p>
</body>
</html> -->
<?php
echo "Current server time: " . date("H:i:s");
?>
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="process.php" method="POST">
    <br>
    <label for="name">Name: </label>
    <input type="text" id="name" placeholder="Enter your name" require>
    <br>

    <label for="name">Favorite Color:</label>
    <input type="color" id="color" require placeholder="Enter your name">
    
      <br><br>
    <input type="submit" id="" require placeholder="Subit" name="Submit">
</form>

    
</body>
</html> -->


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> PHP </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1> HI </h1>
        
 <div class="time-section">
<!-- <h2>Current server time: </h2> -->
 <!-- <p><?php echo $currentTime; ?></p> -->
 <p><?php echo "Current server time: " . date("H:i:s");  ?></p>
 </div>
        
 <div class="form-section">
 <!-- //انشاء نموذج يرسل البيانات الى process بطريقة POST -->
<form action="process.php" method="post">
<h3>Enter Your Info</h3>

  <div class="form-group">
<label for="name">your name</label>
 <input type="text" id="name" name="name" required placeholder="enter your name">
    </div>

  <!-- <label for="color">Favorite Color:</label>
        <input type="color" name="color" id="color" required>         -->
 <div class="form-group">
 <label for="color">Favorite Color:</label>
 <select id="color" name="color" required>
<option value="">choose a color</option>
 <option value="black">black</option>
 <option value="green">green</option>
 <option value="bink">bink</option>
<option value="blue">blue</option>
 <option value="black">black</option>
 <option value="green">green</option>
 <option value="bink">bink</option>
<option value="blue">blue</option>

</select>

</div>

 <button type="submit">submit</button>

  </form>
  </div>
        
 <div class="links">
     <p>   <a href="greet.php?name=Amina"> "greet page"</a></p>
     <p>   <a href="process.php?name=Amina"> "process page"</a></p>
     <p>   <a href="result.php?name=Amina"> "result page"</a></p>
        </div>
    </div>
</body>
</html>

