<?php
session_start();
?>
<html lang="en">

<head>
<style>
   .service-link {
    text-decoration: none;
    color: inherit;
    display: block;
    height: 100%;
}

.service-box {
    transition: all 0.3s ease;
    cursor: pointer;
}

.service-box:hover {
    background-color: #f8f9fa;
    transform: translateY(-6px);
}

.service-box i {
    min-width: 40px;
}
</style>
    <meta charset="utf-8">
    <title>Electronic shop</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar p-0">
        <div class="row gx-0 bg-primary px-5 align-items-center">
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="navbar navbar-light position-relative" style="width: 250px;">
                    <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button"
                        data-bs-toggle="collapse" data-bs-target="#allCat">
                        <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4>
                    </button>
                    <div class="collapse navbar-collapse rounded-bottom" id="allCat">
                        <div class="navbar-nav ms-auto py-0">
                            <ul class="list-unstyled categories-bars">
                                <li>
                        <div class="categories-bars-item">
                            <a href="shop.php">raw Material</a>
                        </div>
                    </li>
                    <li>
                        <div class="categories-bars-item">
                            <a href="shop.php">Stabilizer</a>
                        </div>
                    </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-12 col-lg-9">
                <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                    <a href="" class="navbar-brand d-block d-lg-none">
                        <h1 class="display-5 text-secondary m-0"><i
                                class="fas fa-shopping-bag text-white me-2"></i>Electro</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars fa-1x"></span>
                    </button>
                    <?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$logged_in = isset($_SESSION['username']);
$username  = $_SESSION['username'] ?? '';
?>

<div class="collapse navbar-collapse" id="navbarCollapse">
    <div class="navbar-nav ms-auto py-0">
        <a href="index.php" class="nav-item nav-link active">Home</a>
        <a href="shop.php" class="nav-item nav-link">Shop</a>
        <a href="register.php" class="nav-item nav-link">register</a>
        <a href="admin_login.php" class="nav-item nav-link me-2">Admin</a>
		<a href="ordertracking.php" class="nav-item nav-link me-2">ordertracking</a>
        <a href="contact.php" class="nav-item nav-link me-2">Contact</a>

        <div class="nav-item dropdown d-block d-lg-none mb-3">
            <a href="shop.php" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">All Category</a>
            <div class="dropdown-menu m-0">
                <ul class="list-unstyled categories-bars">
                    <li>
                        <div class="categories-bars-item">
                            <a href="shop.php">raw Material</a>
                        </div>
                    </li>
                    <li>
                        <div class="categories-bars-item">
                            <a href="shop.php">Stabilizer</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <a href="" class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0">
        <i class="fa fa-mobile-alt me-2"></i> +91 63549 86004
    </a>

    <!-- ✅ LOGIN USER PART (added only) -->
    <div class="d-flex align-items-center ms-3">
        <?php if($logged_in): ?>
            <span class="text-white me-2">Hello, <?php echo htmlspecialchars($username); ?></span>
            <a href="logoutt.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-sm">Login</a>
        <?php endif; ?>
    </div>
</div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Carousel Start -->
    <div class="container-fluid carousel bg-light px-0">
        <div class="row g-0 justify-content-end">
            <div class="col-12 col-lg-7 col-xl-9">
                <div class="header-carousel owl-carousel bg-light py-5">
                    <div class="row g-0 header-carousel-item align-items-center">
                        <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                            <img src="uploads/WhatsApp Image 2026-02-26 at 8.02.38 AM (1).jpeg" class="img-fluid w-100" alt="Image">
                        </div>
                        <div class="col-xl-6 carousel-content p-4">
    <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight"
        data-wow-delay="0.1s" style="letter-spacing: 3px;">
        Advance Power Corporation
    </h4>

    <h1 class="display-3 text-capitalize mb-4 wow fadeInRight"
        data-wow-delay="0.3s">
        Premium Voltage Stabilizers For Home & Industry
    </h1>

    <p class="text-dark wow fadeInRight"
        data-wow-delay="0.5s">
        Protect Your Appliances From Voltage Fluctuation With High Quality Stabilizers
    </p>

    <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight"
        data-wow-delay="0.7s"
        href="shop.php?category=Stabilizer">
        Shop Stabilizer
    </a>
</div>
                    </div>
                    <div class="row g-0 header-carousel-item align-items-center">
                        <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                            <img src="uploads/WhatsApp Image 2026-02-26 at 8.03.00 AM.jpeg" class="img-fluid w-100" alt="Image">
                        </div>
                        <div class="col-xl-6 carousel-content p-4">
    <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight"
        data-wow-delay="0.1s"
        style="letter-spacing: 3px;">
        High Quality Raw Materials
    </h4>

    <h1 class="display-3 text-capitalize mb-4 wow fadeInRight"
        data-wow-delay="0.3s">
        Premium Stabilizer Raw Materials For Manufacturing
    </h1>

    <p class="text-dark wow fadeInRight"
        data-wow-delay="0.5s">
        Reliable Components, Copper Parts, Transformers & Electronic Materials For Stabilizer Production
    </p>

    <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight"
        data-wow-delay="0.7s"
        href="shop.php?category=Raw%20Material">
        Shop Raw Material
    </a>
</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Services Start -->
<div class="container-fluid px-0">
    <div class="row g-0">

        <!-- Service 1 -->
        <div class="col-6 col-md-4 col-lg-2 border-start border-end wow fadeInUp" data-wow-delay="0.1s">
            <a href="return.html" class="service-link">
                <div class="service-box p-4 h-100">
                    <div class="d-flex align-items-center">
                        <i class="fa fa-sync-alt fa-2x text-primary"></i>
                        <div class="ms-3">
                            <h6 class="text-uppercase mb-1">Free Return</h6>
                            <p class="mb-0 small">30 days money back guarantee</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Service 2 -->
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.2s">
            <a href="shipping.html" class="service-link">
                <div class="service-box p-4 h-100">
                    <div class="d-flex align-items-center">
                        <i class="fab fa-telegram-plane fa-2x text-primary"></i>
                        <div class="ms-3">
                            <h6 class="text-uppercase mb-1">Free Shipping</h6>
                            <p class="mb-0 small">Free shipping on all orders</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Service 3 -->
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.3s">
            <a href="support.php" class="service-link">
                <div class="service-box p-4 h-100">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-life-ring fa-2x text-primary"></i>
                        <div class="ms-3">
                            <h6 class="text-uppercase mb-1">Support 24/7</h6>
                            <p class="mb-0 small">Online support all day</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Service 4 -->
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.4s">
            <a href="giftcard.php" class="service-link">
                <div class="service-box p-4 h-100">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-credit-card fa-2x text-primary"></i>
                        <div class="ms-3">
                            <h6 class="text-uppercase mb-1">Gift Card</h6>
                            <p class="mb-0 small">Orders above $50</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Service 5 -->
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.5s">
            <a href="payment.php" class="service-link">
                <div class="service-box p-4 h-100">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-lock fa-2x text-primary"></i>
                        <div class="ms-3">
                            <h6 class="text-uppercase mb-1">Secure Payment</h6>
                            <p class="mb-0 small">100% secure checkout</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Service 6 -->
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.6s">
            <a href="onlineservice.php" class="service-link">
                <div class="service-box p-4 h-100">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-blog fa-2x text-primary"></i>
                        <div class="ms-3">
                            <h6 class="text-uppercase mb-1">Online Service</h6>
                            <p class="mb-0 small">Easy online service</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>
<!-- Services End -->


    


    <?php


// Database connection
$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error) die("DB Error");

// Get selected category from GET (if any)
$selected_category = $_GET['category'] ?? '';

// Fetch categories dynamically (but we know you have only Stabilizer & Raw Material)
$categories = ['Stabilizer','Raw Material'];

// Fetch products (filter by category if selected)
if($selected_category){
    $products = $conn->prepare("SELECT * FROM products WHERE status='Active' AND category=? ORDER BY product_id DESC");
    $products->bind_param("s", $selected_category);
    $products->execute();
    $products = $products->get_result();
} else {
    $products = $conn->query("SELECT * FROM products WHERE status='Active' ORDER BY product_id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Our Products - Advance Power Corporation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f5f5f5;}
.header{
    background:#0d6efd;
    color:white;
    padding:15px 20px;
    text-align:center;
    margin-bottom:20px;
    border-radius:8px;
}
.category-bar{
    margin-bottom:20px;
    text-align:center;
}
.category-bar a{
    display:inline-block;
    margin:0 5px;
    padding:8px 15px;
    border-radius:20px;
    text-decoration:none;
    color:#0d6efd;
    border:1px solid #0d6efd;
    transition:0.3s;
}
.category-bar a.active, .category-bar a:hover{
    background:#0d6efd;
    color:white;
}
.product-card{
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    background:#fff;
    margin-bottom:20px;
    position:relative;
}
.product-card img{
    width:100%;
    height:200px;
    object-fit:cover;
}
.product-info{
    padding:15px;
}
.product-info h5{
    font-size:18px;
    margin-bottom:10px;
}
.product-info p{
    font-size:14px;
    color:#555;
}
.badge-new{
    position:absolute;
    top:10px;
    left:10px;
    background:#0d6efd;
    color:white;
    padding:5px 10px;
    font-size:12px;
    font-weight:bold;
    border-radius:4px;
}
</style>
</head>

<body>

<div class="container py-4">

    <div class="header">
        <h2>Our Products - Advance Power Corporation</h2>
    </div>

    <!-- Category Filter -->
    <div class="category-bar">
        <a href="index.php" class="<?php echo ($selected_category=='')?'active':''; ?>">All</a>
        <?php foreach($categories as $cat){ ?>
            <a href="index.php?category=<?php echo urlencode($cat); ?>" class="<?php echo ($selected_category==$cat)?'active':''; ?>">
                <?php echo $cat; ?>
            </a>
        <?php } ?>
    </div>

    <!-- Products Grid -->
    <div class="row">
    <?php if($products->num_rows>0){ ?>
        <?php while($p=$products->fetch_assoc()){ ?>
            <div class="col-md-4">
                <div class="product-card">
                    <?php if(!empty($p['image'])){ ?>
                        <img src="uploads/<?php echo $p['image']; ?>" alt="<?php echo $p['product_name']; ?>">
                    <?php }else{ ?>
                        <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image">
                    <?php } ?>

                    <!-- New Badge for recently added products -->
                    <?php 
                        // If product added in last 7 days
                        $created_date = strtotime($p['created_at'] ?? date('Y-m-d'));
                        if(time() - $created_date < 7*24*60*60){ 
                            echo '<div class="badge-new">New</div>';
                        }
                    ?>

                    <div class="product-info">
                        <h5><?php echo $p['product_name']; ?></h5>
                        <p>₹<?php echo number_format($p['price'],2); ?></p>
                        <p>Stock: <?php echo $p['quantity']; ?></p>
                        <a href="shop.php?product_id=<?php echo $p['product_id']; ?>" class="btn btn-primary">Buy Now</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php }else{ ?>
        <div class="col-12 text-center">
            <p>No products available in this category.</p>
        </div>
    <?php } ?>
    </div>
</div>

</body>
</html>
    


    <!-- Bestseller Products Start -->
    <div class="container-fluid products pb-5">
        <div class="container products-mini py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                    data-wow-delay="0.1s">Bestseller Products</h4>
                <p class="mb-0 wow fadeInUp" data-wow-delay="0.2s">Lorem ipsum dolor sit amet consectetur adipisicing
                    elit. Modi, asperiores ducimus sint quos tempore officia similique quia? Libero, pariatur
                    consectetur?</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="uploads/raw.jpg" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="shop.php" class="d-block mb-2">STABILIZER</a>
                                    <a href="shop.php" class="d-block h4">SINGLE PHASESERVO STABILIZER</a>
                                    <del class="me-2 fs-5">$300500</del>
                                    <span class="text-primary fs-5">$30500</span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="shop.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                            <div class="d-flex">
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                        class="rounded-circle btn-sm-square border"><i
                                            class="fas fa-random"></i></i></a>
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                        class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="uploads/WhatsApp Image 2026-02-26 at 8.02.40 AM (1).jpeg" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="shop.php"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="shop.php" class="d-block mb-2"> STABILIZER</a>
                                    <a href="shop.php" class="d-block h4">THREE PHASE AIR COOLEDSERVO STABILIZER</a>
                                    <del class="me-2 fs-5">$60500</del>
                                    <span class="text-primary fs-5">$60500</span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="shop.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                            <div class="d-flex">
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                        class="rounded-circle btn-sm-square border"><i
                                            class="fas fa-random"></i></i></a>
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                        class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="uploads/WhatsApp Image 2026-02-26 at 8.02.38 AM.jpeg" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="shop.php"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="shop.php" class="d-block mb-2">STABILIZER</a>
                                    <a href="shop.php" class="d-block h4">THREE PHASEOIL COOLED STABILIZER</a>
                                    <del class="me-2 fs-5">$2923000</del>
                                    <span class="text-primary fs-5">$292300</span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="shop.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                            <div class="d-flex">
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                        class="rounded-circle btn-sm-square border"><i
                                            class="fas fa-random"></i></i></a>
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                        class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="uploads/WhatsApp Image 2026-02-26 at 8.03.01 AM.jpeg" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="shop.php"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="shop.php" class="d-block mb-2">RAW MATERIALS</a>
                                    <a href="shop.php" class="d-block h4">DIMMER COIL</a>
                                    <del class="me-2 fs-5">$45000</del>
                                    <span class="text-primary fs-5">$4500</span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="shop.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                            <div class="d-flex">
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                        class="rounded-circle btn-sm-square border"><i
                                            class="fas fa-random"></i></i></a>
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                        class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="uploads/WhatsApp Image 2026-02-26 at 8.02.59 AM.jpeg" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="shop.php"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="shop.php" class="d-block mb-2">RAW MATERIALS</a>
                                    <a href="shop.php" class="d-block h4">CHAKKAR CARBON</a>
                                    <del class="me-2 fs-5">$5000.00</del>
                                    <span class="text-primary fs-5">$500.00</span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="shop.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                            <div class="d-flex">
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                        class="rounded-circle btn-sm-square border"><i
                                            class="fas fa-random"></i></i></a>
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                        class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="uploads/WhatsApp Image 2026-02-26 at 8.03.15 AM.jpeg" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="shop.php"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="shop.php" class="d-block mb-2">RAW MATERIALS</a>
                                    <a href="shop.php" class="d-block h4">SERVO PCB</a>
                                    <del class="me-2 fs-5">$1700</del>
                                    <span class="text-primary fs-5">$1500</span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="shop.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                            <div class="d-flex">
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                        class="rounded-circle btn-sm-square border"><i
                                            class="fas fa-random"></i></i></a>
                                <a href="shop.php"
                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                        class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bestseller Products End -->


    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-4 rounded mb-5" style="background: rgba(255, 255, 255, .03);">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="rounded p-4">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mb-4"
                            style="width: 70px; height: 70px;">
                            <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="text-white">Address</h4>
                            <p class="mb-2">123 Street New York.USA</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="rounded p-4">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mb-4"
                            style="width: 70px; height: 70px;">
                            <i class="fas fa-envelope fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="text-white">Mail Us</h4>
                            <p class="mb-2">info@example.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="rounded p-4">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mb-4"
                            style="width: 70px; height: 70px;">
                            <i class="fa fa-phone-alt fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="text-white">Telephone</h4>
                            <p class="mb-2">(+012) 3456 7890</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="rounded p-4">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mb-4"
                            style="width: 70px; height: 70px;">
                            <i class="fab fa-firefox-browser fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="text-white">Yoursite@ex.com</h4>
                            <p class="mb-2">(+012) 3456 7890</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-white"><a href="#" class="border-bottom text-white"><i
                                class="fas fa-copyright text-light me-2"></i>Your Site Name</a>, All right
                        reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-white">

                    <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    Designed By <a class="border-bottom text-white" href="https://htmlcodex.com">HTML Codex</a>.
                    Distributed By <a class="border-bottom text-white" href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>


    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>