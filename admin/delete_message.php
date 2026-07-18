<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];

mysqli_query($conn,"DELETE FROM contact WHERE id=$id");

header("Location: messages.php");
exit();
?>