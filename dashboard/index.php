<?php
require "../config/auth.php";
require "../config/conexao.php";

$clientes  = $conn->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$processos = $conn->query("SELECT COUNT(*) FROM processos")->fetchColumn();
$prazos    = $conn->query("
    SELECT COUNT(*) 
    FROM prazos 
    WHERE data_prazo <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,Verdana,sans-serif;
}

/* FUNDO */
body{
    min-height:100vh;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    padding:40px;
    color:#fff;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}

.header h1{
    font-size:32px;
}

/* MENU */
.menu a{
    text-decoration:none;
    color:#8ecae6;
    font-weight:600;
    margin-left:18px;
    transition:.3s;
}

.menu a:hover{
    color:#4fc3f7;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
    margin-bottom:40px;
}

.card{
    background:rgba(15,30,40,.95);
    border-radius:20px;
    padding:28px;
    box-shadow:0 25px 45px rgba(0,0,0,.6);
    position:relative;
    overflow:hidden;
}

.card::after{
    content:'';
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:4px;
    background:linear-gradient(135deg,#4fc3f7,#0288d1);
}

.card h3{
    font-size:15px;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#8ecae6;
    margin-bottom:12px;
}

.card span{
    font-size:38px;
    font-weight:700;
}

/* ALERTA */
.alerta{
    background:linear-gradient(135deg,#ff5252,#c62828);
}

.alerta::after{
    background:#ff1744;
}

/* LINKS RÁPIDOS */
.links{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.links a{
    background:rgba(15,30,40,.95);
    padding:16px 22px;
    border-radius:14px;
    text-decoration:none;
    color:#fff;
    font-weight:600;
    transition:.3s;
    box-shadow:0 15px 30px rgba(0,0,0,.5);
}

.links a:hover{
    transform:translateY(-3px);
    background:#102833;
}

/* RESPONSIVO */
@media(max-width:600px){
    body{
        padding:25px;
    }
    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }
}
</style>
</head>

<body>

<div class="header">
    <h1>Dashboard</h1>
    <div class="menu">
        <a href="../login/logout.php">Sair</a>
    </div>
</div>

<div class="cards">
    <div class="card">
        <h3>Total de Clientes</h3>
        <span><?= $clientes ?></span>
    </div>

    <div class="card">
        <h3>Total de Processos</h3>
        <span><?= $processos ?></span>
    </div>

    <div class="card alerta">
        <h3>Prazos Próximos</h3>
        <span><?= $prazos ?></span>
    </div>
</div>

<div class="links">
    <a href="../clientes/listar.php">Gerenciar Clientes</a>
    <a href="../processos/listar.php">Gerenciar Processos</a>
    <a href="../prazos/listar.php">Gerenciar Prazos</a>
</div>

</body>
</html>
