<?php
session_start();

/* SESSION DESTROY */
$_SESSION = [];
session_destroy();

/* REDIRECT */
header("Location: index.php");
exit;
?>