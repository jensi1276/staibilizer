<?php
session_start();

$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error){ die("Connection Failed"); }

$message = "";

if(isset($_POST['register'])){

    $registration_id = trim($_POST['registration_id']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $gender = trim($_POST['gender']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $contact_no = trim($_POST['contact_no']);
    $email = trim($_POST['email']);
    $user_id = trim($_POST['user_id']);

    /* VALIDATION */
    if(empty($registration_id) || empty($username) || empty($password) || empty($contact_no) || empty($email)){
        $message = "Please fill all required fields!";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Invalid Email!";
    }elseif(!preg_match("/^[0-9]{10}$/",$contact_no)){
        $message = "Enter valid 10-digit Contact Number!";
    }else{
        $check = $conn->prepare("SELECT id FROM customers WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $message = "Email already exists!";
        }else{
            $hash = password_hash($password,PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO customers
            (registration_id,username,password,gender,address,city,contact_no,email,user_id)
            VALUES (?,?,?,?,?,?,?,?,?)");

            $stmt->bind_param("sssssssss",
                $registration_id,$username,$hash,$gender,$address,$city,$contact_no,$email,$user_id
            );

            if($stmt->execute()){
                header("Location: login.php");
                exit;
            }else{
                $message="Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Advance Power Corporation - Registration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{--blue:#0d6efd;}

body{
    background: linear-gradient(135deg, #c0d4ff 0%, #f0f8ff 100%);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Segoe UI',sans-serif;
    padding:20px;
}

/* WHITE FORM BOX */
.box{
    width:520px;
    max-width:100%;
    background:#ffffff; /* ✅ white under form */
    border-radius:25px;
    padding:40px 35px;
    box-shadow:0 25px 60px rgba(0,0,0,0.15);
}

.header-logo{
    text-align:center;
    margin-bottom:25px;
}

.header-logo h2{
    color:var(--blue);
    font-weight:800;
}

h3{
    text-align:center;
    color:var(--blue);
    margin-bottom:25px;
    font-weight:700;
}

input, textarea, select{
    border-radius:12px;
    border:1px solid #ddd;
    padding:12px 14px;
    font-size:15px;
    background:#fff; /* ✅ white fields */
}

input:focus, textarea:focus, select:focus{
    outline:none;
    border-color:var(--blue);
    box-shadow:0 0 12px rgba(13,110,253,0.2);
}

.btn-blue{
    background:var(--blue);
    color:white;
    font-weight:600;
    border-radius:30px;
    padding:14px;
    width:100%;
}

.btn-blue:hover{
    background:#0956c0;
}

.alert{
    text-align:center;
    border-radius:10px;
}

.text-center a{
    text-decoration:none;
    color:var(--blue);
    font-weight:600;
}
</style>
</head>

<body>

<div class="box">

<div class="header-logo">
    <h2>Advance Power Corporation</h2>
</div>

<h3>Sign Up</h3>

<?php if($message): ?>
<div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST">

<input class="form-control mb-2" name="registration_id" placeholder="Registration ID" required>
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

<select class="form-control mb-2" name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

<textarea class="form-control mb-2" name="address" placeholder="Address"></textarea>
<input class="form-control mb-2" name="city" placeholder="City">
<input class="form-control mb-2" name="contact_no" placeholder="Contact Number" maxlength="10" pattern="[0-9]{10}" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-3" name="user_id" placeholder="User ID">

<button class="btn btn-blue" name="register">Register</button>

</form>

<div class="text-center mt-3">
<a href="login.php">Already have an account? Login</a>
</div>

</div>

</body>
</html>