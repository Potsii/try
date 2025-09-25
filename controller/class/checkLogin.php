<?php 
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if(isset($_SESSION["role"]) && $_SESSION["role"] == "customer") {
        echo "loggedIn";
    } else {
        echo "notloggedIn";
    }