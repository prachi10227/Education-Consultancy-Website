<?php
session_start();
include("../includes/db.php");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM colleges WHERE id=$id");

header("Location: colleges.php");
?>