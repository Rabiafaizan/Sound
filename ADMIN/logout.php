
<?php
session_start();
session_unset(); 
session_destroy(); 
header('Location: ../Sound-project/login.php');  
exit();
?>