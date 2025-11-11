
<?php
include 'navbar.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
<body>
    
<form style="width: 600px; margin-top: 100px; margin-left: 400px;" action="register.php" method="post">
  <div class="form-group">
    <label for="exampleFormControlInput1">Full Name</label>
    <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Your Name" name="FullName">
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect1">Username</label>
        <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Username" name="Username">
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect2">Department</label>
    <select multiple class="form-control" id="exampleFormControlSelect2" name="Department">
      <option>HR</option>
      <option>Medical</option>
      <option>IT</option>
      <option>Law</option>
      <option>Fine Art</option>
    </select>
  </div>
    <div class="form-group">
    <label for="exampleFormControlSelect1">Password</label>
        <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Password" name="Password">
  </div>
 <input class="btn btn-primary" type="submit" value="Submit" name="submit"> <br>
  <i>Exisitig user? <a href="loginUser.php">Login here</a></i>
</form>



<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>

<?php include 'footer.php'; ?>