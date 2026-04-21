<?php
session_start();
$conn = new mysqli("localhost","root","","electro");

$product_id = $_GET['product_id'];

if(isset($_POST['submit'])){
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO feedback(product_id,rating,comment) VALUES(?,?,?)");
    $stmt->bind_param("iis",$product_id,$rating,$comment);
    $stmt->execute();

    echo "<script>alert('Feedback Submitted');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.star-rating{direction:rtl;display:inline-flex;font-size:30px;}
.star-rating input{display:none;}
.star-rating label{color:gray;cursor:pointer;}
.star-rating input:checked ~ label{color:gold;}
</style>
</head>

<body>
<div class="container py-5">
<h2>⭐ Give Rating</h2>

<form method="POST">

<div class="star-rating">
<input type="radio" name="rating" value="5" id="5"><label for="5">★</label>
<input type="radio" name="rating" value="4" id="4"><label for="4">★</label>
<input type="radio" name="rating" value="3" id="3"><label for="3">★</label>
<input type="radio" name="rating" value="2" id="2"><label for="2">★</label>
<input type="radio" name="rating" value="1" id="1"><label for="1">★</label>
</div>

<textarea name="comment" class="form-control mt-3" placeholder="Write review"></textarea>

<button class="btn btn-primary mt-3" name="submit">Submit</button>

</form>
</div>
</body>
</html>

