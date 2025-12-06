<?php
require_once __DIR__.'/config.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$id=intval($_POST['cart_item_id']); $qty=intval($_POST['quantity']);
if($qty<=0) mysqli_query($conn,"DELETE FROM cart_items WHERE id=$id");
else mysqli_query($conn,"UPDATE cart_items SET quantity=$qty WHERE id=$id");
header("Location: cart.php"); exit;
?>
