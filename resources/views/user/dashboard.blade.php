
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - StudioBook</title>
</head>
<body>
    <h1>Dashboard User StudioBook</h1>

    <p>Selamat datang, {{ auth()->user()->name }}!</p>
    <p>Anda login sebagai User.</p>

    <a href="{{ route('profile.edit') }}">Kelola Profil</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
