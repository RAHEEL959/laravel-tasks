<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f3f4f6; color: #333; }
        nav { background: #1e3a5f; color: white; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; text-decoration: none; font-weight: bold; }
        nav form button { background: #e74c3c; color: white; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 16px; }
        .card { background: white; border-radius: 8px; padding: 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .btn { display: inline-block; padding: 8px 18px; border-radius: 4px; text-decoration: none; font-size: 14px; cursor: pointer; border: none; }
        .btn-primary { background: #1e3a5f; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px 16px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px 16px; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; }
        form.inline { display: inline; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 4px; font-weight: 600; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 14px; }
        textarea { height: 120px; resize: vertical; }
        .error { color: #e74c3c; font-size: 13px; margin-top: 4px; }
        h2 { margin-bottom: 20px; }
        .mt-16 { margin-top: 16px; }
    </style>
</head>
<body>
@auth
<nav>
    <a href="#">Post System</a>
    <div style="display:flex;align-items:center;gap:16px;">
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <a href="{{ route('posts.create') }}" class="btn btn-primary" style="font-size:13px;">+ New Post</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>
@endauth
<div class="container">
    @yield('content')
</div>
</body>
</html>
