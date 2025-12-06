<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
iniciarSessao();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self' https:; img-src 'self' https: data:; style-src 'self' https: 'unsafe-inline'; script-src 'self' https: 'unsafe-inline'; font-src 'self' https: data:");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema Galera Tech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script>
    (function() {
      var t = localStorage.getItem('theme') || 'light';
      var h = document.documentElement;
      h.setAttribute('data-theme', t);
      h.setAttribute('data-bs-theme', t);
    })();
  </script>

  <style>
    :root {
      --bg: #f7fafc;
      --text: #111827;
      --surface: #ffffff;
      --border: #e5e7eb;
      --muted: #6b7280;
      --accent: #0d6efd;
      --accent-contrast: #ffffff;
      --navbar-bg: rgba(255, 255, 255, 0.8);
      --navbar-text: #111827;
    }

    [data-theme="dark"] {
      --bg: #0b1220;
      --text: #e5e7eb;
      --surface: #101828;
      --border: rgba(255, 255, 255, 0.12);
      --muted: #94a3b8;
      --accent: #4dabf7;
      --accent-contrast: #08192e;
      --navbar-bg: rgba(16, 24, 40, 0.7);
      --navbar-text: #e5e7eb;
    }

    body {
      background-color: var(--bg);
      color: var(--text);
      transition: background-color .3s ease, color .3s ease;
    }

    .navbar {
      transition: all 0.3s ease;
      background: var(--navbar-bg);
      backdrop-filter: blur(10px) saturate(140%);
      border-bottom: 1px solid var(--border);
      position: relative;
      z-index: 1000;
    }

    .navbar-brand img {
      transition: transform 0.3s ease;
    }

    .navbar-brand img:hover {
      transform: rotate(-5deg) scale(1.1);
    }

    .nav-link {
      color: var(--navbar-text) !important;
      font-weight: 600;
      position: relative;
      transition: color .2s ease, transform .2s ease;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 10%;
      width: 0%;
      height: 2px;
      background: var(--accent);
      transition: width .25s ease;
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .nav-link:hover {
      transform: translateY(-2px);
    }

    .btn-logout {
      color: var(--accent);
      border: 2px solid var(--accent);
      border-radius: 24px;
      transition: all .2s ease;
      background: transparent;
    }

    .btn-logout:hover {
      background: var(--accent);
      color: var(--accent-contrast);
      box-shadow: 0 6px 20px rgba(13, 110, 253, .25);
    }

    .theme-toggle {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--navbar-text);
      border-radius: 10px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: transform .2s ease, background-color .2s ease;
      padding: 6px 10px;
    }

    .theme-toggle:hover {
      transform: translateY(-1px);
      background-color: rgba(0, 0, 0, 0.04);
    }

    .nav-item.dropdown {
      position: relative;
    }

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
      border: 1px solid var(--border);
      background: var(--surface);
      z-index: 1200;
    }

    .dropdown-item {
      color: var(--text);
    }

    .dropdown-item:hover {
      background-color: rgba(13, 110, 253, 0.08);
    }

    .card {
      background-color: var(--surface);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 16px;
    }

    .card-header {
      background-color: transparent;
      border-bottom: 1px solid var(--border);
      font-weight: 700;
    }

    .bg-light {
      background-color: var(--surface) !important;
      color: var(--text) !important;
    }

    .table {
      --bs-table-bg: var(--surface);
      --bs-table-color: var(--text);
      --bs-table-striped-bg: rgba(0, 0, 0, 0.02);
      --bs-table-hover-bg: rgba(13, 110, 253, 0.06);
      --bs-border-color: var(--border);
    }

    .form-control,
    .form-select,
    .form-check-input {
      background-color: var(--surface);
      color: var(--text);
      border-color: var(--border);
    }

    .form-control::placeholder {
      color: var(--muted);
    }

    .modal-content {
      background-color: var(--surface);
      color: var(--text);
      border-color: var(--border);
      border-radius: 16px;
    }

    .page-titlebar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 16px 20px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    }

    .page-titlebar .title {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text);
    }

    .page-titlebar .title i {
      color: var(--accent);
    }

    .page-titlebar .actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .page-titlebar .actions .btn {
      border-radius: 12px;
    }

    .nav-pills .nav-link {
      border: 1px solid var(--border);
      border-radius: 999px;
      padding: 8px 14px;
      margin: 4px;
      background-color: transparent;
      color: var(--navbar-text) !important;
    }

    .nav-pills .nav-link:hover {
      background-color: rgba(13, 110, 253, 0.08);
    }

    .nav-pills .dropdown-toggle {
      border: 1px solid var(--border);
      border-radius: 999px;
    }

    .nav-pills .nav-link::after {
      display: none;
    }
  </style>
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-lg py-3">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <img src="assets/img/logogt.png" alt="Logo Galera Tech" height="64" class="me-2">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <?php if (estaLogado()): ?>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav nav nav-pills mx-auto gap-2">
              <li class="nav-item"><a class="nav-link" href="inicio.php"><i class="fas fa-home"></i> Inicio</a></li>
              <li class="nav-item"><a class="nav-link" href="alunos.php"><i class="fas fa-user-graduate me-1"></i> Alunos</a></li>
              <li class="nav-item"><a class="nav-link" href="presenca.php"><i class="fas fa-clipboard-check me-1"></i> Presença</a></li>
              <li class="nav-item"><a class="nav-link" href="advertencias.php"><i class="fas fa-exclamation-triangle me-1"></i> Advertências</a></li>
              <li class="nav-item"><a class="nav-link" href="relatorios.php"><i class="fas fa-chart-bar me-1"></i> Relatórios</a></li>
              <?php if ($_SESSION['usuario_perfil'] == 'admin'): ?>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-cogs me-1"></i> Administração
                  </a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="usuarios.php">Usuários</a></li>
                    <li><a class="dropdown-item" href="escolas.php">Escolas</a></li>
                    <li><a class="dropdown-item" href="turmas.php">Turmas</a></li>
                    <li><a class="dropdown-item" href="tipos_advertencia.php">Tipos de Advertência</a></li>
                    <li>
                      <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="configuracoes.php"><i class="fas fa-sliders-h"></i> Configurações</a></li>
                  </ul>
                </li>
              <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
              <button id="themeToggle" class="theme-toggle me-3" title="Alternar tema">
                <i class="fas fa-moon"></i>
              </button>
              <span class="navbar-text me-3">
                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['usuario_nome']; ?>
              </span>
              <a href="logout.php" class="btn btn-logout btn-sm">
                <i class="fas fa-sign-out-alt"></i> Sair
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <?php if (isset($_SESSION['mensagem'])): ?>
      <?php echo $_SESSION['mensagem'];
      unset($_SESSION['mensagem']); ?>
    <?php endif; ?>

    <script>
      const themeToggle = document.getElementById('themeToggle');

      function setTheme(t) {
        document.documentElement.setAttribute('data-theme', t);
        document.documentElement.setAttribute('data-bs-theme', t);
        localStorage.setItem('theme', t);
        if (themeToggle) {
          themeToggle.innerHTML = t === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        }
      }
      document.addEventListener('DOMContentLoaded', function() {
        var current = document.documentElement.getAttribute('data-theme') || 'light';
        setTheme(current);
      });
      if (themeToggle) {
        themeToggle.addEventListener('click', function() {
          var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
          setTheme(current === 'dark' ? 'light' : 'dark');
        });
      }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>