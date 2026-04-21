<?php
session_start();
include "db.php";

/* ================= EMPTY CART CHECK ================= */
if(empty($_SESSION['cart'])){
    die("Cart is Empty");
}

/* ================= CALCULATE TOTAL ================= */
$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

/* ================= UPI LINK ================= */
$upi_id = "advancepower@upi";
$upi_link = "upi://pay?pa=$upi_id&pn=AdvancePower&am=$total&cu=INR";

/* ================= PLACE ORDER ================= */
if(isset($_POST['placeorder'])){

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $method  = $_POST['payment_method'];

    if(empty($method)){
        die("Select Payment Method");
    }

    /* Payment Status */
    $status = ($method=="Cash") ? "Pending" : "Paid";

    /* Transaction ID */
    if($method=="Cash"){
        $transaction_id = "COD".rand(1000,9999);
    }else{
        $transaction_id = "TXN".rand(10000,99999);
    }

    /* ================= INSERT ORDER ================= */
    $stmt = $conn->prepare("INSERT INTO orders 
        (customer_name,email,phone,address,payment_method,payment_status,total_amount) 
        VALUES (?,?,?,?,?,?,?)");

    if(!$stmt){
        die("Order SQL Error: ".$conn->error);
    }

    $stmt->bind_param("ssssssi",
        $name,$email,$phone,$address,$method,$status,$total
    );

    if(!$stmt->execute()){
        die("Order Insert Error: ".$stmt->error);
    }

    $order_id = $conn->insert_id;

    /* ================= INSERT ORDER ITEMS ================= */
    $itemStmt = $conn->prepare("
        INSERT INTO order_items
        (order_id,product_id,product_name,price,quantity)
        VALUES (?,?,?,?,?)
    ");

    if(!$itemStmt){
        die("Item SQL Error: ".$conn->error);
    }

    foreach($_SESSION['cart'] as $id=>$item){

        $itemStmt->bind_param("iisii",
            $order_id,
            $id,
            $item['name'],
            $item['price'],
            $item['qty']
        );

        if(!$itemStmt->execute()){
            die("Item Insert Error: ".$itemStmt->error);
        }

        /* Update Stock */
        $update = $conn->prepare("
            UPDATE products 
            SET quantity = quantity - ? 
            WHERE product_id=? AND quantity >= ?
        ");

        if($update){
            $update->bind_param("iii",
                $item['qty'],$id,$item['qty']
            );
            $update->execute();
        }
    }

    /* ================= INSERT PAYMENT ================= */
    $payStmt = $conn->prepare("
        INSERT INTO payments
        (order_id,payment_method,transaction_id,amount,status)
        VALUES (?,?,?,?,?)
    ");

    if(!$payStmt){
        die("Payment SQL Error: ".$conn->error);
    }

    $payStmt->bind_param("issis",
        $order_id,
        $method,
        $transaction_id,
        $total,
        $status
    );

    if(!$payStmt->execute()){
        die("Payment Insert Error: ".$payStmt->error);
    }

    /* Clear Cart */
    unset($_SESSION['cart']);

    header("Location: invoice.php?id=".$order_id);
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout - Advance Power</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://unpkg.com/html5-qrcode"></script>

<style>
body{background:#f4f7fb;font-family:Segoe UI;}
.header{background:#0d6efd;color:white;padding:18px;text-align:center;font-size:22px;font-weight:600;}
.box{background:white;padding:30px;border-radius:15px;box-shadow:0 15px 35px rgba(0,0,0,0.08);max-width:650px;margin:40px auto;}
.total{background:#e7f1ff;padding:15px;border-radius:10px;font-weight:bold;color:#0d6efd;text-align:center;margin-bottom:20px;}
.btn-blue{background:#0d6efd;color:white;border:none;padding:12px;border-radius:30px;width:100%;font-weight:600;}
.paybox{background:#f8f9ff;padding:15px;border-radius:10px;margin-top:10px;display:none;}
</style>

<script>
function showOption(v){
    document.getElementById("upiBox").style.display="none";
    document.getElementById("cardBox").style.display="none";

    if(v=="UPI") document.getElementById("upiBox").style.display="block";
    if(v=="Card") document.getElementById("cardBox").style.display="block";
}

function startScanner(){
    let scanner = new Html5Qrcode("reader");
    scanner.start(
        { facingMode:"environment" },
        { fps:10, qrbox:250 },
        (txt)=>{
            alert("Payment QR scanned ✔");
            scanner.stop();
        }
    );
}
</script>
</head>

<body>

<div class="header">
Advance Power Corporation - Checkout
</div>

<div class="box">

<div class="total">
Total : ₹<?php echo $total; ?>
</div>

<form method="POST">

<input name="name" class="form-control mb-3" placeholder="Full Name" required>
<input name="email" type="email" class="form-control mb-3" placeholder="Email" required>
<input name="phone" class="form-control mb-3" placeholder="Phone" required>
<textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>

<select name="payment_method" class="form-control mb-3" onchange="showOption(this.value)" required>
<option value="">Select Payment</option>
<option value="Cash">Cash On Delivery</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
</select>

<!-- CARD -->
<div id="cardBox" class="paybox">
<input class="form-control mb-2" placeholder="Card Number">
<input class="form-control mb-2" placeholder="Expiry">
<input class="form-control mb-2" placeholder="CVV">
</div>

<!-- UPI -->
<div id="upiBox" class="paybox">
<p class="fw-bold text-primary">Scan & Pay via UPI</p>
<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode($upi_link); ?>">
<br><br>
<button type="button" onclick="startScanner()" class="btn btn-warning">
Open QR Scanner
</button>
<div id="reader" style="width:260px;margin-top:15px;"></div>
</div>

<button name="placeorder" class="btn-blue mt-3">
Place Order
</button>

</form>
</div>

</body>
</html>