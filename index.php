<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flores</title>
</head>
<body>
<h3> Student registration </h3>   
<a href="index.php">Home</a>
<a href="view.php">View</a>

<form action="process.php" method="POST">
<input type="text" name="id_number" placeholder="ID Number" required>  
<br>
<input type="text" name="lname" placeholder="Enter Lastname" required>  
<br>
<input type="text" name="fname" placeholder="Enter Firstname" required> 
<br>
<input type="text" name="address" placeholder="Enter address" required>
<br>
<input type="Submit" name="reg" value="Register" >
<br>

</body>
</html>