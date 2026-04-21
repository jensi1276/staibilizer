<?php
$showForm = false;
$success = "";
$error = "";
$giftCode = "";

// Step 1: Check purchase amount first
if(isset($_POST['checkPurchase'])) {
    $purchaseAmount = floatval($_POST['purchaseAmount']);

    if($purchaseAmount >= 50000) {
        $showForm = true; // Show gift card form
        $clientName = htmlspecialchars(trim($_POST['sender']));
        $giftAmount = 200; // Fixed gift card
    } else {
        $error = "Your purchase of ₹$purchaseAmount does not qualify for a gift card. Minimum ₹50,000 required.";
    }
}

// Step 2: Submit gift card form
if(isset($_POST['submitGift'])) {
    $receiver = htmlspecialchars(trim($_POST['receiver']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));
    $giftAmount = 200; // fixed
    $clientName = htmlspecialchars(trim($_POST['sender']));

    if(empty($receiver) || empty($email)) {
        $error = "Please fill all required fields!";
        $showForm = true;
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address!";
        $showForm = true;
    } else {
        $giftCode = "ELEC" . $giftAmount . strtoupper(substr(md5(uniqid()),0,4));
        $success = "🎉 Congratulations $receiver! You have received a ₹$giftAmount Electronics Shop Gift Card.<br>Gift Code: <strong>$giftCode</strong>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Conditional Electronics Shop Gift Card</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background: linear-gradient(135deg,#ff6a00,#ee0979); min-height:100vh; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4 bg-white">

                <h3 class="text-center mb-4 text-danger">
                    <i class="fas fa-gift"></i> Electronics Shop Gift Card
                </h3>

                <?php if($error!=""){ ?>
                    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                <?php } ?>
                <?php if($success!=""){ ?>
                    <div class="alert alert-success text-center"><?php echo $success; ?></div>
                <?php } ?>

                <?php if(!$showForm){ ?>
                    <!-- Step 1: Check Purchase Amount -->
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="sender" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Purchase Amount (₹) *</label>
                            <input type="number" name="purchaseAmount" class="form-control" required>
                            <small class="text-muted">Minimum ₹50,000 required for gift card</small>
                        </div>
                        <button type="submit" name="checkPurchase" class="btn btn-danger w-100">
                            Check Eligibility
                        </button>
                    </form>
                <?php } else { ?>
                    <!-- Step 2: Gift Card Form -->
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="sender" class="form-control" value="<?php echo $clientName;?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gift Card Amount (₹)</label>
                            <input type="text" name="giftAmount" class="form-control" value="200" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Receiver Name *</label>
                            <input type="text" name="receiver" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Receiver Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Personal Message</label>
                            <textarea name="message" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" name="submitGift" class="btn btn-danger w-100">
                            <i class="fas fa-gift"></i> Send Gift Card
                        </button>
                    </form>
                <?php } ?>

                <p class="text-center text-muted small mt-3">
                    🎁 Receive Electronics Shop Gift Card only on big purchases!
                </p>

            </div>
        </div>
    </div>
</div>
</body>
</html>
