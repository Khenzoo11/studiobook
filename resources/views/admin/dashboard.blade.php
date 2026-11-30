
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - StudioBook</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
        }
        h1 { color: #1e293b; }
        .role { color: #059669; font-weight: bold; }
        button {
            padding: 10px 20px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dashboard Admin StudioBook</h1>

        <p>Selamat datang, {{ auth()->user()->name }}!</p>
        <p class="role">Anda login sebagai Administrator.</p>

        <hr>

        <h3>Panel Administrator</h3>
        <p>Selamat datang di sistem manajemen pemesanan studio musik StudioBook.</p>

        <p>
            <a href="{{ route('profile.edit') }}">Kelola Profil</a>
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
