<?php
session_start();

$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error){ die("Connection Failed"); }

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$selectedCategory = $_GET['category'] ?? '';

/* ===== CART COUNT ===== */
$totalQty = 0;
foreach($_SESSION['cart'] as $item){
    $totalQty += $item['qty'];
}

/* ===== PRODUCT QUERY ===== */
$productQuery = null;

if(!empty($selectedCategory)){
    $stmt = $conn->prepare("SELECT * FROM products WHERE category=? ORDER BY product_id DESC");
    $stmt->bind_param("s",$selectedCategory);
    $stmt->execute();
    $productQuery = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Advance Power Corporation</title>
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

/* CART CLICK */
.cart-click{
cursor:pointer;
font-weight:600;
}

/* CATEGORY */
.cat-box{
background:white;
border-radius:20px;
padding:50px;
text-align:center;
font-size:22px;
font-weight:600;
cursor:pointer;
transition:0.3s;
box-shadow:0 15px 30px rgba(0,0,0,0.08);
border:2px solid transparent;
}
.cat-box:hover{
transform:translateY(-6px);
border-color:var(--blue);
}

/* PRODUCT */
.product-card{
background:white;
border-radius:20px;
padding:20px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:0.3s;
}
.product-card:hover{transform:translateY(-5px);}

.product-img{
height:180px;
object-fit:cover;
width:100%;
border-radius:12px;
}

/* BLUR WHEN OUT OF STOCK */
.blur{
filter:blur(3px);
opacity:0.6;
}

/* BUTTON */
.btn-cart{
background:var(--blue);
color:white;
border:none;
padding:10px;
border-radius:30px;
font-weight:500;
}
.btn-cart:disabled{background:gray;}
</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="header">
<h4>Advance Power Corporation</h4>

<div class="cart-click" onclick="window.location='cart.php'">
🛒 Cart (<?php echo $totalQty; ?>)
</div>
</div>

<div class="container py-5">

<?php if(empty($selectedCategory)): ?>

<!-- ===== CATEGORY FIRST ===== -->
<div class="row justify-content-center g-4">

<div class="col-md-5">
<a href="shop.php?category=Stabilizer" style="text-decoration:none;color:black;">
<div class="cat-box">⚡ Stabilizer</div>
</a>
</div>

<div class="col-md-5">
<a href="shop.php?category=Raw Material" style="text-decoration:none;color:black;">
<div class="cat-box">🧩 Raw Material</div>
</a>
</div>

</div>

<?php else: ?>

<a href="shop.php" class="btn btn-outline-primary mb-4">← Back</a>

<h5 class="mb-4"><?php echo htmlspecialchars($selectedCategory); ?> Products</h5>

<div class="row">

<?php while($row = $productQuery->fetch_assoc()): ?>

<?php
$out = ($row['quantity'] <= 0);
?>

<div class="col-md-3 mb-4">
<div class="product-card">

<img src="uploads/<?php echo $row['image']; ?>"
class="product-img mb-2 <?php if($out) echo 'blur'; ?>">

<h6><?php echo $row['product_name']; ?></h6>

<p class="fw-bold text-primary">₹<?php echo $row['price']; ?></p>

<?php if($out): ?>
<div class="text-danger fw-bold mb-2">OUT OF STOCK</div>
<?php endif; ?>

<a href="product_view.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-sm btn-outline-primary w-100 mb-2">
View
</a>

<form method="POST" action="addtocart.php">

<input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">

<input type="number"
name="quantity"
value="1"
min="1"
max="<?php echo $row['quantity']; ?>"
class="form-control mb-2"
<?php if($out) echo "disabled"; ?>
required>

<button class="btn-cart w-100"
name="addtocart"
<?php if($out) echo "disabled"; ?>>
Add To Cart
</button>

</form>

</div>
</div>

<?php endwhile; ?>

</div>

<?php endif; ?>

</div>
</body>
</html>