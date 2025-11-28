<?php include('db.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=$_POST['order_id'];
  $res=$conn->query("SELECT * FROM tracking WHERE order_id='$id'");
  echo '<h3>Tracking for '.$id.'</h3>';
  while($r=$res->fetch_assoc()){echo '<p>'.$r['step'].' - '.$r['date'].'</p>';}
}
?>
<form method='POST'>
<input name='order_id' placeholder='Enter Order ID'>
<button>Track</button>
</form>