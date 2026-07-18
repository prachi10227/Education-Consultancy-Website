<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];

mysqli_query($conn,"DELETE FROM students WHERE id=$id");

header("Location: students.php");

exit();
?>