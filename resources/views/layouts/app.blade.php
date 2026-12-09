
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Football Club</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <button type="button" class="sidebar-toggle" id="sidebarToggle">
    ☰
    </button>

    <div class="container">

        <!-- Sidebar -->
        <aside class="sidebar" id = "sidebar">
            <div class="logo">
                FOOTBALL <span>CLUB</span>
            </div>

            <p class="menu-title">MENU UTAMA</p>

      <nav>
        <a href="{{ url('/dashboard') }}"
       class="{{ request()->is('dashboard') ? 'active' : '' }}">
        Dashboard
        </a>

        <a href="{{ url('/klub') }}"
       class="{{ request()->is('klub*') ? 'active' : '' }}">
        Data Klub
        </a>

        <a href="{{ url('/pemain') }}"
       class="{{ request()->is('pemain*') ? 'active' : '' }}">
        Manajemen Pemain
        </a>

        <a href="{{ url('/pelatih') }}"
       class="{{ request()->is('pelatih*') ? 'active' : '' }}">
        Manajemen Pelatih
        </a>
        </nav>

            <form action="{{ url('/logout') }}" method="POST" class="logout-form">
             @csrf
        <button type="submit" class="logout-button">
            <span>↪</span> Logout
        </button>
            </form>
        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <main class="main-content">

            @yield('content')

        </main>

    </div>
    <script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    sidebarToggle.addEventListener('click', function () {
        sidebar.classList.toggle('active');
        sidebarOverlay.classList.toggle('active');
        document.body.classList.toggle('sidebar-open');
    });

    sidebarOverlay.addEventListener('click', function () {
        sidebar.classList.remove('active');
        sidebarOverlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
    });
    </script>

</body>
</html>
