<?php
    // Admin gate - include at the top of every admin page.
    // Checks that the user is logged in AND has role = 'admin'.

    session_start();

    if(!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
        // not logged in as admin -> send to Task 1 login page
        header('location: ../view/login.php');
        exit;
    }

    // helper to escape output (prevents XSS)
    function e($str){
        return htmlspecialchars($str);
    }
?>
