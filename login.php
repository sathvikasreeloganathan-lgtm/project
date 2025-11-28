<?php include('db.php'); session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email']; $pass = $_POST['password'];
  $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
  if ($res->num_rows > 0) {
    $_SESSION['user'] = $res->fetch_assoc();
    header('Location: profile.php'); exit;
  } else { echo 'Invalid login'; }
} ?>
<form method='POST'>
<input name='email' placeholder='Email'><br>
<input name='password' placeholder='Password' type='password'><br>
<button>Login</button>
</form>