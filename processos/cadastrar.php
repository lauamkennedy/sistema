<?php
require "../config/auth.php";
require "../config/conexao.php";

$clientes = $conn->query("SELECT * FROM clientes")->fetchAll();

if($_POST){
    $stmt = $conn->prepare(
        "INSERT INTO processos (numero, cliente_id, descricao, status)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['numero'],
        $_POST['cliente'],
        $_POST['descricao'],
        $_POST['status']
    ]);
    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Novo Processo</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
}

/* CARD */
.form-box{
    width:100%;
    max-width:520px;
    background:rgba(15,30,40,.95);
    padding:40px;
    border-radius:20px;
    box-shadow:0 25px 45px rgba(0,0,0,.6);
    animation:fadeIn .6s ease;
}

/* TÍTULO */
h2{
    text-align:center;
    margin-bottom:25px;
    font-size:26px;
    letter-spacing:1px;
}

/* INPUTS */
input, select, textarea{
    width:100%;
    background:#0d1b22;
    border:1px solid #1f3b4d;
    border-radius:14px;
    padding:14px 16px;
    margin-bottom:18px;
    font-size:15px;
    color:#fff;
    transition:.3s;
}

select option{
    background:#0d1b22;
}

input::placeholder{
    color:#8aa1b1;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:#4fc3f7;
    background:#102833;
    box-shadow:0 0 0 3px rgba(79,195,247,.25);
}

textarea{
    min-height:100px;
    resize:vertical;
}

/* BOTÃO */
button{
    width:100%;
    background:linear-gradient(135deg,#4fc3f7,#0288d1);
    border:none;
    border-radius:16px;
    padding:15px;
    font-size:16px;
    font-weight:700;
    color:#0b1c24;
    cursor:pointer;
    transition:.35s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 30px rgba(79,195,247,.45);
}

button:active{
    transform:scale(.97);
}

/* ANIMAÇÃO */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* RESPONSIVO */
@media(max-width:550px){
    .form-box{
        padding:26px;
    }
    h2{
        font-size:22px;
    }
}
</style>
</head>

<body>

<div class="form-box">
    <h2>Novo Processo</h2>

    <form method="post">
        <input name="numero" placeholder="Número do processo" required>

        <select name="cliente" required>
            <option value="">Selecione o cliente</option>
            <?php foreach($clientes as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['nome']) ?>
                </option>
            <?php endforeach ?>
        </select>

        <textarea name="descricao" placeholder="Descrição do processo"></textarea>

        <select name="status" required>
            <option value="Ativo">Ativo</option>
            <option value="Suspenso">Suspenso</option>
            <option value="Finalizado">Finalizado</option>
        </select>

        <button>Salvar</button>
    </form>
</div>

</body>
</html>
