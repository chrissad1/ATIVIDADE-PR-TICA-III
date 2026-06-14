document.addEventListener('DOMContentLoaded', function() {
    carregarPosts();

    var postBtn = document.getElementById('post-btn');
    var postInput = document.getElementById('post-input');
    if (postBtn) {
        postBtn.addEventListener('click', criarPost);
    }
    if (postInput) {
        postInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                criarPost();
            }
        });
    }

    // avatar upload
    var photoWrapper = document.getElementById('photo-wrapper');
    var avatarInput = document.getElementById('avatar-input');
    if (photoWrapper && avatarInput) {
        photoWrapper.addEventListener('click', function() {
            avatarInput.click();
        });
        avatarInput.addEventListener('change', function() {
            var file = this.files[0];
            if (!file) return;
            var formData = new FormData();
            formData.append('avatar', file);
            formData.append('acao', 'alterar_foto');

            fetch('index.php?rota=perfil', {
                method: 'POST',
                body: formData
            })
            .then(function(r) { return r.text(); })
            .then(function() {
                location.reload();
            })
            .catch(function(err) {
                alert('Erro ao enviar foto: ' + err.message);
            });
        });
    }
});

function carregarPosts() {
    var container = document.getElementById('posts-container');
    if (!container) return;

    fetch('index.php?rota=api_listar_posts')
        .then(function(response) { return response.json(); })
        .then(function(posts) {
            container.innerHTML = '';

            if (posts.length === 0) {
                container.innerHTML = '<div class="empty-state">Nenhum post ainda. Seja o primeiro!</div>';
                return;
            }

            posts.forEach(function(post) {
                container.appendChild(criarElementoPost(post));
            });
        })
        .catch(function(error) {
            console.error('Erro ao carregar posts:', error);
            container.innerHTML = '<div class="status-message error">Erro ao carregar posts</div>';
        });
}

function criarElementoPost(post) {
    var div = document.createElement('div');
    div.className = 'post';
    div.dataset.postId = post.id;

    var foto = post.foto && post.foto !== 'padrao.png' ? post.foto : 'public/uploads/default-avatar.svg';
    var curtidoClass = post.ja_curtiu ? ' liked' : '';
    var curtidoIcon = post.ja_curtiu ? '❤️' : '♡';

    var dataFormatada = post.created_at ? formatDate(post.created_at) : '';

    div.innerHTML =
        '<div class="post-header">' +
            '<img src="' + escapeHtml(foto) + '" class="avatar" alt="avatar">' +
            '<div class="post-user">' +
                '<strong>' + escapeHtml(post.nome) + '</strong>' +
                '<span>@' + escapeHtml(post.username) + '</span>' +
                '<span>' + dataFormatada + '</span>' +
            '</div>' +
        '</div>' +
        '<div class="post-content">' + escapeHtml(post.conteudo) + '</div>' +
        '<div class="post-actions">' +
            '<button type="button" class="action-btn curtir-btn' + curtidoClass + '" data-action="like" data-post-id="' + post.id + '">' +
                curtidoIcon + ' <span class="like-count">' + post.curtidas + '</span>' +
            '</button>' +
            '<a href="index.php?rota=usuario&id=' + post.usuario_id + '" class="action-btn link-botao">Ver Perfil</a>' +
        '</div>' +
        '<div class="comments"></div>' +
        '<div class="comment-box">' +
            '<input type="text" class="comment-input" placeholder="Escrever comentario...">' +
            '<button type="button" class="comment-send-btn">Comentar</button>' +
        '</div>';

    var curtirBtn = div.querySelector('.curtir-btn');
    curtirBtn.addEventListener('click', function() {
        curtir(curtirBtn, post.id);
    });

    var commentsDiv = div.querySelector('.comments');
    if (post.comentarios && post.comentarios.length > 0) {
        post.comentarios.forEach(function(c) {
            var p = document.createElement('p');
            p.innerHTML = '<strong>' + escapeHtml(c.nome) + ':</strong> ' + escapeHtml(c.texto);
            commentsDiv.appendChild(p);
        });
    }

    var comentarioInput = div.querySelector('.comment-input');
    var comentarioBtn = div.querySelector('.comment-send-btn');
    comentarioBtn.addEventListener('click', function() {
        comentar(post.id, comentarioInput.value);
    });
    comentarioInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            comentar(post.id, comentarioInput.value);
        }
    });

    return div;
}

function formatDate(dateStr) {
    var d = new Date(dateStr);
    var dia = String(d.getDate()).padStart(2, '0');
    var mes = String(d.getMonth() + 1).padStart(2, '0');
    var ano = d.getFullYear();
    var hora = String(d.getHours()).padStart(2, '0');
    var min = String(d.getMinutes()).padStart(2, '0');
    return dia + '/' + mes + '/' + ano + ' ' + hora + ':' + min;
}

function criarPost() {
    var input = document.getElementById('post-input');
    var conteudo = input.value.trim();

    if (!conteudo) {
        alert('Escreva algo para publicar!');
        return;
    }

    fetch('index.php?rota=api_criar_post', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ conteudo: conteudo })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.sucesso) {
            input.value = '';
            carregarPosts();
        } else {
            alert('Erro: ' + (data.erro || 'Erro ao criar post'));
        }
    })
    .catch(function(error) {
        console.error('Erro ao criar post:', error);
        alert('Erro ao criar post');
    });
}

function curtir(botao, postId) {
    fetch('index.php?rota=api_curtir', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ postId: postId })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.sucesso) {
            botao.querySelector('.like-count').textContent = data.curtidas;
            if (data.curtiu) {
                botao.classList.add('liked');
                botao.innerHTML = '❤️ <span class="like-count">' + data.curtidas + '</span>';
            } else {
                botao.classList.remove('liked');
                botao.innerHTML = '♡ <span class="like-count">' + data.curtidas + '</span>';
            }
        }
    })
    .catch(function(error) { console.error('Erro ao curtir:', error); });
}

function comentar(postId, texto) {
    texto = texto.trim();
    if (!texto) {
        alert('Comentario nao pode ficar vazio!');
        return;
    }

    fetch('index.php?rota=api_comentar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ postId: postId, texto: texto })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.sucesso) {
            carregarPosts();
        } else {
            alert(data.erro || 'Erro ao comentar');
        }
    })
    .catch(function(error) {
        console.error('Erro:', error);
        alert('Erro ao comentar');
    });
}

function toggleSeguir(botao, usuarioId) {
    fetch('index.php?rota=api_seguir', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ usuario_id: usuarioId })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.sucesso) {
            if (data.seguindo) {
                botao.textContent = 'Deixar de seguir';
                botao.classList.add('liked');
            } else {
                botao.textContent = 'Seguir';
                botao.classList.remove('liked');
            }

            var contador = document.getElementById('contador-seguidores');
            if (contador && data.seguidores !== undefined) {
                contador.textContent = data.seguidores;
            }
        } else {
            alert(data.erro || 'Erro ao seguir');
        }
    })
    .catch(function(error) {
        console.error('Erro:', error);
        alert('Erro ao seguir usuario');
    });
}

function escapeHtml(text) {
    if (typeof text !== 'string') text = String(text);
    var map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}
