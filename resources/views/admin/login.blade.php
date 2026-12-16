<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login — Cloud Strife Portfolio</title>
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: #0d1117;
      color: #c9d1d9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-card {
      background: #161b22;
      border: 1px solid #30363d;
      padding: 30px;
      border-radius: 8px;
      width: 340px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.5);
    }
    h2 { margin-top: 0; font-size: 22px; color: #fff; text-align: center; }
    .form-group { margin-bottom: 16px; }
    label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; }
    input[type="email"], input[type="password"] {
      width: 100%;
      padding: 10px;
      background: #0d1117;
      border: 1px solid #30363d;
      color: #c9d1d9;
      border-radius: 6px;
      box-sizing: border-box;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #238636;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
    }
    button:hover { background: #2ea043; }
    .error { color: #f85149; font-size: 13px; margin-top: 5px; }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>Admin Login</h2>
    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email', 'admin@aju.web.id') }}" required autofocus>
        @error('email')<div class="error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit">Sign In</button>
    </form>
    <div style="text-align: center; margin-top: 15px;">
      <a href="/" style="color: #58a6ff; font-size: 13px; text-decoration: none;">← Back to Public Profile</a>
    </div>
  </div>
</body>
</html>
