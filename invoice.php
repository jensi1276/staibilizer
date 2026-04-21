<?php
include "db.php";

$order_id = intval($_GET['id']);

/* ===== ORDER ===== */
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE order_id=?");
$orderStmt->bind_param("i",$order_id);
$orderStmt->execute();
$order = $orderStmt->get_result()->fetch_assoc();

if(!$order){
    die("Order Not Found");
}

/* ===== PRODUCTS (JOIN FIX) ===== */
$itemStmt = $conn->prepare("
SELECT oi.quantity, oi.price, p.product_name
FROM order_items oi
LEFT JOIN products p ON p.product_id = oi.product_id
WHERE oi.order_id = ?
");
$itemStmt->bind_param("i",$order_id);
$itemStmt->execute();
$items = $itemStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Invoice - Advance Power Corporation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{--blue:#0d6efd;}
body{background:#f4f7fb;font-family:Segoe UI}
.invoice-box{background:#fff;padding:40px;border-radius:12px;max-width:850px;margin:auto;box-shadow:0 10px 30px rgba(0,0,0,0.08)}
.header{border-bottom:3px solid var(--blue);display:flex;justify-content:space-between;padding-bottom:15px}
.logo{font-size:28px;font-weight:bold;color:var(--blue)}
.table th{background:var(--blue);color:#fff}
.total-box{background:var(--blue;color:#fff;padding:15px;border-radius:8px;font-size:20px;font-weight:bold;text-align:right}
</style>
</head>
<body class="p-4">

<div class="invoice-box">

<div class="header">
<div class="logo">Advance Power Corporation</div>
<div><b>INVOICE</b></div>
</div>

<div class="row mt-4">
<div class="col-md-6">
<b>Bill To:</b><br>
<?php echo $order['customer_name']; ?><br>
<?php echo $order['phone']; ?><br>
<?php echo $order['address']; ?>
</div>

<div class="col-md-6 text-end">
Order ID : #<?php echo $order['order_id']; ?><br>
Date : <?php echo date("d M Y",strtotime($order['order_date'])); ?><br>
Payment : <?php echo $order['payment_method']; ?>
</div>
</div>

<hr>

<h5>Products</h5>

<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Product Name</th>
<th>Price (₹)</th>
<th>Quantity</th>
<th>Total (₹)</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$grand=0;

while($row=$items->fetch_assoc()):
$total=$row['price']*$row['quantity'];
$grand+=$total;
?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo htmlspecialchars($row['product_name']); ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $total; ?></td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<div class="text-end">
<h4 style="color:#0d6efd">Grand Total : ₹<?php echo $grand; ?></h4>
</div>

<div class="text-center mt-4">
<button onclick="window.print()" class="btn btn-success">Print</button>
<a href="shop.php" class="btn btn-secondary">Back</a>
</div>

</div>
</body>
</html>