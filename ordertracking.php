<?php
session_start();
include "db.php";

$order=null;
$order_items=[];

if(isset($_POST['track'])){

    $order_id=intval($_POST['order_id']);

    /* Get Order + Payment Status */
    $stmt=$conn->prepare("
        SELECT o.*, p.status AS pay_status
        FROM orders o
        LEFT JOIN payments p ON o.order_id=p.order_id
        WHERE o.order_id=?
    ");
    $stmt->bind_param("i",$order_id);
    $stmt->execute();
    $order=$stmt->get_result()->fetch_assoc();

    /* Get Order Items */
    if($order){
        $stmt=$conn->prepare("
            SELECT * FROM order_items
            WHERE order_id=?
        ");
        $stmt->bind_param("i",$order_id);
        $stmt->execute();
        $order_items=$stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Tracking</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef4ff;font-family:Segoe UI;}
.box{
    background:white;
    padding:30px;
    border-radius:15px;
    max-width:750px;
    margin:40px auto;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}
.step{
    padding:10px 15px;
    border-radius:20px;
    margin-right:10px;
    font-size:14px;
}
.active-step{
    background:#198754;
    color:white;
}
.pending-step{
    background:#ffc107;
}
</style>

</head>
<body>

<div class="box">

<h3 class="text-center mb-4">Track Your Order</h3>

<form method="post">
<input type="number" name="order_id" class="form-control mb-3" placeholder="Enter Order ID" required>
<button name="track" class="btn btn-primary w-100">Track Order</button>
</form>

<?php if($order){ ?>

<hr>

<h5>Order ID : #<?php echo $order['order_id']; ?></h5>
<p><strong>Name :</strong> <?php echo $order['customer_name']; ?></p>
<p><strong>Total :</strong> ₹<?php echo $order['total_amount']; ?></p>
<p><strong>Payment Method :</strong> <?php echo $order['payment_method']; ?></p>

<hr>

<h6>Order Status</h6>

<?php
$status = $order['payment_status'];  // from orders table
?>

<div class="d-flex flex-wrap mb-3">

<span class="step active-step">Order Placed</span>

<?php if($status=="Completed"){ ?>
<span class="step active-step">Completed</span>
<?php } else { ?>
<span class="step pending-step">Pending</span>
<?php } ?>

</div>

<div class="alert 
<?php echo ($status=="Completed") ? "alert-success" : "alert-warning"; ?>">
<strong>
<?php
if($status=="Completed"){
    echo "Your Order is Completed ✅";
}else{
    echo "Your Order is Pending ⏳";
}
?>
</strong>
</div>

<hr>

<h6>Products</h6>

<table class="table table-bordered">
<tr class="table-dark">
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>

<?php while($item=$order_items->fetch_assoc()){ ?>
<tr>
<td><?php echo $item['product_name']; ?></td>
<td>₹<?php echo $item['price']; ?></td>
<td><?php echo $item['quantity']; ?></td>
<td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
</tr>
<?php } ?>

</table>

<?php } elseif(isset($_POST['track'])){ ?>

<div class="alert alert-danger mt-3">
Order Not Found!
</div>

<?php } ?>

</div>

</body>
</html>