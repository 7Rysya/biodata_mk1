<?php
session_start(); //start session

if (isset($_POST['hantar'])) {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['matricId'] = $_POST['matricId'];
    $_SESSION['class'] = $_POST['class'];
    $_SESSION['course'] = $_POST['course'];

    header("Location: papar.php");
    exit();
}
?>