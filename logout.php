<?php
session_start();
session_unset(); // Ondoa data zote za session
session_destroy(); // Haribu session
header("Location: signin.php"); // Mtumiaji aelekezwe kwenye login page
exit();
?>
