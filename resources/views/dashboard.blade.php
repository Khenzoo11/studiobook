
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - StudioBook</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }
        h1 { color: #1e293b; }
        .role { color: #2563eb; font-weight: bold; }
        button {
            background: #dc2626;
            color: white;
            padding: 10px 20px;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dashboard User StudioBook</h1>

        <p>Selamat datang, {{ auth()->user()->name }}!</p>
        <p class="role">Anda login sebagai User.</p>

        <hr>

        <h3>Selamat Datang di StudioBook</h3>
        <p>Di sini Anda dapat melihat informasi dan melakukan pemesanan studio musik.</p>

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
