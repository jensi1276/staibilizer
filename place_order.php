<?php
session_start();
$conn=new mysqli("localhost","root","","electro");

$name=$_POST['name'];
$mobile=$_POST['mobile'];
$address=$_POST['address'];
$payment=$_POST['payment'];

$total=0;
foreach($_SESSION['cart'] as $item){
    $total+=$item['price']*$item['qty'];
}

$status = ($payment=="Cash on Delivery") ? "Pending" : "Paid";

$stmt=$conn->prepare("INSERT INTO orders 
(customer_name,mobile,address,payment_method,payment_status,total_amount)
VALUES (?,?,?,?,?,?)");

$stmt->bind_param("sssssd",$name,$mobile,$address,$payment,$status,$total);
$stmt->execute();

$order_id=$stmt->insert_id;

foreach($_SESSION['cart'] as $item){

$stmt2=$conn->prepare("INSERT INTO order_items 
(order_id,product_name,price,quantity,image)
VALUES (?,?,?,?,?)");

$stmt2->bind_param("isdss",$order_id,$item['name'],$item['price'],$item['qty'],$item['image']);
$stmt2->execute();

$conn->query("UPDATE products SET quantity=quantity-".$item['qty']." WHERE product_id=".$item['id']);
}

unset($_SESSION['cart']);

header("Location: invoice.php?id=".$order_id);
?>
