<?php include('db.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name=$_POST['name'];$email=$_POST['email'];$pass=$_POST['password'];
  $sql="INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')";
  if($conn->query($sql)){echo 'Registered! <a href="login.php">Login</a>';} else {echo 'Error';}
}?>
<form method='POST'>
<input name='name' placeholder='Name'><br>
<input name='email' placeholder='Email'><br>
<input name='password' placeholder='Password' type='password'><br>
<button>Register</button>
</form>