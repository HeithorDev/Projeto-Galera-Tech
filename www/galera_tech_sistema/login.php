<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'config/init_db.php';

iniciarSessao();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self' https:; img-src 'self' https: data:; style-src 'self' https: 'unsafe-inline'; script-src 'self' https: 'unsafe-inline'; font-src 'self' https: data:");

if (estaLogado()) {
    header("Location: inicio.php");
    exit;
}

$tabelas_existem = false;
$conn = conectarBD();
$result = $conn->query("SHOW TABLES LIKE 'usuarios'");
$tabelas_existem = $result->num_rows > 0;
$conn->close();

if (!$tabelas_existem) {
    inicializarBancoDados();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } else {
        if (!verificarCsrf($_POST['csrf_token'] ?? '')) {
            $erro = "Falha de validação do formulário.";
        } else {
            $conn = conectarBD();
            $stmt = $conn->prepare("SELECT id, nome, email, senha_hash, perfil FROM usuarios WHERE email = ? AND ativo = 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $usuario = $result->fetch_assoc();
            if (password_verify($senha, $usuario['senha_hash'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_perfil'] = $usuario['perfil'];

                header("Location: inicio.php");
                exit;
            } else {
                $erro = "Senha incorreta.";
            }
        } else {
            $erro = "Usuário não encontrado ou inativo.";
        }
            $stmt->close();
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Galera Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        (function () {
            var t = localStorage.getItem('theme') || 'light';
            var h = document.documentElement;
            h.setAttribute('data-theme', t);
            h.setAttribute('data-bs-theme', t);
        })();
    </script>

    <style>
        :root {
            --primary: #0d6efd;
            --bg: #f8f9fa;
            --text: #212529;
            --card: #ffffff;
            --footer-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
        }
        [data-theme="dark"] {
            --bg: #121212;
            --text: #f1f1f1;
            --card: #1f1f1f;
            --footer-gradient: linear-gradient(135deg, #1a1a1a, #333);
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding-bottom: 160px;
            /* espaço para o footer fixo */
            transition: all 0.4s ease;
        }

        .login-card {
            background: var(--card);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            transition: all 0.4s ease;
        }

        .logo {
            display: block;
            margin: 0 auto 1rem;
            width: 200px;
            filter: drop-shadow(0 0 5px rgba(0, 0, 0, 0.2));
        }

        .login-card h4 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-primary {
            border-radius: 10px;
            background-color: var(--primary);
            transition: transform 0.2s;
        }

        .btn-primary:hover {
            transform: scale(1.03);
        }

        .toggle-mode {
            position: fixed;
            top: 20px;
            right: 25px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
            z-index: 100;
        }

        .toggle-mode:hover {
            transform: rotate(20deg);
            background: #0b5ed7;
        }

        .alert {
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* === FOOTER FIXO, MENOR E ANIMADO COM PAUSA === */
        .footer-parceiros {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 70px;
            /* menor altura */
            background: var(--footer-gradient);
            display: flex;
            align-items: center;
            overflow: hidden;
            z-index: 100;
            transition: background 0.3s;
        }

        .partners-wrapper {
            display: flex;
            width: 200%;
        }

        .partners-container {
            display: flex;
            align-items: center;
            animation: slide 25s linear infinite;
        }

        .footer-parceiros:hover .partners-container {
            animation-play-state: paused;
            /* pausa ao passar o mouse */
        }

        .partners-container a {
            margin: 0 20px;
        }

        .partners-container img {
            height: 50px;
            /* logos menores */
            filter: brightness(0) invert(1);
            opacity: 0.9;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .partners-container a:hover img {
            transform: scale(1.15);
            opacity: 1;
        }

        [data-theme="dark"] .partners-container img {
            filter: brightness(0.9);
        }

        @keyframes slide {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }
    </style>
</head>

<body>

    <button class="toggle-mode" id="toggleMode"><i class="fas fa-moon"></i></button>

    <div class="login-card">
        <img src="assets/img/logogt.png" alt="Logo Galera Tech" class="logo">
        <h4>Acesso ao Sistema</h4>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger text-center py-2"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control" placeholder="seuemail@exemplo.com" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="senha" class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="senha" id="senha" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Entrar <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
    <!-- RODAPE ANIMADO -->
    <footer class="footer-parceiros">
        <div class="partners-wrapper">
            <div class="partners-container">

                <!-- Logos com links -->
                <a href="https://lp.goldsystem.com.br/" target="_blank" title="Gold System">
                    <img src="assets/img/empresas/logogold.png" alt="Parceiro 1" width="70px">
                </a>
                <a href="https://www.apeti.org.br/galeratech" target="_blank" title="Galera Tech">
                    <img src="assets/img/empresas/logogt.png" alt="Microsoft">
                </a>
                <a href="https://shift.com.br/" target="_blank" title="Shift">
                    <img src="assets/img/empresas/logoshift.png" alt="Shift" width="70px">
                </a>
                <a href="https://www.hubchat.com.br/" target="_blank" title="Hublab">
                    <img src="assets/img/empresas/hublab.png" alt="hublab">
                </a>
                <a href="https://appsistemas.com.br/" target="_blank" title="App Sistemas">
                    <img src="assets/img/empresas/app.webp" alt="app">
                </a>
                <a href="https://atmoutsourcing.com.br/pt-br" target="_blank" title="ATM">
                    <img src="assets/img/empresas/atm.png" alt="atm">
                </a>
                <a href="https://barbosalemes.com.br/" target="_blank" title="Barbosa Lemes">
                    <img src="assets/img/empresas/barbosa lemes.png" alt="barbosa lemes">
                </a>
                <a href="https://grupobeely.com.br/" target="_blank" title="Beely">
                    <img src="assets/img/empresas/beely.png" alt="beely">
                </a>
                <a href="https://brasilrural.agr.br/" target="_blank" title="brasil rural">
                    <img src="assets/img/empresas/brasil.png" alt="brasil">
                </a>
                <a href="https://escale.ai/" target="_blank" title="Escale">
                    <img src="assets/img/empresas/escale.png" alt="escale" width="70px">
                </a>
                <a href="https://www.geodados.com.br/" target="_blank" title="GeoDados">
                    <img src="assets/img/empresas/geodados.png" alt="geodados" width="110px">
                </a>
                <a href="https://gubolinco.com.br/" target="_blank" title="gubolinco">
                    <img src="assets/img/empresas/gubolinco.webp" alt="gubolinco" width="200px">
                </a>
                <a href="https://www.gvcsolucoes.com.br/" target="_blank" title="GVC">
                    <img src="assets/img/empresas/gvc.png" alt="gvc">
                </a>
                <a href="https://ledmidiarp.com.br/" target="_blank" title="LedMidias">
                    <img src="assets/img/empresas/led.png" alt="led">
                </a>
                <a href="https://mercatustecnologia.com.br/" target="_blank" title="mercatus">
                    <img src="assets/img/empresas/mercatus.png" alt="mercatus">
                </a>
                <a href="https://www.netspeed.com.br/" target="_blank" title="Netspeed">
                    <img src="assets/img/empresas/netspeed.png" alt="netspeed">
                </a>
                <a href="https://www.instagram.com/felixrobson/" target="_blank" title="Robson Felix">
                    <img src="assets/img/empresas/robsin.png" alt="robsin" width="80px">
                </a>
                <a href="https://www.unimed.coop.br/site/" target="_blank" title="Unimed">
                    <img src="assets/img/empresas/unimed.png" alt="unimed">
                </a>
                <a href="https://www.instagram.com/institutoamigosdaviola/" target="_blank" title="instituto amigos da viola">
                    <img src="assets/img/empresas/viola.png" alt="viola" width="90px">
                </a>
                <a href="https://www.wztech.com.br/" target="_blank" title="WZtech">
                    <img src="assets/img/empresas/wztech.png" alt="wztech" width="90px">
                </a>
                <a href="https://www.topazevolution.com/" target="_blank" title="WZtech">
                    <img src="assets/img/empresas/topaz.png" alt="topaz" width="90px">
                </a>


                <!-- REPETIR TODAS PARA MAIOR TEMPO -->
                <a href="https://lp.goldsystem.com.br/" target="_blank" title="Gold System">
                    <img src="assets/img/empresas/logogold.png" alt="Parceiro 1" width="70px">
                </a>
                <a href="https://www.apeti.org.br/galeratech" target="_blank" title="Galera Tech">
                    <img src="assets/img/empresas/logogt.png" alt="Microsoft">
                </a>
                <a href="https://shift.com.br/" target="_blank" title="Shift">
                    <img src="assets/img/empresas/logoshift.png" alt="Shift" width="70px">
                </a>
                <a href="https://www.hubchat.com.br/" target="_blank" title="Hublab">
                    <img src="assets/img/empresas/hublab.png" alt="hublab">
                </a>
                <a href="https://appsistemas.com.br/" target="_blank" title="App Sistemas">
                    <img src="assets/img/empresas/app.webp" alt="app">
                </a>
                <a href="https://atmoutsourcing.com.br/pt-br" target="_blank" title="ATM">
                    <img src="assets/img/empresas/atm.png" alt="atm">
                </a>
                <a href="https://barbosalemes.com.br/" target="_blank" title="Barbosa Lemes">
                    <img src="assets/img/empresas/barbosa lemes.png" alt="barbosa lemes">
                </a>
                <a href="https://grupobeely.com.br/" target="_blank" title="Beely">
                    <img src="assets/img/empresas/beely.png" alt="beely">
                </a>
                <a href="https://brasilrural.agr.br/" target="_blank" title="brasil rural">
                    <img src="assets/img/empresas/brasil.png" alt="brasil">
                </a>
                <a href="https://escale.ai/" target="_blank" title="Escale">
                    <img src="assets/img/empresas/escale.png" alt="escale" width="70px">
                </a>
                <a href="https://www.geodados.com.br/" target="_blank" title="GeoDados">
                    <img src="assets/img/empresas/geodados.png" alt="geodados" width="110px">
                </a>
                <a href="https://gubolinco.com.br/" target="_blank" title="gubolinco">
                    <img src="assets/img/empresas/gubolinco.webp" alt="gubolinco" width="200px">
                </a>
                <a href="https://www.gvcsolucoes.com.br/" target="_blank" title="GVC">
                    <img src="assets/img/empresas/gvc.png" alt="gvc">
                </a>
                <a href="https://ledmidiarp.com.br/" target="_blank" title="LedMidias">
                    <img src="assets/img/empresas/led.png" alt="led">
                </a>
                <a href="https://mercatustecnologia.com.br/" target="_blank" title="mercatus">
                    <img src="assets/img/empresas/mercatus.png" alt="mercatus">
                </a>
                <a href="https://www.netspeed.com.br/" target="_blank" title="Netspeed">
                    <img src="assets/img/empresas/netspeed.png" alt="netspeed">
                </a>
                <a href="https://www.instagram.com/felixrobson/" target="_blank" title="Robson Felix">
                    <img src="assets/img/empresas/robsin.png" alt="robsin" width="80px">
                </a>
                <a href="https://www.unimed.coop.br/site/" target="_blank" title="Unimed">
                    <img src="assets/img/empresas/unimed.png" alt="unimed">
                </a>
                <a href="https://www.instagram.com/institutoamigosdaviola/" target="_blank" title="instituto amigos da viola">
                    <img src="assets/img/empresas/viola.png" alt="viola" width="90px">
                </a>
                <a href="https://www.wztech.com.br/" target="_blank" title="WZtech">
                    <img src="assets/img/empresas/wztech.png" alt="wztech" width="90px">
                </a>
                <a href="https://www.topazevolution.com/" target="_blank" title="WZtech">
                    <img src="assets/img/empresas/topaz.png" alt="topaz" width="90px">
                </a>
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('toggleMode');
        function setTheme(t) {
            document.documentElement.setAttribute('data-theme', t);
            document.documentElement.setAttribute('data-bs-theme', t);
            localStorage.setItem('theme', t);
            if (btn) {
                btn.innerHTML = t === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
            }
        }
        document.addEventListener('DOMContentLoaded', function () {
            var current = document.documentElement.getAttribute('data-theme') || 'light';
            setTheme(current);
        });
        if (btn) {
            btn.addEventListener('click', function () {
                var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                setTheme(current === 'dark' ? 'light' : 'dark');
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>