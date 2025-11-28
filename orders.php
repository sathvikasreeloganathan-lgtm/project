<?php include('db.php'); session_start();
if(!isset($_SESSION['user'])){header('Location: login.php');exit;}
$user_id = $_SESSION['user']['id'];
$res = $conn->query("SELECT * FROM orders WHERE user_id=$user_id");
echo '<h2>My Orders</h2><table border=1><tr><th>ID</th><th>Total</th><th>Status</th></tr>';
while($r=$res->fetch_assoc()){echo "<tr><td>{$r['order_id']}</td><td>{$r['total']}</td><td>{$r['status']}</td></tr>";}
echo '</table>';