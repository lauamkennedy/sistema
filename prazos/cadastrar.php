<?php
require "../config/auth.php";
require "../config/conexao.php";

$processos = $conn->query("SELECT * FROM processos")->fetchAll();

if($_POST){
    $stmt = $conn->prepare(
        "INSERT INTO prazos (processo_id, data_prazo, descricao)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST['processo'],
        $_POST['data'],
        $_POST['descricao']
    ]);
    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Novo Prazo</title>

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
    max-width:480px;
    background:rgba(15,30,40,.95);
    padding:38px;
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
    padding:14px;
    margin-bottom:18px;
    font-size:15px;
    color:#fff;
    transition:.3s;
}

select option{
    background:#0d1b22;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:#4fc3f7;
    background:#102833;
    box-shadow:0 0 0 3px rgba(79,195,247,.25);
}

textarea{
    min-height:90px;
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
@media(max-width:500px){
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
    <h2>Novo Prazo</h2>

    <form method="post">
        <select name="processo" required>
            <option value="">Selecione o processo</option>
            <?php foreach($processos as $p): ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['numero']) ?>
                </option>
            <?php endforeach ?>
        </select>

        <input type="date" name="data" required>

        <textarea name="descricao" placeholder="Descrição do prazo"></textarea>

        <button>Salvar</button>
    </form>
</div>

</body>
</html>
