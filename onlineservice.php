<?php
$success = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $service = htmlspecialchars(trim($_POST['service']));
    $message = htmlspecialchars(trim($_POST['message']));

    if(empty($name) || empty($email) || empty($service)) {
        $error = "Please fill all required fields!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address!";
    } else {
        $success = "✅ Thank you $name! Your request for '$service' has been submitted successfully.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Service</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow p-4 bg-white">

                <h3 class="text-center mb-4 text-primary">
                    <i class="fas fa-blog"></i> Online Service Request
                </h3>

                <?php if($error != "") { ?>
                    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                <?php } ?>

                <?php if($success != "") { ?>
                    <div class="alert alert-success text-center"><?php echo $success; ?></div>
                <?php } ?>

                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo isset($name)?$name:''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?php echo isset($email)?$email:''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Service Type *</label>
                        <select name="service" class="form-select" required>
                            <option value="">-- Select Service --</option>
                            <option value="Repair">Repair</option>
                            <option value="Installation">Installation</option>
                            <option value="Consultation">Consultation</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="3"><?php echo isset($message)?$message:''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane"></i> Submit Request
                    </button>

                </form>

                <p class="text-center text-muted small mt-3">
                    🛠️ We will contact you shortly for your online service.
                </p>

            </div>

        </div>
    </div>
</div>
</body>
</html>
