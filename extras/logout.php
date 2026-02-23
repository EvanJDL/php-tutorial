<?php
    session_start();
    // completely delete user's identity data
    session_destroy();
    header('Location: /sessions.php');
?>