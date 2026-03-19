<link href="{{ asset('css/auth.css') }}" rel="stylesheet">
<div class="auth-container">
    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Şifre">
        <button type="submit">Giriş Yap</button>
        <button type="button" onclick="window.location.href='/register'">Kayıt Ol</button>
    </form>
</div>

