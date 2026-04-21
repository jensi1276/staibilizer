<?php
session_start();

$conn = new mysqli("localhost","root","","electro");
if($conn->connect_error){
    die("Connection Failed");
}

if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: shop.php");
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($product['product_name']); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{--orange:#ff6a00;}
body{background:#f8f9fa;}
.price{color:var(--orange);font-size:24px;font-weight:bold;}
.btn-cart{background:var(--orange);color:white;border:none;border-radius:25px;padding:10px 20px;}
.btn-cart:disabled{background:gray;}
</style>
</head>

<body>

<div class="container py-5">

<a href="shop.php" class="btn btn-secondary mb-4">⬅ Back to Shop</a>

<div class="card p-4 shadow">
<div class="row">

<!-- IMAGE -->
<div class="col-md-5 text-center">
<img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
class="img-fluid" style="max-height:300px;">
</div>

<!-- DETAILS -->
<div class="col-md-7">
<h2><?php echo htmlspecialchars($product['product_name']); ?></h2>

<p class="price">₹<?php echo $product['price']; ?></p>

<p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>

<p>
<strong>Status:</strong>
<?php if($product['quantity'] > 0): ?>
<span class="text-success">In Stock (<?php echo $product['quantity']; ?>)</span>
<?php else: ?>
<span class="text-danger">Out Of Stock</span>
<?php endif; ?>
</p>

<!-- ADD TO CART -->
<form action="addtocart.php" method="POST">
<input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

<input type="number" name="quantity"
class="form-control mb-3"
value="1" min="1"
max="<?php echo $product['quantity']; ?>"
<?php if($product['quantity'] <= 0) echo "disabled"; ?>>

<button class="btn-cart"
<?php if($product['quantity'] <= 0) echo "disabled"; ?>>
Add To Cart
</button>
</form>

<!-- WISHLIST -->
<a href="wishlist.php?add=<?php echo $product['product_id']; ?>" 
class="btn btn-outline-danger mt-3">
❤️ Add to Wishlist
</a>

</div>

</div>
</div>

</div>

</body>
</html>
