<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error) die("DB Error");

/* uploads folder */
if(!is_dir("uploads")){
    mkdir("uploads",0777,true);
}

$page=$_GET['page'] ?? "dashboard";
$edit=null;

/* ================= AUTO STATUS FIX ================= */
/* qty 0 hoy to auto Out Of Stock */
$conn->query("UPDATE products SET status='Out Of Stock' WHERE quantity<=0");
$conn->query("UPDATE products SET status='Active' WHERE quantity>0");

/* ================= DELETE PRODUCT ================= */
if(isset($_GET['delete_product'])){
    $id=intval($_GET['delete_product']);

    /* delete image */
    $stmt=$conn->prepare("SELECT image FROM products WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res=$stmt->get_result();
    if($row=$res->fetch_assoc()){
        if(!empty($row['image']) && file_exists("uploads/".$row['image'])){
            unlink("uploads/".$row['image']);
        }
    }

    /* IMPORTANT → order_items ma hoy to pahela delete */
    $stmt=$conn->prepare("DELETE FROM order_items WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    /* now delete product */
    $stmt=$conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: dashboard.php?page=products");
    exit;
}

/* ================= DELETE CUSTOMER ================= */
if(isset($_GET['delete_customer'])){
    $id=intval($_GET['delete_customer']);

    $stmt=$conn->prepare("DELETE FROM customers WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: dashboard.php?page=customers");
    exit;
}

/* ================= EDIT PRODUCT ================= */
if(isset($_GET['edit'])){
    $id=intval($_GET['edit']);
    $stmt=$conn->prepare("SELECT * FROM products WHERE product_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $edit=$stmt->get_result()->fetch_assoc();
}

/* ================= SAVE PRODUCT ================= */
if(isset($_POST['save'])){

    $id=intval($_POST['id']);
    $name=$_POST['name'];
    $desc=$_POST['desc'];
    $price=$_POST['price'];
    $cat=$_POST['category'];
    $qty=$_POST['quantity'];

    /* status auto */
    $status=$qty>0?"Active":"Out Of Stock";

    $image=$_POST['old_image'] ?? "";

    /* image upload */
    if(!empty($_FILES['image']['name'])){

        if($image && file_exists("uploads/".$image)){
            unlink("uploads/".$image);
        }

        $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
        $image=time().".".$ext;
        move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$image);
    }

    if($id>0){
        $stmt=$conn->prepare("UPDATE products SET product_name=?,description=?,price=?,category=?,quantity=?,image=?,status=? WHERE product_id=?");
        $stmt->bind_param("ssissssi",$name,$desc,$price,$cat,$qty,$image,$status,$id);
        $stmt->execute();
    }else{
        $stmt=$conn->prepare("INSERT INTO products(product_name,description,price,category,quantity,image,status) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param("ssissss",$name,$desc,$price,$cat,$qty,$image,$status);
        $stmt->execute();
    }

    header("Location: dashboard.php?page=products");
    exit;
}
/* ================= ORDER ACTION ================= */
$orderMessage="";

if(isset($_POST['update_order'])){

    $oid=intval($_POST['order_id']);
    $action=$_POST['action'];

    /* get order info */
    $stmt=$conn->prepare("SELECT * FROM orders WHERE order_id=?");
    $stmt->bind_param("i",$oid);
    $stmt->execute();
    $order=$stmt->get_result()->fetch_assoc();

    if($action=="Complete"){

        /* 1️⃣ update order table */
        $stmt=$conn->prepare("UPDATE orders SET payment_status='Completed' WHERE order_id=?");
        $stmt->bind_param("i",$oid);
        $stmt->execute();

        /* 2️⃣ update payment table (NOT INSERT) */
        $stmt=$conn->prepare("UPDATE payments SET status='Paid' WHERE order_id=?");
        $stmt->bind_param("i",$oid);
        $stmt->execute();

        $orderMessage="Order Completed & Payment Updated";
    }

    if($action=="Failed"){

        /* delete payment */
        $stmt=$conn->prepare("DELETE FROM payments WHERE order_id=?");
        $stmt->bind_param("i",$oid);
        $stmt->execute();

        /* delete order items */
        $stmt=$conn->prepare("DELETE FROM order_items WHERE order_id=?");
        $stmt->bind_param("i",$oid);
        $stmt->execute();

        /* delete order */
        $stmt=$conn->prepare("DELETE FROM orders WHERE order_id=?");
        $stmt->bind_param("i",$oid);
        $stmt->execute();

        $orderMessage="Order Failed & Deleted";
    }
}
/* dashboard data */
$total=$conn->query("SELECT COUNT(*) t FROM products")->fetch_assoc()['t'];
$totalCustomers=$conn->query("SELECT COUNT(*) t FROM customers")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:230px;height:100vh;background:#0d6efd;position:fixed;color:white;padding:20px;}
.sidebar a{color:white;display:block;padding:10px;text-decoration:none}
.sidebar a:hover{background:#0b5ed7}
.content{margin-left:230px;padding:20px;background:#eef4ff;min-height:100vh;}
.product-img{width:60px;height:60px;object-fit:cover;border-radius:6px;}
</style>
</head>

<body>

<div class="sidebar">
<h4>Admin Panel</h4>
<a href="dashboard.php">Dashboard</a>
<a href="dashboard.php?page=customers">Customers</a>
<a href="dashboard.php?page=products">Products</a>
<a href="dashboard.php?page=orders">Orders</a>

<a href="logout.php">Logout</a>
</div>

<div class="content">

<?php if($page=="dashboard"){ ?>
<h2>Total Products : <?php echo $total; ?></h2>
<h4>Total Customers : <?php echo $totalCustomers; ?></h4>
<?php } ?>

<?php if($page=="products"){ ?>

<div class="card p-3 mb-4 shadow">
<form method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $edit['product_id'] ?? 0; ?>">
<input type="hidden" name="old_image" value="<?php echo $edit['image'] ?? ''; ?>">

<input class="form-control mb-2" name="name" placeholder="Product Name" required value="<?php echo $edit['product_name'] ?? ''; ?>">

<select class="form-control mb-2" name="category">
<option>Stabilizer</option>
<option>Raw Material</option>
</select>

<input class="form-control mb-2" type="number" name="price" placeholder="Price" required value="<?php echo $edit['price'] ?? ''; ?>">
<input class="form-control mb-2" type="number" name="quantity" placeholder="Quantity" required value="<?php echo $edit['quantity'] ?? ''; ?>">

<textarea class="form-control mb-2" name="desc" placeholder="Description"><?php echo $edit['description'] ?? ''; ?></textarea>

<input class="form-control mb-2" type="file" name="image">

<button class="btn btn-primary" name="save">Save Product</button>
</form>
</div>

<table class="table table-bordered bg-white shadow">
<tr class="table-dark">
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Qty</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$r=$conn->query("SELECT * FROM products ORDER BY product_id DESC");
while($p=$r->fetch_assoc()){
echo "<tr>
<td>{$p['product_id']}</td>
<td>".(!empty($p['image'])?"<img src='uploads/{$p['image']}' class='product-img'>":"-")."</td>
<td>{$p['product_name']}</td>
<td>{$p['category']}</td>
<td>₹{$p['price']}</td>
<td>{$p['quantity']}</td>
<td>{$p['status']}</td>
<td>
<a href='?page=products&edit={$p['product_id']}' class='btn btn-sm btn-warning'>Edit</a>
<a href='?page=products&delete_product={$p['product_id']}' class='btn btn-sm btn-danger'
onclick=\"return confirm('Delete this product?')\">Delete</a>
</td>
</tr>";
}
?>
</table>

<?php } ?>

<?php if($page=="customers"){ ?>

<h3 class="mb-3">Customers List</h3>

<table class="table table-bordered bg-white shadow">
<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Contact</th>
<th>City</th>
<th>Registered Date</th>
<th>Action</th>
</tr>

<?php
$r=$conn->query("SELECT * FROM customers ORDER BY id DESC");
while($c=$r->fetch_assoc()){
echo "<tr>
<td>{$c['id']}</td>
<td>{$c['username']}</td>
<td>{$c['email']}</td>
<td>{$c['contact_no']}</td>
<td>{$c['city']}</td>
<td>{$c['created_at']}</td>
<td>
<a href='?page=customers&delete_customer={$c['id']}' class='btn btn-sm btn-danger'
onclick=\"return confirm('Delete this customer?')\">Delete</a>
</td>
</tr>";
}
?>

</table>

<?php } ?>
<?php if($page=="orders"){ ?>

<h3>Orders</h3>

<?php if(!empty($orderMessage)){ ?>
<div class="alert alert-info"><?php echo $orderMessage; ?></div>
<?php } ?>

<table class="table table-bordered bg-white">
<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$r=$conn->query("SELECT * FROM orders ORDER BY order_id DESC");
while($o=$r->fetch_assoc()){
?>

<tr>
<td><?php echo $o['order_id']; ?></td>
<td><?php echo $o['customer_name']; ?></td>
<td>₹<?php echo $o['total_amount']; ?></td>

<td>
<?php if($o['payment_status']=="Completed"){ ?>
<span class="badge bg-success">Completed</span>
<?php } else { ?>
<span class="badge bg-warning">Pending</span>
<?php } ?>
</td>

<td>

<?php if($o['payment_status']=="Pending"){ ?>

<form method="post" class="d-flex gap-2">
<input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">

<select name="action" class="form-select form-select-sm">
<option value="Complete">Complete</option>
<option value="Failed">Failed</option>
</select>

<button name="update_order" class="btn btn-primary btn-sm">Update</button>
</form>

<?php } elseif($o['payment_status']=="Completed"){ ?>

<a href="print_bill.php?id=<?php echo $o['order_id']; ?>" 
class="btn btn-success btn-sm">
Print Bill
</a>

<?php } else { ?>

<span class="text-danger">Failed</span>

<?php } ?>

</td>
</tr>

<?php } ?>
</table>

<?php } ?>


<?php if($page=="bills"){ ?>

<h3>Payments / Bills</h3>

<table class="table table-bordered bg-white">
<tr class="table-dark">
<th>ID</th>
<th>Order</th>
<th>Name</th>
<th>Amount</th>
<th>Method</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php
$r=$conn->query("SELECT * FROM payments ORDER BY payment_id DESC");

while($b=$r->fetch_assoc()){
?>

<tr>
<td><?php echo $b['payment_id']; ?></td>
<td>#<?php echo $b['order_id']; ?></td>
<td><?php echo $b['customer_name']; ?></td>
<td>₹<?php echo $b['amount']; ?></td>
<td><?php echo $b['payment_method']; ?></td>
<td>
<span class="badge bg-success"><?php echo $b['status']; ?></span>
</td>
<td><?php echo $b['payment_date']; ?></td>

<td>
<a href="print_bill.php?id=<?php echo $b['order_id']; ?>" 
class="btn btn-success btn-sm">
Print Bill
</a>
</td>
</tr>

<?php } ?>
</table>

<?php } ?>