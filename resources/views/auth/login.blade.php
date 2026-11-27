<x-guest-layout>
@include('auth.portal-styles')
<main class="auth-portal auth-portal--signin">
    @include('auth.brand')
    <section class="auth-card" aria-label="Sign in">
        <div class="auth-authorized"><strong><i class="fas fa-shield-alt" aria-hidden="true"></i> Authorized Users Only</strong><p>For registered users who have received their login credentials.</p></div>
        <p class="auth-signin-intro">Enter your Email or CNIC &amp; Password to access your account</p>
        @if($errors->any())<div class="auth-feedback auth-feedback--error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if(session('status'))<p class="auth-feedback" role="status">{{ session('status') }}</p>@endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field-group">
                <label class="modern-label" for="loginCnic"><i class="far fa-user" aria-hidden="true"></i> Email or CNIC</label>
                <div class="auth-input"><i class="far fa-id-card" aria-hidden="true"></i><input id="loginCnic" class="modern-input" name="login" type="text" value="{{ old('login') }}" required maxlength="254" autocapitalize="none" spellcheck="false" autocomplete="username" placeholder="Email address or CNIC"></div>
            </div>
            <div class="field-group">
                <label class="modern-label" for="loginPassword"><i class="fas fa-lock" aria-hidden="true"></i> Password</label>
                <div class="auth-input">
                    <i class="fas fa-lock" aria-hidden="true"></i>
                    <input id="loginPassword" class="modern-input auth-password-input" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password">
                    <button type="button" id="toggleLoginPassword" class="auth-password-toggle" aria-label="Show password" aria-pressed="false"><i class="far fa-eye-slash" aria-hidden="true"></i></button>
                </div>
            </div>
            <div class="field-group">
                <label class="modern-label auth-security-label" for="loginCaptcha">Security check</label>
                <div class="auth-captcha">
                    <input id="loginCaptcha" class="modern-input" name="captcha" required autocomplete="off" placeholder="Enter code">
                    <img id="loginCaptchaImage" src="{{ route('captcha.generate') }}?t={{ time() }}" alt="Security verification code">
                    <button type="button" id="refreshLoginCaptcha" class="auth-captcha-refresh" aria-label="Refresh security code"><i class="fas fa-sync-alt" aria-hidden="true"></i></button>
                </div>
            </div>
            <div class="auth-options">
                <label class="auth-remember"><input name="remember" type="checkbox" value="1" @checked(old('remember'))> Remember Me</label>
                <a class="auth-link" href="{{ route('password.request') }}">Forgot Password?</a>
            </div>
            <button type="submit" class="auth-primary">Login <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
        </form>
        <div class="auth-divider">New User?</div>
        <p class="auth-register-copy">If you are an MDA property owner and haven't registered yet,</p>
        <a class="auth-register-link" href="{{ route('register') }}">Register Now</a>
    </section>
    <footer class="auth-footer"><p>Mirpur Development Authority</p><small>&copy; {{ now()->year }} All Rights Reserved</small></footer>
</main>
<script>
document.getElementById('loginCnic').addEventListener('input', event => {
    if (/^[0-9]+$/.test(event.target.value)) {
        event.target.value = event.target.value.slice(0, 13);
    }
});
document.getElementById('toggleLoginPassword').addEventListener('click', function () {
    const input = document.getElementById('loginPassword');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    this.setAttribute('aria-pressed', String(show));
    this.querySelector('i').className = show ? 'far fa-eye' : 'far fa-eye-slash';
});
document.getElementById('refreshLoginCaptcha').addEventListener('click', () => {
    document.getElementById('loginCaptchaImage').src = @json(route('captcha.generate')) + '?t=' + Date.now();
});
</script>
</x-guest-layout>
