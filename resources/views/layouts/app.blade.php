<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite('resources/js/app.js') <!-- carrega CSS/JS, incluindo Bootstrap -->
    <!-- Não esqueça de importar os ícones no head do layout -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body>
    <header>
    <!-- Navbar principal -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
            <!-- Logo / nome do sistema -->
            <a class="navbar-brand" href="/home">Meu Sistema</a>

            <!-- Botão hamburguer (aparece no mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Itens do menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/home">
                    <i class="bi bi-house"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/produtos">
                    <i class="bi bi-box"></i> Produtos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/estoque">
                    <i class="bi bi-archive"></i> Estoque
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/vendas">
                    <i class="bi bi-cash"></i> Vendas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/relatorios">
                    <i class="bi bi-graph-up"></i> Relatórios
                    </a>
                </li>
                </ul>

                <!-- Exemplo de usuário no canto direito -->
                <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/usuario">
                    <i class="bi bi-person-circle"></i> Usuário
                    </a>
                </li>
                </ul>
            </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content') <!-- conteúdo específico de cada view -->
    </main>

    <footer>
        <p>&copy; 2025 Meu Supermercado</p>
    </footer>
</body>
</html>
