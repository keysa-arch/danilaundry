<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DaniLaundry</title>

```
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f4f7fb;
        font-family: sans-serif;
    }

    .card-box {
        max-width: 380px;
        margin: auto;
        margin-top: 10%;
        padding: 30px;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        text-align: center;
    }

    .logo {
        width: 70px;
        margin-bottom: 15px;
    }

    .brand {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .tagline {
        font-size: 13px;
        color: #888;
        margin-bottom: 25px;
    }

    .btn-primary {
        border-radius: 25px;
    }

    .btn-outline-primary {
        border-radius: 25px;
    }

    .footer {
        font-size: 12px;
        color: #aaa;
        margin-top: 20px;
    }
</style>
```

</head>

<body>

```
<div class="card-box">

    <img src="{{ asset('vendor/adminlte/dist/img/logo.png') }}" class="logo">

    <div class="brand">DaniLaundry</div>
    <div class="tagline">Clean • Fresh • Care</div>

    <a href="{{ route('register') }}" class="btn btn-primary w-100 mb-2">
        Daftar
    </a>

    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
        Login
    </a>

    <div class="footer">
        © 2025 DaniLaundry
    </div>

</div>
```

</body>
</html>
