
<?php
require "../config/auth.php";
require "../config/conexao.php";
$conn->query("DELETE FROM clientes WHERE id=".$_GET['id']);
header("Location: listar.php");
