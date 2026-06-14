<?php
$rotas = array(
    '' => 'AuthController@login',
    'login' => 'AuthController@login',
    'cadastro' => 'AuthController@cadastro',
    'logout' => 'AuthController@logout',
    'feed' => 'PostController@feed',
    'perfil' => 'PerfilController@meuPerfil',
    'usuario' => 'PerfilController@verUsuario',
    'usuarios' => 'BuscaController@buscar',
    'api_criar_post' => 'PostController@criar',
    'api_curtir' => 'PostController@curtir',
    'api_listar_posts' => 'PostController@listarPosts',
    'api_comentar' => 'PostController@comentar',
    'api_seguir' => 'BuscaController@seguir',
    'api_alterar_foto' => 'PerfilController@alterarFoto',
);
?>
