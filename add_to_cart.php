<?php
require_once __DIR__.'/config.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
$quantity = intval($_POST['quantity']);
if($quantity < 1) $quantity = 1;

$uid = $_SESSION['user_id'];

// หา cart
$c = mysqli_query($conn,"SELECT * FROM carts WHERE user_id=$uid ORDER BY id DESC LIMIT 1");
$cart = mysqli_fetch_assoc($c);
if(!$cart){
    mysqli_query($conn,"INSERT INTO carts (user_id) VALUES ($uid)");
    $cart_id = mysqli_insert_id($conn);
} else {
    $cart_id = $cart['id'];
}

// check item
$ci = mysqli_query($conn,"SELECT * FROM cart_items WHERE cart_id=$cart_id AND book_id='$book_id'");
$item = mysqli_fetch_assoc($ci);
if($item){
    $newq = $item['quantity'] + $quantity;
    mysqli_query($conn,"UPDATE cart_items SET quantity=$newq WHERE id=".$item['id']);
} else {
    mysqli_query($conn,"INSERT INTO cart_items (cart_id, book_id, quantity) VALUES ($cart_id, '$book_id', $quantity)");
}
header("Location: cart.php"); exit;

?>
