<?php
session_start();
if(!isset($_SESSION['ses_username']) AND !isset($_COOKIE['coo_username'])){
    header("location:http://localhost/db_dealer_nim/uasmuharir/login.php");
}
?>