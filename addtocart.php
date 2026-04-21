<?php
session_start();

/* ===== LOGIN CHECK ===== */
if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}

/* ===== DB CONNECTION ===== */
$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error){
    die("Database Connection Failed : ".$conn->connect_error);
}

/* ===== CART SESSION ===== */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===== ADD TO CART ===== */
if(isset($_POST['addtocart'])){

    $id  = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);

    if($qty <= 0) $qty = 1;

    /* ===== GET PRODUCT ===== */
    $stmt = $conn->prepare("SELECT product_id, product_name, price, image, quantity FROM products WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if(!$row){
        header("Location: shop.php");
        exit();
    }

    /* ===== STOCK CHECK ===== */
    if($row['quantity'] <= 0){
        header("Location: shop.php?error=outofstock");
        exit();
    }

    if(isset($_SESSION['cart'][$id])){

        $newQty = $_SESSION['cart'][$id]['qty'] + $qty;

        if($newQty > $row['quantity']){
            $newQty = $row['quantity'];
        }

        $_SESSION['cart'][$id]['qty'] = $newQty;

    }else{

        if($qty > $row['quantity']){
            $qty = $row['quantity'];
        }

        $_SESSION['cart'][$id] = [
            "name"  => $row['product_name'],
            "price" => $row['price'],
            "qty"   => $qty,
            "image" => $row['image']
        ];
    }

    header("Location: cart.php?added=1");
    exit();
}

/* ===== DIRECT ACCESS BLOCK ===== */
header("Location: shop.php");
exit();
?>