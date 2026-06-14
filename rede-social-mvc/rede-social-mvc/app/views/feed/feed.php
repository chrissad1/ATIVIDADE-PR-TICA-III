<?php
$usuario = $_SESSION['usuario'];
$nome = $usuario['nome'];
$username = $usuario['username'];
$foto = $usuario['foto'] ?? 'public/uploads/default-avatar.svg';
if (empty($foto) || $foto == 'padrao.png') $foto = 'public/uploads/default-avatar.svg';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>REDE SOCIAL</title>
    <link rel="stylesheet" href="public/css/stilo.css">
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <h1 class="logo">Chris web develop</h1>
            <div class="profile-area">
                <div class="photo-wrapper" id="photo-wrapper" title="Clique para alterar sua foto">
                    <img src="<?php echo htmlspecialchars($foto); ?>?t=<?php echo time(); ?>" class="profile-icon" id="profile-photo" alt="Foto de perfil">
                    <div class="photo-overlay">📷</div>
                </div>
                <input type="file" id="avatar-input" accept="image/jpeg,image/png" style="display:none">
                <p class="profile-name" id="profile-name"><?php echo htmlspecialchars($nome); ?></p>
                <p class="profile-username" id="profile-username"><?php echo htmlspecialchars($username); ?></p>
            </div>
            <nav>
                <button type="button" class="icon-btn" onclick="location.reload()">⌂ Inicio</button>
                <button type="button" class="icon-btn" onclick="window.location.href='index.php?rota=usuarios'">⌕ Pesquisa</button>
                <button type="button" class="icon-btn" onclick="window.location.href='index.php?rota=perfil'">👤 Meu Perfil</button>
            </nav>
            <a href="index.php?rota=logout" class="icon-btn logout-link">🚪 Sair</a>
        </aside>

        <div class="feed">
            <div class="new-post">
                <div class="composer-header">
                    <div class="composer-user">
                        <img src="<?php echo htmlspecialchars($foto); ?>?t=<?php echo time(); ?>" id="new-post-photo" class="profile-preview" alt="Foto de perfil">
                        <div class="composer-user-text">
                            <strong id="composer-name"><?php echo htmlspecialchars($nome); ?></strong>
                            <span id="composer-username"><?php echo htmlspecialchars($username); ?></span>
                        </div>
                    </div>
                </div>
                <input type="text" id="post-input" placeholder="Comece um post">
                <button type="button" id="post-btn">Postar</button>
            </div>

            <div id="posts-container">
                <div class="loading">Carregando posts...</div>
            </div>
        </div>
    </div>

    <script src="public/js/script.js"></script>
</body>
</html>
