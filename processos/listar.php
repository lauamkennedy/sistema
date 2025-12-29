<?php
require "../config/auth.php";
require "../config/conexao.php";

$lista = $conn->query("
    SELECT p.*, c.nome AS cliente 
    FROM processos p 
    JOIN clientes c ON c.id = p.cliente_id
    ORDER BY p.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Processos</title>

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
    margin-bottom:25px;
}

h2{
    font-size:28px;
}

/* BOTÕES */
.btn{
    background:linear-gradient(135deg,#4fc3f7,#0288d1);
    color:#0b1c24;
    text-decoration:none;
    padding:12px 18px;
    border-radius:12px;
    font-weight:700;
    transition:.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(79,195,247,.45);
}

/* BUSCA */
.search-box{
    position:relative;
    max-width:320px;
    margin-bottom:20px;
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
}

th{
    background:#102833;
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#8ecae6;
}

tr{
    border-bottom:1px solid rgba(255,255,255,.05);
}

tr:hover{
    background:rgba(79,195,247,.08);
}

/* STATUS */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:700;
}

.Ativo{
    background:#4caf50;
    color:#0b1c24;
}

.Suspenso{
    background:#ffb300;
    color:#0b1c24;
}

.Finalizado{
    background:#e53935;
    color:#fff;
}

/* AÇÃO */
.excluir{
    background:#e53935;
    color:#fff;
    padding:7px 12px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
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
    <h2>Processos</h2>
    <div>
        <a href="../dashboard/index.php" class="btn" style="margin-right:10px;">
            ⬅ Dashboard
        </a>
        <a href="cadastrar.php" class="btn">
            + Novo Processo
        </a>
    </div>
</div>

<!-- LUPA DE PESQUISA -->
<div class="search-box">
    <input type="text" id="busca" placeholder="Buscar processo, cliente ou status...">
    <span>🔍</span>
</div>

<div class="table-box">
<table>
    <thead>
        <tr>
            <th>Número</th>
            <th>Cliente</th>
            <th>Status</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($lista as $p): ?>
        <tr>
            <td data-label="Número"><?= htmlspecialchars($p['numero']) ?></td>
            <td data-label="Cliente"><?= htmlspecialchars($p['cliente']) ?></td>
            <td data-label="Status">
                <span class="status <?= $p['status'] ?>">
                    <?= $p['status'] ?>
                </span>
            </td>
            <td data-label="Ação">
                <a class="excluir"
                   href="excluir.php?id=<?= $p['id'] ?>"
                   onclick="return confirm('Deseja excluir este processo?')">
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
