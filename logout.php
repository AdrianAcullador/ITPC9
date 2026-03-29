<?php
session_start();
session_destroy();
// Redirect back to the landing page (index.php) after logout
header("Location: index.php"); 
exit;
?>