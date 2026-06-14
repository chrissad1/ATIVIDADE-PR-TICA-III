<?php
$usuarioLogado = $_SESSION['usuario'];
$fotoPerfil = $usuarioPerfil['foto'] ?? 'public/uploads/default-avatar.svg';
if (empty($fotoPerfil) || $fotoPerfil == 'padrao.png') $fotoPerfil = 'public/uploads/default-avatar.svg';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($usuarioPerfil['nome']); ?> - Rede Social</title>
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
            <div class="post perfil-card">
                <div class="perfil-topo">
                    <img src="<?php echo htmlspecialchars($fotoPerfil); ?>?t=<?php echo time(); ?>" class="profile-icon" alt="Foto de perfil">
                    <div>
                        <h2><?php echo htmlspecialchars($usuarioPerfil['nome']); ?></h2>
                        <p>@<?php echo htmlspecialchars($usuarioPerfil['username']); ?></p>
                    </div>
                </div>

                <div class="perfil-contadores">
                    <span>Seguidores: <b id="contador-seguidores"><?php echo $seguidores; ?></b></span>
                    <span>Seguindo: <?php echo $seguindo; ?></span>
                    <span>Posts: <?php echo $totalPosts; ?></span>
                </div>

                <button type="button" class="action-btn follow-btn <?php echo $estaSeguindo ? 'liked' : ''; ?>" data-user-id="<?php echo $usuarioPerfil['id']; ?>" onclick="toggleSeguir(this, <?php echo $usuarioPerfil['id']; ?>)"><?php echo $estaSeguindo ? 'Deixar de seguir' : 'Seguir'; ?></button>
            </div>

            <h3 class="titulo-area">Posts do usuario</h3>

            <?php if (empty($posts)): ?>
                <div class="post">
                    <p class="texto-centro">Este usuario ainda nao fez nenhum post.</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <div class="post" data-post-id="<?php echo $post['id']; ?>">
                        <div class="post-header">
                            <img src="<?php echo htmlspecialchars($fotoPerfil); ?>?t=<?php echo time(); ?>" class="avatar" alt="<?php echo htmlspecialchars($post['nome']); ?>">
                            <div class="post-user">
                                <strong><?php echo htmlspecialchars($post['nome']); ?></strong>
                                <span>@<?php echo htmlspecialchars($post['username']); ?></span>
                                <span><?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?></span>
                            </div>
                        </div>
                        <div class="post-content"><?php echo htmlspecialchars($post['conteudo']); ?></div>
                        <div class="post-actions">
                            <button type="button" class="action-btn curtir-btn <?php echo $post['ja_curtiu'] ? 'liked' : ''; ?>" onclick="curtir(this, <?php echo $post['id']; ?>)">
                                <?php echo $post['ja_curtiu'] ? '❤️' : '♡'; ?> <span class="like-count"><?php echo $post['curtidas']; ?></span>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="public/js/script.js"></script>
</body>
</html>
