<?php
session_start();
require "../config/conexao.php";

$msg = "";
if($_POST){
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $u = $stmt->fetch();

    if($u && password_verify($_POST['senha'], $u['senha'])){
        $_SESSION['usuario'] = $u;
        header("Location: ../dashboard/index.php");
        exit;
    } else {
        $msg = "Login inválido";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>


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
.login-box{
    width:100%;
    max-width:420px;
    background:rgba(15,30,40,.95);
    padding:40px;
    border-radius:20px;
    box-shadow:0 25px 45px rgba(0,0,0,.6);
    animation:fade .6s ease;
}

/* TÍTULO */
h2{
    text-align:center;
    margin-bottom:25px;
    font-size:28px;
    letter-spacing:1px;
}

/* INPUTS */
input{
    width:100%;
    background:#0d1b22;
    border:1px solid #1f3b4d;
    border-radius:14px;
    padding:15px;
    margin-bottom:18px;
    font-size:15px;
    color:#fff;
    transition:.3s;
}

input::placeholder{
    color:#8aa1b1;
}

input:focus{
    outline:none;
    border-color:#4fc3f7;
    background:#102833;
    box-shadow:0 0 0 3px rgba(79,195,247,.25);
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

/* MENSAGEM */
.msg{
    margin-top:18px;
    text-align:center;
    font-weight:600;
    color:#ff5252;
}

/* ANIMAÇÃO */
@keyframes fade{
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
    .login-box{
        padding:28px;
    }
    h2{
        font-size:24px;
    }
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Login</h2>

    <form method="post">
        <input name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button>Entrar</button>
    </form>

    <?php if($msg): ?>
        <p class="msg"><?= $msg ?></p>
    <?php endif; ?>
</div>

</body>
</html>
