<?php
session_start();
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.cart-box{
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
.product-img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:8px;
}
.total-box{
    background:#ff6a00;
    color:white;
    padding:15px 25px;
    border-radius:8px;
    font-size:18px;
    font-weight:bold;
}
.empty-cart{
    text-align:center;
    padding:40px;
    font-size:18px;
    color:#999;
}
</style>
</head>

<body class="p-5">

<div class="container">
<div class="cart-box">

<h2 class="mb-4">🛒 Your Shopping Cart</h2>

<?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>

<table class="table align-middle">
<thead class="table-light">
<tr>
<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>
</thead>

<tbody>

<?php foreach($_SESSION['cart'] as $id=>$item):

$itemTotal = $item['price'] * $item['qty'];
$total += $itemTotal;
?>

<tr>
<td>
<img src="uploads/<?php echo $item['image']; ?>" class="product-img">
</td>

<td>
<strong><?php echo $item['name']; ?></strong>
</td>

<td>
₹<?php echo $item['price']; ?>
</td>

<td>
<?php echo $item['qty']; ?>
</td>

<td>
<strong>₹<?php echo $itemTotal; ?></strong>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

<div class="d-flex justify-content-between align-items-center mt-4">

<div class="total-box">
Total Amount: ₹<?php echo $total; ?>
</div>

<a href="checkout.php" class="btn btn-success btn-lg">
Proceed To Checkout →
</a>

</div>

<?php else: ?>

<div class="empty-cart">
Your cart is empty 😔 <br><br>
<a href="shop.php" class="btn btn-primary">Continue Shopping</a>
</div>

<?php endif; ?>

</div>
</div>

</body>
</html>
