<?php
session_start();

$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error){ die("Connection Failed"); }

$message="";

if(isset($_POST['login'])){

    $username_email = trim($_POST['username_email']);
    $password = trim($_POST['password']);

    $stmt=$conn->prepare("SELECT * FROM customers WHERE username=? OR email=?");
    $stmt->bind_param("ss",$username_email,$username_email);
    $stmt->execute();
    $res=$stmt->get_result();

    if($res->num_rows>0){
        $user=$res->fetch_assoc();

        if(password_verify($password,$user['password'])){

            /* ✅ SESSION */
            $_SESSION['customer_id']=$user['id'];
            $_SESSION['customer_name']=$user['username'];

            /* ⭐ YOUR LINES ADDED */
            $_SESSION['user_id'] = $user['user_id'] ?? $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: shop.php");
            exit;

        }else $message="Wrong password!";
    }else $message="User not found!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Login - Advance Power Corporation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{--blue:#0d6efd;}

body{
    background: linear-gradient(135deg,#dbeafe,#f8fbff,#eef4ff);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Segoe UI',sans-serif;
    padding:20px;
    position:relative;
}

/* glass overlay */
body::before{
    content:'';
    position:absolute;
    width:100%;
    height:100%;
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(6px);
    top:0;
    left:0;
}

.login-box{
    width:480px;
    max-width:95%;
    background: rgba(255,255,255,0.92);
    padding:40px 35px;
    border-radius:20px;
    box-shadow:0 25px 60px rgba(0,0,0,0.25);
    position:relative;
    text-align:center;
    overflow:hidden;
    z-index:1;
}

.login-box::before{
    content:'';
    position:absolute;
    width:120%;
    height:120%;
    background:var(--blue);
    top:-50%;
    left:-50%;
    transform:rotate(25deg);
    opacity:0.05;
}

h3{
    color:var(--blue);
    font-weight:700;
    margin-bottom:25px;
}

input{
    border-radius:12px;
    border:1px solid #ccc;
    padding:12px 15px;
    font-size:16px;
    margin-bottom:20px;
    width:100%;
    transition:0.3s;
}

input:focus{
    outline:none;
    border-color: var(--blue);
    box-shadow:0 0 12px rgba(13,110,253,0.2);
}

.btn-login{
    background: var(--blue);
    color:white;
    font-weight:600;
    border-radius:30px;
    padding:14px;
    width:100%;
    font-size:18px;
    transition:0.3s;
}

.btn-login:hover{
    background:#0956c0;
}

.alert{
    border-radius:15px;
    font-size:14px;
    padding:10px;
}

.text-center a{
    text-decoration:none;
    color:var(--blue);
    font-weight:600;
}

.text-center a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="login-box">
<h3>Customer Login</h3>

<?php if($message): ?>
<div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST">
<input type="text" name="username_email" placeholder="Username or Email" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login" class="btn-login">Login</button>
</form>

<div class="text-center mt-3">
<a href="register.php">Don't have an account? Register</a>
</div>

</div>

</body>
</html>