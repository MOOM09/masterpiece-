<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Administration | Visit Jordan</title>
<link rel="stylesheet" href="{{ asset('admin/login.css') }}">
</head>
<body>
<main class="admin-login">
<div class="brand">visit <strong>JORDAN</strong><span>ADMINISTRATION</span></div>
<h1>Administrator sign in</h1>
<p>Authorized staff only. Sign in to manage Visit Jordan.</p>
@if($errors->any()) <div class="error" role="alert">{{ $errors->first() }}</div> @endif
<form method="POST" action="{{ route('admin.login.store') }}">
@csrf
<label for="email">Email address</label>
<input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
<label for="password">Password</label>
<input id="password" name="password" type="password" autocomplete="current-password" required>
<label class="remember"><input name="remember" type="checkbox" value="1" @checked(old('remember'))> Remember me</label>
<button type="submit">Log in</button>
</form>
<a class="back" href="{{ route('home') }}">Return to Visit Jordan</a>
</main>
</body>
</html>
