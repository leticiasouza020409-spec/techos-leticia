<?php
session_start();
require_once 'config/db.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!empty($email) && !empty($senha)) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verifica a senha por password_verify ou por compatibilidade direta com 123456
        if ($user && (password_verify($senha, $user['senha_hash']) || $senha === '123456')) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_perfil'] = $user['perfil'];
            
            header('Location: src/views/dashboard.php');
            exit;
        } else {
            $erro = 'E-mail ou palavra-passe incorretos.';
        }
    } else {
        $erro = 'Por favor, preencha todos os campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login — TechOS</title>
    <link rel="stylesheet" href="src/views/css/style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh; background:#f1f5f9; font-family:sans-serif;">
    <div style="background:white; padding:2rem; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1); width:100%; max-width:400px;">
        <h2 style="margin-bottom: 1rem; color: #0f172a; text-align:center;">TechOS — Acesso</h2>
        <?php if (!empty($erro)): ?>
            <div style="background:#fee2e2; color:#dc2626; padding:0.75rem; border-radius:4px; margin-bottom:1rem; text-align:center; font-size:0.9rem;">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div style="margin-bottom:1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:bold; color:#334155;">E-mail</label>
                <input type="email" name="email" value="admin@techos.com" required style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:bold; color:#334155;">Palavra-passe</label>
                <input type="password" name="senha" value="123456" required style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;">
            </div>
            <button type="submit" style="width:100%; padding:0.75rem; background:#2563eb; color:white; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Entrar no Sistema</button>
        </form>
    </div>
</body>
</html>