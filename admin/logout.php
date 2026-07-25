<?php
        session_start();
        require_once("../connected.php");
        // Clear the session variables
        session_unset();
        session_destroy();
        header("location: login.php");
?>