<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Buy Now</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
function showFields(){
    var method=document.getElementById("payment").value;
    document.getElementById("upi").style.display="none";
    document.getElementById("card").style.display="none";

    if(method=="UPI"){
        document.getElementById("upi").style.display="block";
    }
    if(method=="Card"){
        document.getElementById("card").style.display="block";
    }
}
</script>

</head>
<body class="bg-light">

<div class="container mt-5">
<h3>Delivery & Payment</h3>

<form action="place_order.php" method="POST" class="bg-white p-4 rounded shadow">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
<input type="text" name="mobile" class="form-control mb-3" placeholder="Mobile Number" required>
<textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>

<select name="payment" id="payment" onchange="showFields()" class="form-control mb-3" required>
<option value="">Select Payment</option>
<option value="Cash on Delivery">Cash on Delivery</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
<option value="Net Banking">Net Banking</option>
</select>

<div id="upi" style="display:none;">
<input type="text" name="upi_id" class="form-control mb-3" placeholder="Enter UPI ID">
</div>

<div id="card" style="display:none;">
<input type="text" name="card_number" class="form-control mb-2" placeholder="Card Number">
<input type="text" name="expiry" class="form-control mb-2" placeholder="MM/YY">
<input type="text" name="cvv" class="form-control mb-3" placeholder="CVV">
</div>

<button class="btn btn-primary w-100">Place Order</button>

</form>
</div>
</body>
</html>
