
<?php
session_start();

if( !isset($_SESSION["userId"])){     //check login
    header("Location: ../index.php");
    exit;
}

