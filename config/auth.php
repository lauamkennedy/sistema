
<?php
session_start();
if(!isset($_SESSION['usuario'])){
 header("Location: /sistema-juridico-v2/login/login.php");
 exit;
}
