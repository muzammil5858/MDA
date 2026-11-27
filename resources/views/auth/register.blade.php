<x-guest-layout>
@include('auth.portal-styles')
<main class="auth-portal">
    @include('auth.brand')
    <section class="auth-card">
        <h1 id="signupTitle">Ownership Verification</h1>
        <p id="signupSubtitle" class="auth-description">Enter your CNIC to verify your current ownership record</p>
        @if($errors->any())<div class="auth-feedback auth-feedback--error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @include('auth.property-signup')
        <p class="auth-signup-links">Already registered? <a href="{{ route('login') }}" class="auth-link">Sign in</a></p>
    </section>
    <footer class="auth-footer"><p>&copy; {{ now()->year }} Mirpur Development Authority</p><small>All Rights Reserved</small></footer>
</main>
</x-guest-layout>
