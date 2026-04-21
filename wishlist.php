<?php
session_start();
$conn = new mysqli("localhost","root","","electro");

if($conn->connect_error){
    die("Connection Failed");
}

/* =========================
   ADD TO WISHLIST
========================= */
if(isset($_GET['add'])){
    $id = intval($_GET['add']);
    $_SESSION['wishlist'][$id] = $id;
    header("Location: wishlist.php");
    exit;
}

/* =========================
   REMOVE FROM WISHLIST
========================= */
if(isset($_GET['remove'])){
    $id = intval($_GET['remove']);
    unset($_SESSION['wishlist'][$id]);
    header("Location: wishlist.php");
    exit;
}

/* =========================
   VIEW PRODUCT DETAIL
========================= */
$viewProduct = null;
if(isset($_GET['view'])){
    $id = intval($_GET['view']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        $viewProduct = $result->fetch_assoc();
    }
}

/* =========================
   ADD TO CART + STOCK UPDATE
========================= */
if(isset($_POST['addtocart'])){

    $id = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);

    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $product = $result->fetch_assoc();

        if($qty > 0 && $qty <= $product['quantity']){

            // Add to cart session
            $_SESSION['cart'][] = [
                "id"=>$product['product_id'],
                "name"=>$product['product_name'],
                "price"=>$product['price'],
                "qty"=>$qty,
                "image"=>$product['image']
            ];

            // 🔥 STOCK REDUCE HERE
            $newQty = $product['quantity'] - $qty;
            $update = $conn->prepare("UPDATE products SET quantity=? WHERE product_id=?");
            $update->bind_param("ii",$newQty,$id);
            $update->execute();

            header("Location: shop.php");
            exit;

        }else{
            $error = "Not enough stock!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Wishlist</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">

<h2 class="mb-4">❤️ My Wishlist</h2>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<!-- PRODUCT DETAIL -->
<?php if($viewProduct): ?>
<div class="card p-4 mb-4 shadow">
<div class="row">
<div class="col-md-4 text-center">
<img src="uploads/<?php echo htmlspecialchars($viewProduct['image']); ?>" class="img-fluid">
</div>
<div class="col-md-8">
<h3><?php echo htmlspecialchars($viewProduct['product_name']); ?></h3>
<h4 class="text-warning">₹<?php echo $viewProduct['price']; ?></h4>
<p>Category: <?php echo htmlspecialchars($viewProduct['category']); ?></p>
<p>Available Stock: <?php echo $viewProduct['quantity']; ?></p>

<form method="POST">
<input type="hidden" name="product_id" value="<?php echo $viewProduct['product_id']; ?>">
<input type="number" name="quantity" value="1" min="1"
max="<?php echo $viewProduct['quantity']; ?>"
class="form-control mb-2" required>

<button name="addtocart" class="btn btn-warning">
Add To Cart
</button>
</form>

<a href="wishlist.php" class="btn btn-secondary mt-2">Close</a>
</div>
</div>
</div>
<?php endif; ?>

<!-- WISHLIST PRODUCTS -->
<div class="row">

<?php
if(!empty($_SESSION['wishlist'])){
    foreach($_SESSION['wishlist'] as $id){

        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
?>

<div class="col-md-3 mb-4">
<div class="card p-3 text-center shadow">

<a href="wishlist.php?view=<?php echo $row['product_id']; ?>">
<img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" height="150">
</a>

<h6 class="mt-2">
<a href="wishlist.php?view=<?php echo $row['product_id']; ?>" style="text-decoration:none;color:black;">
<?php echo htmlspecialchars($row['product_name']); ?>
</a>
</h6>

<p>₹<?php echo $row['price']; ?></p>

<a href="wishlist.php?remove=<?php echo $row['product_id']; ?>"
class="btn btn-danger btn-sm">
Remove
</a>

</div>
</div>

<?php
        }
    }
}else{
    echo "<p>Wishlist Empty</p>";
}
?>

</div>

<a href="shop.php" class="btn btn-warning mt-3">Back To Shop</a>

</div>
</body>
</html>
