<?php
require "../config/auth.php";
require "../config/conexao.php";

$id = $_GET['id'];
$c  = $conn->query("SELECT * FROM clientes WHERE id=$id")->fetch();

if($_POST){
    $stmt = $conn->prepare(
        "UPDATE clientes 
         SET nome=?, cpf=?, telefone=?, email=?, endereco=? 
         WHERE id=?"
    );
    $stmt->execute([
        $_POST['nome'],
        $_POST['cpf'],
        $_POST['telefone'],
        $_POST['email'],
        $_POST['endereco'],
        $id
    ]);
    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Cliente</title>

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

/* CONTAINER */
.form-box{
    width:100%;
    max-width:520px;
    background:rgba(15,30,40,0.95);
    padding:40px;
    border-radius:18px;
    box-shadow:
        0 25px 45px rgba(0,0,0,0.6),
        inset 0 1px 0 rgba(255,255,255,0.05);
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
input, textarea{
    width:100%;
    background:#0d1b22;
    border:1px solid #1f3b4d;
    border-radius:12px;
    padding:14px 16px;
    margin-bottom:18px;
    font-size:15px;
    color:#fff;
    transition:.3s;
}

input::placeholder,
textarea::placeholder{
    color:#8aa1b1;
}

input:focus,
textarea:focus{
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
    border-radius:14px;
    padding:15px;
    font-size:16px;
    font-weight:600;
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
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* RESPONSIVO */
@media(max-width:600px){
    .form-box{
        padding:25px;
    }
    h2{
        font-size:22px;
    }
}
</style>
</head>

<body>

<div class="form-box">
    <h2>Editar Cliente</h2>

    <form method="post">
        <input name="nome" value="<?= htmlspecialchars($c['nome']) ?>" required>
        <input name="cpf" value="<?= htmlspecialchars($c['cpf']) ?>" required>
        <input name="telefone" value="<?= htmlspecialchars($c['telefone']) ?>">
        <input name="email" value="<?= htmlspecialchars($c['email']) ?>">
        <textarea name="endereco"><?= htmlspecialchars($c['endereco']) ?></textarea>
        <button>Salvar</button>
    </form>
</div>

</body>
</html>
