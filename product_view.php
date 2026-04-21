<?php
session_start();

$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error){ die("Connection Failed"); }

if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if(!$product){
    echo "Product not found";
    exit;
}

/* ===== CART COUNT ===== */
$totalQty = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $totalQty += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $product['product_name']; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{--blue:#0d6efd;}
body{background:#f4f7fb;font-family:Segoe UI;}

.header{
background:var(--blue);
color:white;
padding:16px;
display:flex;
justify-content:space-between;
align-items:center;
}

.product-box{
background:white;
border-radius:20px;
padding:30px;
box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

.blur{filter:blur(3px);opacity:0.6;}

.btn-cart{
background:var(--blue);
color:white;
border:none;
padding:12px;
border-radius:30px;
font-weight:500;
}
.btn-cart:disabled{background:gray;}

.desc-table td{
padding:12px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
<h4>Advance Power Corporation</h4>
<div>🛒 Cart (<?php echo $totalQty; ?>)</div>
</div>

<div class="container py-5">

<a href="shop.php" class="btn btn-outline-primary mb-4">← Back</a>

<div class="product-box">

<div class="row">

<!-- IMAGE -->
<div class="col-md-5">
<img src="uploads/<?php echo $product['image']; ?>"
class="img-fluid <?php if($product['quantity']<=0) echo 'blur'; ?>">
</div>

<!-- INFO -->
<div class="col-md-7">

<h3><?php echo $product['product_name']; ?></h3>
<h4 class="text-primary mb-3">₹<?php echo $product['price']; ?></h4>

<?php if($product['quantity']<=0): ?>
<div class="text-danger fw-bold mb-3">OUT OF STOCK</div>
<?php endif; ?>

<form method="POST" action="addtocart.php">

<input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

<label>Quantity</label>
<input type="number"
name="quantity"
value="1"
min="1"
max="<?php echo $product['quantity']; ?>"
class="form-control mb-3"
<?php if($product['quantity']<=0) echo "disabled"; ?>
required>

<button class="btn-cart w-100"
name="addtocart"
<?php if($product['quantity']<=0) echo "disabled"; ?>>
Add To Cart
</button>

</form>

</div>
</div>

<!-- ===== DESCRIPTION TABLE ===== -->
<div class="mt-4">

<h5 class="mb-3">Product Details</h5>

<table class="table table-bordered desc-table">

<tr>
<td width="200"><strong>Product Name</strong></td>
<td><?php echo $product['product_name']; ?></td>
</tr>

<tr>
<td><strong>Category</strong></td>
<td><?php echo $product['category']; ?></td>
</tr>

<tr>
<td><strong>Price</strong></td>
<td>₹<?php echo $product['price']; ?></td>
</tr>

<tr>
<td><strong>Stock</strong></td>
<td><?php echo $product['quantity']; ?></td>
</tr>

<tr>
<td><strong>Description</strong></td>
<td><?php echo nl2br($product['description']); ?></td>
</tr>

</table>

</div>

</div>
</div>

</body>
</html>