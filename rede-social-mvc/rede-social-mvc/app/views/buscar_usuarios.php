<?php $usuarioLogado = $_SESSION['usuario']; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Usuarios - Rede Social</title>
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
            <div class="post">
                <h2>Buscar Usuarios</h2>
                <?php if (!empty($erroBusca)): ?>
                    <p class="auth-error"><?php echo htmlspecialchars($erroBusca); ?></p>
                <?php endif; ?>
                <form method="GET" class="auth-form formulario-busca">
                    <input type="hidden" name="rota" value="usuarios">
                    <input type="text" name="q" placeholder="Buscar por nome ou username..." value="<?php echo htmlspecialchars($termo); ?>" required>
                    <button type="submit" class="auth-button">Buscar</button>
                </form>
            </div>

            <?php if (!empty($resultados)): ?>
                <?php foreach ($resultados as $u): ?>
                    <?php if ($u['id'] == $usuarioLogado['id']) continue; ?>
                    <?php $fotoU = !empty($u['foto']) && $u['foto'] != 'padrao.png' ? $u['foto'] : 'public/uploads/default-avatar.svg'; ?>
                    <div class="post" id="usuario-<?php echo $u['id']; ?>">
                        <div class="post-header">
                            <img src="<?php echo htmlspecialchars($fotoU); ?>" class="avatar" alt="<?php echo htmlspecialchars($u['nome']); ?>">
                            <div class="post-user">
                                <strong><?php echo htmlspecialchars($u['nome']); ?></strong>
                                <span>@<?php echo htmlspecialchars($u['username']); ?></span>
                            </div>
                        </div>
                        <div class="post-actions">
                            <button type="button" class="action-btn follow-btn <?php echo !empty($u['seguindo']) ? 'liked' : ''; ?>" data-user-id="<?php echo $u['id']; ?>" onclick="toggleSeguir(this, <?php echo $u['id']; ?>)"><?php echo !empty($u['seguindo']) ? 'Deixar de seguir' : 'Seguir'; ?></button>
                            <a href="index.php?rota=usuario&id=<?php echo $u['id']; ?>" class="action-btn link-botao">Ver Perfil</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php elseif (isset($_GET['q']) && trim($_GET['q']) != ''): ?>
                <div class="post">
                    <p class="texto-centro">Nenhum usuario encontrado.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="public/js/script.js"></script>
</body>
</html>
