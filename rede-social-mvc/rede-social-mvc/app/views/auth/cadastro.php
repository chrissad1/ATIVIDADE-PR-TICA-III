<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Rede Social</title>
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
        <div class="auth-card auth-card-wide">
        <h2 class="auth-title">Cadastro</h2>
        <p class="auth-subtitle">Crie sua conta com o mesmo visual escuro do restante da plataforma.</p>
        <form method="POST" class="auth-form">
            <input type="text" name="nome" placeholder="Nome completo" value="<?php echo htmlspecialchars($dados['nome']); ?>" required>
            
            <input type="text" name="username" placeholder="Nome de usuário (sem @)" value="<?php echo htmlspecialchars($dados['username']); ?>" required>
            
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($dados['email']); ?>" required>
            
            <div class="password-wrapper">
                <input type="password" name="senha" id="senha-cad" placeholder="Senha" required>
                <button type="button" class="toggle-senha" onclick="alternarSenha('senha-cad', this)" aria-label="Ver senha">👁</button>
            </div>
            <div class="auth-info-text">Mínimo 6 caracteres, pelo menos 1 letra maiúscula e 1 número</div>
            
            <div class="password-wrapper">
                <input type="password" name="confirmar" id="confirmar-cad" placeholder="Confirmar senha" required>
                <button type="button" class="toggle-senha" onclick="alternarSenha('confirmar-cad', this)" aria-label="Ver senha">👁</button>
            </div>
            
            <input type="date" name="data_nascimento" value="<?php echo htmlspecialchars($dados['data_nascimento']); ?>" required>
            
            <select name="genero" required>
                <option value="">Selecione o gênero</option>
                <option value="Feminino" <?php echo $dados['genero'] == 'Feminino' ? 'selected' : ''; ?>>Feminino</option>
                <option value="Masculino" <?php echo $dados['genero'] == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                <option value="Outro" <?php echo $dados['genero'] == 'Outro' ? 'selected' : ''; ?>>Outro</option>
            </select>
            
            <button type="submit" class="auth-button">Cadastrar</button>
            
            <?php if (isset($erro) && $erro): ?>
                <p class="auth-error"><?php echo $erro; ?></p>
            <?php endif; ?>
            
            <div class="auth-link">
                <p>Já tem uma conta? <a href="index.php?rota=login">Faça login</a></p>
            </div>
        </form>
        </div>
    </div>
</body>
</html>
