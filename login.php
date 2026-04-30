<?php
session_start();
$conn = new mysqli("localhost", "root", "", "verel_finance");

$erro = "";
$sucesso = "";

// LÓGICA DE CADASTRO
if (isset($_POST['registrar'])) {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Criptografia forte

    $check = $conn->query("SELECT id FROM usuarios WHERE email='$email'");
    if ($check->num_rows > 0) {
        $erro = "Este e-mail já está cadastrado!";
    } else {
        $conn->query("INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')");
        $sucesso = "Conta criada com sucesso! Faça o login.";
    }
}

// LÓGICA DE LOGIN
if (isset($_POST['entrar'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $res = $conn->query("SELECT * FROM usuarios WHERE email='$email'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        header("Location: index.php");
        exit();
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Entrar | Financier Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #0b0f1a; --card: #161c2d; --accent: #4f46e5; --text: #fff; --border: #2d3748; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: var(--card); padding: 40px; border-radius: 24px; border: 1px solid var(--border); width: 100%; max-width: 400px; }
        h2 { margin-bottom: 20px; text-align: center; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; background: #0b0f1a; border: 1px solid var(--border); color: white; border-radius: 10px; }
        .btn { width: 100%; padding: 12px; background: var(--accent); border: none; color: white; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .msg { font-size: 14px; text-align: center; margin-bottom: 15px; }
        .toggle { text-align: center; margin-top: 20px; font-size: 14px; color: #94a3b8; cursor: pointer; }
    </style>
</head>
<body>

<div class="login-card">
    <h2 id="titulo">Financier Pro</h2>
    
    <?php if($erro) echo "<div class='msg' style='color:#ef4444'>$erro</div>"; ?>
    <?php if($sucesso) echo "<div class='msg' style='color:#10b981'>$sucesso</div>"; ?>

    <form method="POST" id="formLogin">
        <div id="campoNome" style="display:none;">
            <input type="text" name="nome" placeholder="Seu Nome Completo">
        </div>
        <input type="email" name="email" placeholder="Seu E-mail" required>
        <input type="password" name="senha" placeholder="Sua Senha" required>
        
        <button type="submit" name="entrar" id="btnAcao" class="btn">Acessar Painel</button>
    </form>

    <div class="toggle" onclick="alternar()">Ainda não tem conta? Cadastre-se</div>
</div>

<script>
    function alternar() {
        const campoNome = document.getElementById('campoNome');
        const btn = document.getElementById('btnAcao');
        const titulo = document.getElementById('titulo');
        const toggle = document.querySelector('.toggle');

        if (campoNome.style.display === 'none') {
            campoNome.style.display = 'block';
            btn.name = 'registrar';
            btn.innerText = 'Criar Minha Conta';
            titulo.innerText = 'Nova Conta';
            toggle.innerText = 'Já tem conta? Entre aqui';
        } else {
            campoNome.style.display = 'none';
            btn.name = 'entrar';
            btn.innerText = 'Acessar Painel';
            titulo.innerText = 'Financier Pro';
            toggle.innerText = 'Ainda não tem conta? Cadastre-se';
        }
    }
</script>

</body>
</html>