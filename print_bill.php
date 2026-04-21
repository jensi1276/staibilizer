<?php
$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error) die("DB Error");

$id = intval($_GET['id']);

/* Order */
$stmt=$conn->prepare("SELECT * FROM orders WHERE order_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$order=$stmt->get_result()->fetch_assoc();

if(!$order){
    die("Order Not Found");
}

/* Items */
$itemStmt=$conn->prepare("SELECT * FROM order_items WHERE order_id=?");
$itemStmt->bind_param("i",$id);
$itemStmt->execute();
$items=$itemStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice #<?php echo $id; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f7ff;font-family:Segoe UI;}
.invoice-box{
    max-width:900px;
    margin:40px auto;
    background:white;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    border-radius:10px;
}
.header{
    background:#0d6efd;
    color:white;
    padding:15px;
    border-radius:8px;
    text-align:center;
}
.table th{
    background:#0d6efd;
    color:white;
}
.print-btn{
    background:#0d6efd;
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:6px;
}
</style>
</head>
<body>

<div class="invoice-box">

<div class="header">
<h2>Advance Power Corporation</h2>
<p>Invoice / Bill</p>
</div>

<br>

<div class="row">
<div class="col-md-6">
<strong>Customer:</strong><br>
<?php echo $order['customer_name']; ?><br>
<?php echo $order['email']; ?><br>
<?php echo $order['phone']; ?><br>
<?php echo $order['address']; ?>
</div>

<div class="col-md-6 text-end">
<strong>Invoice No:</strong> #<?php echo $order['order_id']; ?><br>
<strong>Date:</strong> <?php echo date("d-m-Y"); ?><br>
<strong>Payment:</strong> <?php echo $order['payment_method']; ?><br>
<strong>Status:</strong> <?php echo $order['payment_status']; ?>
</div>
</div>

<hr>

<table class="table table-bordered">
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>

<?php
$grand=0;
while($row=$items->fetch_assoc()){
$total=$row['price']*$row['quantity'];
$grand+=$total;
echo "<tr>
<td>{$row['product_name']}</td>
<td>₹{$row['price']}</td>
<td>{$row['quantity']}</td>
<td>₹{$total}</td>
</tr>";
}
?>

<tr>
<th colspan="3" class="text-end">Grand Total</th>
<th>₹<?php echo $grand; ?></th>
</tr>

</table>

<div class="text-center mt-4">
<button onclick="window.print()" class="print-btn">Print Bill</button>
</div>

</div>

</body>
</html>