<?php

session_start();

// if (!isset($_SESSION["userID"])) {

//     header("location: LoginPage.php");
//     exit();
// }


if (!(isset($_SESSION['userID']) and isset($_SESSION['user_name']))) {

    header("location:LoginPage.php");
    exit();
}
