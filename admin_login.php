<?php
session_start();
$conn = new mysqli("localhost","root","","stabilizer_shop");

if(isset($_SESSION['admin'])){
header("Location: dashboard.php");
exit;
}

$error="";

if(isset($_POST['login'])){
$u=$_POST['username'];
$p=$_POST['password'];

$r=$conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");
if($r->num_rows>0){
$_SESSION['admin']=$u;
header("Location: dashboard.php");
exit;
}else{
$error="Invalid Login";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#0d6efd,#5aa9ff)}
</style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
<div class="card p-4 shadow" style="width:350px">
<h4 class="text-center">Admin Login</h4>

<?php if($error!=""){echo "<div class='alert alert-danger'>$error</div>";} ?>

<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username">
<input class="form-control mb-2" name="password" type="password" placeholder="Password">
<button class="btn btn-primary w-100" name="login">Login</button>
</form>
</div>
</body>
</html>