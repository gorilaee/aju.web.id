<!doctype html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $profile->full_name ?? 'Cloud Strife' }}</title>
  <style>
    :root {
      --bg: #ffffff;
      --text: #111111;
      --muted: #586069;
      --border: #eaeaea;
      --timeline-line: #d1d5db;
      --dot-bg: #ffffff;
      --link-color: #0366d6;
      --code-color: #4b5563;
    }
    html.dark {
      --bg: #0d1117;
      --text: #c9d1d9;
      --muted: #8b949e;
      --border: #30363d;
      --timeline-line: #30363d;
      --dot-bg: #0d1117;
      --link-color: #58a6ff;
      --code-color: #8b949e;
    }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      color: var(--text);
      background-color: var(--bg);
      max-width: 740px;
      margin: 50px auto;
      padding: 0 20px;
      line-height: 1.6;
      font-size: 16px;
      transition: background-color 0.2s, color 0.2s;
    }
    .profile-container {
      text-align: center;
      margin-bottom: 35px;
      position: relative;
    }
    .profile-pic {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      background: linear-gradient(135deg, #2b6cb0 0%, #2c5282 100%);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      border: 3px solid var(--border);
      margin-bottom: 15px;
      cursor: pointer;
      transition: transform 0.2s;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }
    .profile-pic:hover {
      transform: scale(1.03);
    }
    .profile-pic img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top;
    }
    h1 {
      font-size: 30px;
      font-weight: 700;
      margin: 0 0 8px 0;
      letter-spacing: -0.5px;
    }
    h2 {
      font-size: 20px;
      font-weight: 700;
      margin-top: 45px;
      margin-bottom: 25px;
      letter-spacing: -0.3px;
      border-bottom: 1px solid var(--border);
      padding-bottom: 6px;
    }
    p {
      margin: 0 0 16px 0;
    }
    a {
      color: var(--link-color);
      text-decoration: none;
    }
    a:hover {
      opacity: 0.8;
    }
    .links {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 16px;
      margin-top: 12px;
      color: var(--muted);
    }
    .links a {
      color: var(--text);
      display: inline-flex;
      align-items: center;
      transition: color 0.2s;
    }
    .links a:hover {
      color: var(--link-color);
    }
    .muted {
      color: var(--muted);
      font-size: 14px;
    }

    /* Theme Switcher Button */
    .theme-switch {
      position: absolute;
      top: 0;
      right: 0;
      background: var(--border);
      border: none;
      color: var(--text);
      width: 36px;
      height: 36px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      transition: background 0.2s, transform 0.2s;
    }
    .theme-switch:hover {
      transform: scale(1.1);
    }

    /* Professional Vertical Timeline Layout */
    .timeline-wrapper {
      position: relative;
      margin-top: 20px;
    }
    .timeline-wrapper::before {
      content: '';
      position: absolute;
      left: 115px;
      top: 8px;
      bottom: 8px;
      width: 2px;
      background: var(--timeline-line);
    }
    .timeline-row {
      display: flex;
      margin-bottom: 32px;
      position: relative;
    }
    .timeline-left {
      width: 100px;
      text-align: right;
      padding-right: 25px;
      font-family: monospace;
      font-size: 13px;
      font-weight: 600;
      color: var(--code-color);
      padding-top: 2px;
      flex-shrink: 0;
    }
    .timeline-right {
      flex-grow: 1;
      padding-left: 30px;
      position: relative;
    }
    .timeline-dot {
      position: absolute;
      left: -6px;
      top: 6px;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: var(--dot-bg);
      border: 2px solid var(--link-color);
    }
    .milestone-title {
      font-weight: 600;
      font-size: 16px;
      color: var(--text);
      margin-bottom: 2px;
    }
    .milestone-company {
      font-size: 14px;
      color: var(--link-color);
      font-weight: 500;
      margin-bottom: 6px;
    }
    .milestone-desc {
      font-size: 14px;
      color: var(--text);
      opacity: 0.85;
      line-height: 1.5;
    }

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
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      text-decoration: none;
      font-size: 18px;
      transition: background 0.2s, transform 0.2s;
      z-index: 100;
    }
    .back-to-top:hover {
      background: var(--link-color);
      color: #fff;
      transform: translateY(-2px);
    }
  </style>
  <script>
    if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    }

    function updateThemeIcons() {
      const isDark = document.documentElement.classList.contains('dark');
      const lightIcon = document.querySelector('.light-icon');
      const darkIcon = document.querySelector('.dark-icon');
      if (lightIcon && darkIcon) {
        if (isDark) {
          lightIcon.style.display = 'none';
          darkIcon.style.display = 'inline';
        } else {
          lightIcon.style.display = 'inline';
          darkIcon.style.display = 'none';
        }
      }
    }

    window.addEventListener('DOMContentLoaded', updateThemeIcons);

    function toggleTheme() {
      const html = document.documentElement;
      if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        localStorage.setItem('theme', 'light');
      } else {
        html.classList.add('dark');
        localStorage.setItem('theme', 'dark');
      }
      updateThemeIcons();
    }
  </script>
</head>
<body id="top">

  <div class="profile-container">
    <button onclick="toggleTheme()" class="theme-switch" title="Toggle Light/Dark Theme">
      <span class="light-icon">🌙</span>
      <span class="dark-icon" style="display:none;">☀️</span>
    </button>

    <a href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="profile-pic" title="Kembali ke atas">
      @if(!empty($profile->avatar))
        <img src="{{ asset($profile->avatar) }}" alt="{{ $profile->full_name }}" />
      @else
        <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ urlencode($profile->full_name ?? 'Cloud') }}" alt="{{ $profile->full_name ?? 'Cloud Strife' }}" />
      @endif
    </a>
    <h1>{{ $profile->full_name ?? 'Cloud Strife' }}</h1>
    <div class="links">
      <!-- Email SVG Icon -->
      <a href="mailto:{{ $profile->email ?? '' }}" title="Email">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
      </a>
      <!-- GitHub Logo SVG -->
      <a href="https://github.com" target="_blank" title="GitHub">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
      </a>
      <!-- LinkedIn Logo SVG -->
      <a href="https://linkedin.com" target="_blank" title="LinkedIn">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
      </a>
      <!-- Timeline Anchor SVG -->
      <a href="#timeline" title="Timeline">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
      </a>
      <!-- Blog Anchor SVG -->
      <a href="#blog" title="Blog">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
      </a>
    </div>
  </div>

  <p>
    {{ $profile->summary ?? 'Elite Mercenary and former SOLDIER 1st Class with extensive hands-on experience in high-stakes combat operations, tactical swordplay, reactor infiltration, and anti-corporate resistance leadership.' }}
  </p>

  <h2 id="timeline">Life & Career Timeline</h2>
  <div class="timeline-wrapper">
    @foreach($timeline as $item)
    <div class="timeline-row">
      <div class="timeline-left">{{ $item['icon'] }} {{ $item['year_display'] }}</div>
      <div class="timeline-right">
        <div class="timeline-dot"></div>
        <div class="milestone-title">{{ $item['title'] }}</div>
        <div class="milestone-company">{{ $item['institution'] }}</div>
        <div class="milestone-desc">{{ $item['description'] }}</div>
        @if(!empty($item['tools']))
        <div class="muted" style="font-size: 12px; font-family: monospace; margin-top: 4px;">Gear: {{ $item['tools'] }}</div>
        @endif
      </div>
    </div>
    @endforeach
  </div>

  <h2>Technical Skills</h2>
  <div style="margin-left: 20px;">
    @foreach($skills as $skill)
    <p style="margin-bottom: 8px; font-size: 14px;">
      ⚡ <strong>{{ $skill->category ?? '' }}:</strong> <span class="muted">{{ $skill->skills_list }}</span>
    </p>
    @endforeach
  </div>

  <h2 id="blog">Writing</h2>
  <div class="timeline-wrapper">
    @foreach($posts as $post)
    <div class="timeline-row">
      <div class="timeline-left">📝 {{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('Y') : '2026' }}</div>
      <div class="timeline-right">
        <div class="timeline-dot"></div>
        <div class="milestone-title"><a href="#">{{ $post->title }}</a></div>
        <div style="margin: 3px 0 6px 0;">
          <div style="font-size: 12px; color: var(--muted); font-weight: 500;">By Cloud Strife</div>
          <div style="font-size: 11px; color: var(--muted); opacity: 0.8;">{{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('d M Y, H:i') : '16 Dec 2026, 10:00' }}</div>
        </div>
        <div class="milestone-desc">{{ $post->content }}</div>
      </div>
    </div>
    @endforeach
  </div>

  <div style="margin-top: 60px; border-top: 1px solid var(--border); padding-top: 20px; text-align: center; margin-bottom: 40px;" class="muted">
    © {{ date('Y') }} Cloud Strife
  </div>

  <!-- Floating Back to Top Button -->
  <a href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="back-to-top" title="Kembali ke atas">↑</a>

</body>
</html>
