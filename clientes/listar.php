<?php
require "../config/auth.php";
require "../config/conexao.php";
$lista = $conn->query("SELECT * FROM clientes")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Clientes</title>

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

/* CABEÇALHO */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

h2{
    font-size:28px;
}

/* BOTÕES */
.btn-novo{
    background:linear-gradient(135deg,#4fc3f7,#0288d1);
    color:#0b1c24;
    text-decoration:none;
    padding:12px 18px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.btn-dashboard{
    background:rgba(255,255,255,.12);
    color:#fff;
    text-decoration:none;
    padding:12px 18px;
    border-radius:12px;
    font-weight:600;
    margin-right:12px;
    transition:.3s;
}

.btn-dashboard:hover{
    background:rgba(255,255,255,.2);
    transform:translateY(-2px);
}

.btn-novo:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(79,195,247,.4);
}

/* BUSCA */
.search-box{
    position:relative;
    margin-bottom:20px;
    max-width:320px;
}

.search-box input{
    width:100%;
    padding:12px 40px 12px 16px;
    border-radius:14px;
    border:none;
    outline:none;
    background:rgba(255,255,255,.12);
    color:#fff;
    font-size:15px;
}

.search-box input::placeholder{
    color:#cfd8dc;
}

.search-box span{
    position:absolute;
    right:14px;
    top:50%;
    transform:translateY(-50%);
    font-size:18px;
    color:#8ecae6;
}

/* TABELA */
.table-box{
    background:rgba(15,30,40,.95);
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 25px 45px rgba(0,0,0,.6);
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:16px;
    text-align:left;
}

th{
    background:#102833;
    text-transform:uppercase;
    font-size:13px;
    letter-spacing:1px;
    color:#8ecae6;
}

tr{
    border-bottom:1px solid rgba(255,255,255,.05);
}

tr:hover{
    background:rgba(79,195,247,.08);
}

/* AÇÕES */
.acoes a{
    text-decoration:none;
    padding:7px 12px;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
    margin-right:6px;
    transition:.3s;
}

.editar{
    background:#4caf50;
    color:#0b1c24;
}

.editar:hover{
    box-shadow:0 8px 20px rgba(76,175,80,.4);
}

.excluir{
    background:#e53935;
    color:#fff;
}

.excluir:hover{
    box-shadow:0 8px 20px rgba(229,57,53,.4);
}

/* RESPONSIVO */
@media(max-width:700px){
    body{
        padding:20px;
    }
    table,thead,tbody,th,td,tr{
        display:block;
    }
    th{
        display:none;
    }
    td{
        padding:12px;
        border-bottom:1px solid rgba(255,255,255,.08);
    }
    td::before{
        content:attr(data-label);
        display:block;
        font-size:12px;
        color:#8ecae6;
        margin-bottom:4px;
        text-transform:uppercase;
    }
}
</style>
</head>

<body>

<div class="header">
    <h2>Clientes</h2>
    <div>
        <a href="../dashboard/index.php" class="btn-dashboard">⬅ Dashboard</a>
        <a href="cadastrar.php" class="btn-novo">+ Novo Cliente</a>
    </div>
</div>

<!-- LUPA DE PESQUISA -->
<div class="search-box">
    <input type="text" id="busca" placeholder="Buscar cliente por nome ou CPF...">
    <span>🔍</span>
</div>

<div class="table-box">
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($lista as $c): ?>
        <tr>
            <td data-label="Nome"><?= htmlspecialchars($c['nome']) ?></td>
            <td data-label="CPF"><?= htmlspecialchars($c['cpf']) ?></td>
            <td data-label="Ações" class="acoes">
                <a class="editar" href="editar.php?id=<?= $c['id'] ?>">Editar</a>
                <a class="excluir" href="excluir.php?id=<?= $c['id'] ?>"
                   onclick="return confirm('Deseja realmente excluir este cliente?')">
                   Excluir
                </a>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>

<script>
document.getElementById('busca').addEventListener('keyup', function(){
    let termo = this.value.toLowerCase();
    let linhas = document.querySelectorAll('tbody tr');

    linhas.forEach(function(linha){
        let texto = linha.innerText.toLowerCase();
        linha.style.display = texto.includes(termo) ? '' : 'none';
    });
});
</script>

</body>
</html>
