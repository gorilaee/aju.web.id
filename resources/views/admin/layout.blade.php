<!doctype html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard — Cloud Strife Portfolio</title>
  <style>
    :root {
      --bg: #0d1117;
      --sidebar-bg: #161b22;
      --text: #c9d1d9;
      --border: #30363d;
      --link: #58a6ff;
      --hover: #21262d;
    }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
      margin: 0;
      display: flex;
      min-height: 100vh;
      flex-direction: row;
    }
    aside {
      width: 260px;
      background: var(--sidebar-bg);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      transition: all 0.3s ease;
    }
    .brand {
      padding: 20px;
      font-size: 18px;
      font-weight: 700;
      color: #fff;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .hamburger-btn {
      display: none;
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text);
      font-size: 16px;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
    }
    .nav-wrapper {
      display: flex;
      flex-direction: column;
      flex-grow: 1;
      justify-content: space-between;
    }
    .nav-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .nav-links li a {
      display: block;
      padding: 12px 20px;
      color: var(--text);
      text-decoration: none;
      font-size: 14px;
      border-left: 3px solid transparent;
      transition: background 0.2s, border-color 0.2s;
    }
    .nav-links li a:hover, .nav-links li a.active {
      background: var(--hover);
      border-left-color: var(--link);
      color: #fff;
    }
    .signout-box {
      padding: 15px 20px;
      border-top: 1px solid var(--border);
    }
    main {
      flex-grow: 1;
      padding: 30px;
      overflow-x: hidden;
      max-width: 100%;
      box-sizing: border-box;
      position: relative;
    }
    /* Sticky Header on Desktop */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      border-bottom: 1px solid var(--border);
      padding-bottom: 15px;
      flex-wrap: wrap;
      gap: 15px;
      position: sticky;
      top: 0;
      background: var(--bg);
      z-index: 40;
      padding-top: 10px;
    }
    h1 { margin: 0; font-size: 24px; color: #fff; }
    .btn {
      background: #238636;
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      display: inline-block;
      text-align: center;
    }
    .btn:hover { background: #2ea043; }
    .btn-danger { background: #da3633; }
    .btn-danger:hover { background: #f85149; }
    .btn-secondary { background: #30363d; color: #c9d1d9; }
    .btn-secondary:hover { background: #484f58; }
    .card {
      background: var(--sidebar-bg);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      box-sizing: border-box;
    }
    .table-responsive {
      width: 100%;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      margin-top: 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 600px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid var(--border);
      font-size: 14px;
    }
    th { color: #8b949e; font-weight: 600; }
    .alert-success {
      background: rgba(35, 134, 54, 0.15);
      border: 1px solid #238636;
      color: #3fb950;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
    }
    .form-group { margin-bottom: 16px; }
    label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: #fff; }
    input[type="text"], input[type="email"], input[type="number"], textarea, select {
      width: 100%;
      padding: 10px;
      background: var(--bg);
      border: 1px solid var(--border);
      color: var(--text);
      border-radius: 6px;
      box-sizing: border-box;
      font-family: inherit;
    }
    textarea { min-height: 120px; resize: vertical; }

    /* Floating Back to Top Button */
    .back-to-top {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: var(--border);
      color: var(--text);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      text-decoration: none;
      font-size: 18px;
      transition: background 0.2s, transform 0.2s;
      z-index: 100;
    }
    .back-to-top:hover {
      background: var(--link);
      color: #fff;
      transform: translateY(-2px);
    }

    /* Mobile Responsive Hamburger Menu & Sticky Top Bar */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      aside {
        width: 100%;
        border-right: none;
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      }
      .brand {
        position: static;
        background: var(--sidebar-bg);
      }
      .hamburger-btn {
        display: inline-block;
      }
      .nav-wrapper {
        display: none;
        background: var(--sidebar-bg);
      }
      .nav-wrapper.open {
        display: flex;
      }
      .nav-links li a {
        border-left: none;
        border-bottom: 1px solid var(--border);
      }
      main {
        padding: 15px;
      }
      header {
        position: static;
        top: auto;
        background: transparent;
        z-index: 1;
        margin-top: 10px;
      }
    }
  </style>
  <script>
    function toggleMenu() {
      const navWrapper = document.getElementById('navWrapper');
      navWrapper.classList.toggle('open');
    }
  </script>
</head>
<body id="top">

  <aside>
    <div class="brand">
      <span>Admin CMS</span>
      <button class="hamburger-btn" onclick="toggleMenu()" title="Toggle Menu">☰ Menu</button>
    </div>
    <div class="nav-wrapper" id="navWrapper">
      <ul class="nav-links">
        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" onclick="toggleMenu()">Dashboard</a></li>
        <li><a href="{{ route('admin.profile.edit') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" onclick="toggleMenu()">Profile</a></li>
        <li><a href="{{ route('admin.education.index') }}" class="{{ request()->routeIs('admin.education.*') ? 'active' : '' }}" onclick="toggleMenu()">Education</a></li>
        <li><a href="{{ route('admin.careers.index') }}" class="{{ request()->routeIs('admin.careers.*') ? 'active' : '' }}" onclick="toggleMenu()">Careers</a></li>
        <li><a href="{{ route('admin.skills.index') }}" class="{{ request()->routeIs('admin.skills.*') ? 'active' : '' }}" onclick="toggleMenu()">Skills</a></li>
        <li><a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}" onclick="toggleMenu()">Blogs</a></li>
        <li><a href="{{ url('/') }}" target="_blank">Live Site ↗</a></li>
      </ul>
      <div class="signout-box">
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-danger" style="width: 100%;">Sign Out</button>
        </form>
      </div>
    </div>
  </aside>

  <main>
    @if(session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
  </main>

  <!-- Floating Back to Top Button -->
  <a href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="back-to-top" title="Kembali ke atas">↑</a>

</body>
</html>
