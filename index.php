<?php
session_start();

// 1. CONEXÃO (LOCALHOST XAMPP)
$conn = new mysqli("localhost", "root", "");
$conn->query("CREATE DATABASE IF NOT EXISTS verel_finance");
$conn->select_db("verel_finance");

// Tabelas
$conn->query("CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255),
    meta_objetivo DECIMAL(15,2) DEFAULT 1000000.00
)");

$conn->query("CREATE TABLE IF NOT EXISTS transacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    descricao VARCHAR(255),
    tipo ENUM('receita', 'despesa'),
    categoria VARCHAR(100),
    valor DECIMAL(15,2),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 2. LÓGICA DE ACESSO
$erro = "";
if (isset($_POST['registrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')");
}

if (isset($_POST['entrar'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $res = $conn->query("SELECT * FROM usuarios WHERE email='$email'");
    $user = $res->fetch_assoc();
    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
    } else { $erro = "E-mail ou senha incorretos!"; }
}

if (isset($_GET['sair'])) { session_destroy(); header("Location: index.php"); exit(); }

// Se não estiver logado, exibe a Landing Page + Login
if (!isset($_SESSION['usuario_id'])): 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Financier Pro | Alcance seu Primeiro Milhão</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #050505; --card: #0f1117; --accent: #4f46e5; --text: #fff; --border: #1e293b; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); overflow-x: hidden; }
        
        /* Background Glow Effects */
        .glow { position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, rgba(0,0,0,0) 70%); z-index: -1; top: -100px; right: -100px; }

        /* Navigation */
        nav { padding: 30px 10%; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-weight: 800; font-size: 22px; letter-spacing: -1px; }

        /* Hero Section */
        .hero { padding: 100px 10%; text-align: center; }
        .hero h1 { font-size: 72px; font-weight: 800; line-height: 1.1; margin-bottom: 20px; background: linear-gradient(to bottom, #fff, #666); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero p { color: #94a3b8; font-size: 20px; max-width: 600px; margin: 0 auto 40px; }
        
        .btn-main { background: var(--text); color: #000; padding: 18px 35px; border-radius: 50px; font-weight: 700; text-decoration: none; font-size: 18px; transition: 0.3s; display: inline-block; cursor: pointer; border: none; }
        .btn-main:hover { transform: scale(1.05); box-shadow: 0 0 30px rgba(255,255,255,0.2); }

        /* Features Section */
        .features { padding: 100px 10%; display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .f-card { background: var(--card); padding: 40px; border-radius: 24px; border: 1px solid var(--border); transition: 0.3s; }
        .f-card:hover { border-color: var(--accent); }
        .f-card h3 { margin-bottom: 15px; font-size: 22px; }
        .f-card p { color: #64748b; line-height: 1.6; }

        /* Modal Login/Cadastro */
        .auth-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center; backdrop-filter: blur(10px); }
        .auth-card { background: var(--card); padding: 40px; border-radius: 30px; border: 1px solid var(--border); width: 100%; max-width: 400px; position: relative; }
        .auth-card h2 { margin-bottom: 25px; text-align: center; }
        input { width: 100%; padding: 15px; margin-bottom: 15px; background: #000; border: 1px solid var(--border); color: white; border-radius: 12px; }
        .btn-auth { width: 100%; padding: 15px; background: var(--accent); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; }
        .close-modal { position: absolute; top: 20px; right: 20px; color: #64748b; cursor: pointer; font-size: 20px; }
    </style>
</head>
<body>
    <div class="glow"></div>
    
    <nav>
        <div class="logo">Financier Pro.</div>
        <a href="javascript:void(0)" onclick="openAuth()" style="color: #fff; text-decoration: none; font-weight: 600;">Entrar</a>
    </nav>

    <section class="hero">
        <h1>Onde sua jornada <br> rumo ao milhão começa.</h1>
        <p>A ferramenta definitiva para jovens empreendedores que querem gerir múltiplos negócios com precisão absoluta.</p>
        <button class="btn-main" onclick="openAuth()">Começar Agora — É grátis</button>
    </section>

    <section class="features">
        <div class="f-card">
            <h3>Gestão Multi-Negócio</h3>
            <p>Seja Verel ou Linked, categorize seus lucros e entenda qual operação está escalando mais rápido.</p>
        </div>
        <div class="f-card">
            <h3>Visualização de Metas</h3>
            <p>Acompanhe seu progresso real até o primeiro milhão com barras dinâmicas e celebrações automáticas.</p>
        </div>
        <div class="f-card">
            <h3>Dashboard Minimalista</h3>
            <p>Tudo o que você precisa, nada do que não precisa. Dados claros para decisões rápidas e certeiras.</p>
        </div>
    </section>

    <div class="auth-overlay" id="authModal">
        <div class="auth-card">
            <span class="close-modal" onclick="closeAuth()">&times;</span>
            <h2 id="authTitle">Bem-vindo de volta</h2>
            <?php if($erro) echo "<p style='color:red; text-align:center; margin-bottom:10px;'>$erro</p>"; ?>
            <form method="POST">
                <div id="campoNome" style="display:none;"><input type="text" name="nome" placeholder="Seu Nome Completo"></div>
                <input type="email" name="email" placeholder="Seu melhor e-mail" required>
                <input type="password" name="senha" placeholder="Sua senha secreta" required>
                <button type="submit" name="entrar" id="btnAcao" class="btn-auth">Acessar Painel</button>
            </form>
            <p id="toggleText" style="text-align:center; margin-top:20px; color:#64748b; font-size:14px; cursor:pointer;" onclick="switchAuth()">Não tem conta? Criar uma agora</p>
        </div>
    </div>

    <script>
        function openAuth() { document.getElementById('authModal').style.display = 'flex'; }
        function closeAuth() { document.getElementById('authModal').style.display = 'none'; }
        function switchAuth() {
            const isLogin = document.getElementById('btnAcao').name === 'entrar';
            document.getElementById('authTitle').innerText = isLogin ? 'Criar sua conta' : 'Bem-vindo de volta';
            document.getElementById('btnAcao').name = isLogin ? 'registrar' : 'entrar';
            document.getElementById('btnAcao').innerText = isLogin ? 'Criar Conta Grátis' : 'Acessar Painel';
            document.getElementById('campoNome').style.display = isLogin ? 'block' : 'none';
            document.getElementById('toggleText').innerText = isLogin ? 'Já tem conta? Fazer login' : 'Não tem conta? Criar uma agora';
        }
        <?php if($erro) echo "openAuth();"; ?>
    </script>
</body>
</html>
<?php 
exit(); 
endif; 

// --- DAQUI PARA BAIXO É O SEU DASHBOARD QUE JÁ FUNCIONA ---
$user_id = $_SESSION['usuario_id'];
if(isset($_POST['salvar_transacao'])){
    $desc = $_POST['descricao']; $tipo = $_POST['tipo']; $cat = $_POST['categoria_nova']; $val = $_POST['valor'];
    $conn->query("INSERT INTO transacoes (usuario_id, descricao, tipo, categoria, valor) VALUES ($user_id, '$desc', '$tipo', '$cat', $val)");
    header("Location: index.php");
}
if(isset($_POST['atualizar_perfil'])){
    $novo_nome = $_POST['novo_nome']; $nova_meta = $_POST['nova_meta'];
    $conn->query("UPDATE usuarios SET nome = '$novo_nome', meta_objetivo = '$nova_meta' WHERE id = $user_id");
    $_SESSION['usuario_nome'] = $novo_nome; header("Location: index.php");
}
if (isset($_GET['excluir'])) {
    $id_ex = intval($_GET['excluir']); $conn->query("DELETE FROM transacoes WHERE id=$id_ex AND usuario_id=$user_id");
    header("Location: index.php");
}
$user_data = $conn->query("SELECT * FROM usuarios WHERE id=$user_id")->fetch_assoc();
$meta_atual = $user_data['meta_objetivo'];
$res_entradas = $conn->query("SELECT SUM(valor) as total FROM transacoes WHERE tipo='receita' AND usuario_id=$user_id")->fetch_assoc();
$res_saidas = $conn->query("SELECT SUM(valor) as total FROM transacoes WHERE tipo='despesa' AND usuario_id=$user_id")->fetch_assoc();
$saldo = ($res_entradas['total'] ?? 0) - ($res_saidas['total'] ?? 0);
$porcentagem = ($meta_atual > 0) ? ($saldo / $meta_atual) * 100 : 0;
$cat_query = $conn->query("SELECT categoria, SUM(valor) as total FROM transacoes WHERE usuario_id=$user_id AND tipo='receita' GROUP BY categoria");
$cat_labels = []; $cat_valores = [];
while($c = $cat_query->fetch_assoc()){ $cat_labels[] = $c['categoria']; $cat_valores[] = $c['total']; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel | Financier Pro</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #0b0f1a; --card: #161c2d; --accent: #4f46e5; --text: #fff; --border: #2d3748; --danger: #ef4444; --success: #10b981; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); padding: 20px; margin: 0; }
        .container { max-width: 1100px; margin: auto; }
        .card { background: var(--card); padding: 25px; border-radius: 20px; border: 1px solid var(--border); }
        .btn { background: var(--accent); color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 600; text-decoration: none; }
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-top: 20px; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin: 20px 0; }
        .progress-bg { width: 100%; height: 16px; background: #0b0f1a; border-radius: 10px; margin: 15px 0; }
        .progress-fill { width: <?php echo min(max($porcentagem, 0), 100); ?>%; height: 100%; border-radius: 10px; transition: 1s; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 12px; border-bottom: 1px solid var(--border); text-align: left; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; background: #0b0f1a; border: 1px solid var(--border); color: white; border-radius: 8px; }
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:100; }
    </style>
</head>
<body>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1 style="margin:0; font-size: 28px;">Olá, <?php echo $_SESSION['usuario_nome']; ?></h1>
            <p style="color: #94a3b8; font-size: 18px; font-weight: 800; margin-top: 5px;">META: R$ <?php echo number_format($meta_atual, 2, ',', '.'); ?></p>
        </div>
        <div>
            <button class="btn" style="background:#2d3748" onclick="document.getElementById('modalConfig').style.display='flex'">⚙️ Configurações</button>
            <button class="btn" onclick="document.getElementById('modalNovo').style.display='flex'">+ Lançamento</button>
            <a href="index.php?sair=1" style="color:gray; margin-left:15px; text-decoration:none;">Sair</a>
        </div>
    </div>
    <div class="card" style="margin-top: 20px;">
        <?php if ($porcentagem >= 100): ?>
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success); padding: 15px; border-radius: 12px; margin-bottom: 15px; text-align: center;"><h2 style="color: var(--success); margin: 0;">🏆 META ALCANÇADA!</h2></div>
            <script>
                var end = Date.now() + (5 * 1000);
                (function frame() {
                  confetti({ particleCount: 3, angle: 60, spread: 55, origin: { x: 0 }, colors: ['#4f46e5', '#10b981'] });
                  confetti({ particleCount: 3, angle: 120, spread: 55, origin: { x: 1 }, colors: ['#4f46e5', '#10b981'] });
                  if (Date.now() < end) { requestAnimationFrame(frame); }
                }());
            </script>
        <?php endif; ?>
        <p style="margin:0; color:#94a3b8; font-weight: bold;">Progresso Geral</p>
        <div class="progress-bg"><div class="progress-fill" style="background: <?php echo ($porcentagem >= 100) ? 'var(--success)' : 'var(--accent)'; ?>; box-shadow: 0 0 15px <?php echo ($porcentagem >= 100) ? 'var(--success)' : 'var(--accent)'; ?>;"></div></div>
        <p style="font-weight:bold; font-size: 18px;"><?php echo number_format($porcentagem, 1); ?>% Concluído</p>
    </div>
    <div class="stats">
        <div class="card"><h3>Saldo</h3><p style="font-size: 22px;">R$ <?php echo number_format($saldo, 2, ',', '.'); ?></p></div>
        <div class="card"><h3>Entradas</h3><p style="color:var(--success); font-size: 22px;">R$ <?php echo number_format($res_entradas['total'] ?? 0, 2, ',', '.'); ?></p></div>
        <div class="card"><h3>Saídas</h3><p style="color:var(--danger); font-size: 22px;">R$ <?php echo number_format($res_saidas['total'] ?? 0, 2, ',', '.'); ?></p></div>
    </div>
    <div class="grid">
        <div class="card"><h3>Distribuição</h3><canvas id="pizzaChart"></canvas></div>
        <div class="card">
            <h3>Últimos Registros</h3>
            <table>
                <?php $lista = $conn->query("SELECT * FROM transacoes WHERE usuario_id=$user_id ORDER BY id DESC LIMIT 6");
                while($i = $lista->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i['descricao']; ?><br><small style="color:gray"><?php echo $i['categoria']; ?></small></td>
                    <td style="color:<?php echo $i['tipo']=='receita' ? 'var(--success)' : 'var(--danger)'; ?>; font-weight:bold;">R$ <?php echo number_format($i['valor'], 2, ',', '.'); ?></td>
                    <td><a href="index.php?excluir=<?php echo $i['id']; ?>" style="color:var(--danger); text-decoration:none; font-size:12px;">Apagar</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
<div id="modalNovo" class="modal"><div class="card" style="width:350px;"><h3>Novo Registro</h3><form method="POST"><input type="text" name="descricao" placeholder="Descrição" required><select name="tipo"><option value="receita">Receita</option><option value="despesa">Despesa</option></select><input type="text" name="categoria_nova" placeholder="Categoria" required><input type="number" step="0.01" name="valor" placeholder="Valor R$" required><button type="submit" name="salvar_transacao" class="btn" style="width:100%">Salvar</button><button type="button" class="btn" style="width:100%; background:none; color:gray;" onclick="document.getElementById('modalNovo').style.display='none'">Cancelar</button></form></div></div>
<div id="modalConfig" class="modal"><div class="card" style="width:350px;"><h3>Configurações</h3><form method="POST"><label>Nome:</label><input type="text" name="novo_nome" value="<?php echo $_SESSION['usuario_nome']; ?>" required><label>Meta (R$):</label><input type="number" step="0.01" name="nova_meta" value="<?php echo $meta_atual; ?>" required><button type="submit" name="atualizar_perfil" class="btn" style="width:100%">Salvar</button><button type="button" class="btn" style="width:100%; background:none; color:gray;" onclick="document.getElementById('modalConfig').style.display='none'">Fechar</button></form></div></div>
<script>
    new Chart(document.getElementById('pizzaChart').getContext('2d'), { type: 'doughnut', data: { labels: <?php echo json_encode($cat_labels); ?>, datasets: [{ data: <?php echo json_encode($cat_valores); ?>, backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444'], borderWidth: 0 }] }, options: { plugins: { legend: { position: 'bottom', labels: { color: '#fff' } } }, cutout: '75%' } });
</script>
</body>
</html>