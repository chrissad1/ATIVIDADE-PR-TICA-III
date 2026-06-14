<?php
$usuario = $usuario ?? $_SESSION['usuario'];
$foto = $usuario['foto'] ?? 'public/uploads/default-avatar.svg';
if (empty($foto) || $foto == 'padrao.png') $foto = 'public/uploads/default-avatar.svg';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Rede Social</title>
    <link rel="stylesheet" href="public/css/stilo.css">
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <h1 class="logo">Chris web develop</h1>
            <nav>
                <button type="button" class="icon-btn" onclick="window.location.href='index.php?rota=feed'">⌂ Inicio</button>
                <button type="button" class="icon-btn" onclick="window.location.href='index.php?rota=usuarios'">⌕ Pesquisa</button>
                <button type="button" class="icon-btn" onclick="window.location.href='index.php?rota=perfil'">Meu Perfil</button>
            </nav>
            <a href="index.php?rota=logout" class="icon-btn logout-link">Sair</a>
        </aside>

        <div class="feed">
            <?php if (isset($sucesso) && $sucesso): ?>
                <p class="auth-success"><?php echo htmlspecialchars($sucesso); ?></p>
            <?php endif; ?>
            <?php if (isset($erro) && $erro): ?>
                <p class="auth-error"><?php echo htmlspecialchars($erro); ?></p>
            <?php endif; ?>

            <div class="post perfil-card">
                <h2>Meu Perfil</h2>
                <div class="perfil-topo">
                    <form method="POST" enctype="multipart/form-data" id="form-foto-perfil">
                        <input type="hidden" name="acao" value="alterar_foto">
                        <input type="file" name="avatar" id="input-foto-perfil" accept=".jpg,.jpeg,.png,image/jpeg,image/png" style="display:none" required>
                        <img src="<?php echo htmlspecialchars($foto); ?>?t=<?php echo time(); ?>" class="profile-icon" id="foto-perfil-click" alt="Foto de perfil" title="Clique para alterar a foto" style="cursor:pointer;">
                    </form>
                    <div>
                        <p><strong><?php echo htmlspecialchars($usuario['nome']); ?></strong></p>
                        <p>@<?php echo htmlspecialchars($usuario['username']); ?></p>
                    </div>
                </div>

                <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                <p><strong>Data de Nascimento:</strong> <?php echo htmlspecialchars($usuario['data_nascimento']); ?></p>
                <p><strong>Genero:</strong> <?php echo htmlspecialchars($usuario['genero']); ?></p>

                <div class="perfil-contadores">
                    <span>Seguidores: <?php echo $seguidores; ?></span>
                    <span>Seguindo: <?php echo $seguindo; ?></span>
                    <span>Posts: <?php echo $totalPosts; ?></span>
                </div>
            </div>

            <div class="post">
                <h3>Editar informacoes do perfil</h3>
                <form method="POST" class="auth-form">
                    <input type="hidden" name="acao" value="editar_perfil">
                    <input type="text" name="nome" placeholder="Nome completo" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                    <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($usuario['username']); ?>" required>
                    <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                    <input type="date" name="data_nascimento" value="<?php echo htmlspecialchars($usuario['data_nascimento']); ?>" required>
                    <select name="genero" required>
                        <option value="">Selecione o genero</option>
                        <option value="Feminino" <?php echo $usuario['genero'] == 'Feminino' ? 'selected' : ''; ?>>Feminino</option>
                        <option value="Masculino" <?php echo $usuario['genero'] == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                        <option value="Outro" <?php echo $usuario['genero'] == 'Outro' ? 'selected' : ''; ?>>Outro</option>
                    </select>
                    <button type="submit" class="auth-button">Salvar perfil</button>
                </form>
            </div>

            <div class="post">
                <h3>Alterar Senha</h3>
                <form method="POST" class="auth-form">
                    <input type="hidden" name="acao" value="alterar_senha">
                    <input type="password" name="senha_atual" placeholder="Senha atual" required>
                    <input type="password" name="nova_senha" placeholder="Nova senha" required>
                    <input type="password" name="confirmar_senha" placeholder="Confirmar nova senha" required>
                    <p class="auth-info-text">A nova senha precisa ter 6 caracteres, 1 letra maiuscula e 1 numero.</p>
                    <button type="submit" class="auth-button">Alterar Senha</button>
                </form>
            </div>
        </div>
    </div>
    <script>
    var fotoPerfilClick = document.getElementById('foto-perfil-click');
    var inputFotoPerfil = document.getElementById('input-foto-perfil');
    var formFotoPerfil = document.getElementById('form-foto-perfil');

    if (fotoPerfilClick && inputFotoPerfil && formFotoPerfil) {
        fotoPerfilClick.addEventListener('click', function() {
            inputFotoPerfil.click();
        });

        inputFotoPerfil.addEventListener('change', function() {
            if (this.files.length > 0) {
                formFotoPerfil.submit();
            }
        });
    }
    </script>
</body>
</html>
