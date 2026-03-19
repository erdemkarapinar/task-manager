<link href="{{ asset('css/auth.css') }}" rel="stylesheet">
<div class="auth-container">
    <form method="POST" action="/register">
        @csrf
        <input type="text" name="name" placeholder="Adınız">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Şifre">
        <input type="password" name="password_confirmation" placeholder="Şifre Tekrar">
        <button type="submit">Kayıt Ol</button>
        <button type="button" onclick="window.location.href='/login'">Giriş Yap</button>
    </form>
</div>

