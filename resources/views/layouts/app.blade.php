<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Boutique - @yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        nav { background: #2c3e50; padding: 15px; }
        nav a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .container { padding: 30px; max-width: 1000px; margin: auto; background: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 8px 14px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; }
        .btn-primary { background: #3498db; }
        .btn-warning { background: #f39c12; }
        .btn-danger { background: #e74c3c; }
        .btn-success { background: #27ae60; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        form input, form textarea { width: 100%; padding: 8px; margin-bottom: 12px; box-sizing: border-box; }
        form label { font-weight: bold; }
    </style>
</head>
<body>

<nav>
    <a href="/clients">Clients</a>
    <a href="/produits">Produits</a>
    <a href="/commandes">Commandes</a>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>