<?php include('db.php'); session_start();
if(!isset($_SESSION['user'])){header('Location: login.php');exit;}
$user = $_SESSION['user'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name'];$phone=$_POST['phone'];$address=$_POST['address'];
  $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id={$user['id']}"); 
  $_SESSION['user']['name']=$name;$_SESSION['user']['phone']=$phone;$_SESSION['user']['address']=$address;
}
?>
<h2>Profile</h2>
<form method='POST'>
<input name='name' value='<?= $user['name'] ?>'><br>
<input name='phone' value='<?= $user['phone'] ?? '' ?>'><br>
<textarea name='address'><?= $user['address'] ?? '' ?></textarea><br>
<button>Save</button>
</form>