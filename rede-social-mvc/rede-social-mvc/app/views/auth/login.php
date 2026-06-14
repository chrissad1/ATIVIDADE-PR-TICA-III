<?php if (!isset($email)) $email = ''; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rede Social</title>
    <link rel="stylesheet" href="public/css/stilo.css">
</head>
<body>
<script>
function alternarSenha(id, btn) {
    var input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}
</script>
    <div class="auth-shell">
        <div class="auth-card">
            <h2 class="auth-title">Login</h2>
            <p class="auth-subtitle">Entre para acessar seu feed no tema escuro completo.</p>
            <form method="POST" class="auth-form">
                <?php if (isset($sucesso) && $sucesso): ?>
                    <p class="auth-success"><?php echo $sucesso; ?></p>
                <?php endif; ?>
                <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required autofocus>
                <div class="password-wrapper">
                    <input type="password" name="senha" id="senha-login" placeholder="Senha" required>
                    <button type="button" class="toggle-senha" onclick="alternarSenha('senha-login', this)" aria-label="Ver senha">👁</button>
                </div>
                <button type="submit" class="auth-button">Entrar</button>
                <?php if (isset($erro) && $erro): ?>
                    <p class="auth-error"><?php echo $erro; ?></p>
                <?php endif; ?>
                <div class="auth-link">
                    <p>Não tem uma conta? <a href="index.php?rota=cadastro">Cadastre-se</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
