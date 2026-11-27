<x-guest-layout>
    @include('auth.signup-styles')
    <dialog id="initialPasswordDialog" class="signup-dialog" aria-labelledby="initialPasswordTitle">
        <div class="signup-dialog-content">
            <h2 id="initialPasswordTitle">Set your password</h2>
            <p class="signup-help">Replace your temporary password to continue to One Window.</p>
            @if($errors->any())<p class="signup-error" role="alert">{{ $errors->first() }}</p>@endif
            <form method="POST" action="{{ route('password.initial.update') }}">
                @csrf
                <label for="initialPassword">New password</label>
                <input id="initialPassword" name="password" class="modern-input" type="password" minlength="8" autocomplete="new-password" required>
                <label for="initialPasswordConfirm">Confirm password</label>
                <input id="initialPasswordConfirm" name="password_confirmation" class="modern-input" type="password" minlength="8" autocomplete="new-password" required>
                <button type="submit" class="btn-register-submit">Change Password &amp; Continue</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="signup-text-button" type="submit">Sign out</button></form>
        </div>
    </dialog>
    <script>
        const initialPasswordDialog = document.getElementById('initialPasswordDialog');
        initialPasswordDialog.addEventListener('cancel', event => event.preventDefault());
        initialPasswordDialog.showModal();
        document.getElementById('initialPassword').focus();
    </script>
</x-guest-layout>
