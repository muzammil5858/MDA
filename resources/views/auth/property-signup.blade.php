<div id="propertySignup">
    <form id="signupCnicForm" method="POST" action="{{ route('register.check') }}">
        @csrf
        <div class="field-group">
            <label class="modern-label" for="reg-cnic"><i class="far fa-id-card" aria-hidden="true"></i> CNIC Number</label>
            <div class="auth-input"><i class="fas fa-user" aria-hidden="true"></i><input id="reg-cnic" class="modern-input" type="text" name="cnic" required inputmode="numeric" pattern="[0-9]{1,13}" maxlength="13" title="Enter up to 13 CNIC digits." autocomplete="off" placeholder="XXXXXXXXXXXXX"></div>
        </div>
        <button type="submit" id="signupCheck" class="btn-register-submit"><i class="fas fa-search" aria-hidden="true"></i> Check Record</button>
    </form>

    <section id="signupAccessStatus" hidden>
        <div class="auth-cnic-banner"><i class="fas fa-check-circle" aria-hidden="true"></i><strong>Verified CNIC: <span id="signupVerifiedCnic"></span></strong></div>
        <div class="auth-access-status">
            <h2>Login Access Status</h2>
            <div class="auth-access-icon"><i class="fas fa-info-circle" aria-hidden="true"></i></div>
            <h3 id="signupAccessLabel">No Login Access</h3>
            <p id="signupAccessCopy">You don't have authorized login access yet. Request access to view your complete details.</p>
            <button type="button" id="signupRequestAccess" class="auth-access-button"><i class="fas fa-lock" aria-hidden="true"></i> Request Login Access</button>
            <div class="auth-admin-note"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Admin will provide login credentials after verification.</span></div>
            <button type="button" id="signupEditCnic" class="signup-text-button">Change CNIC</button>
        </div>
    </section>
    <p id="signupMessage" class="signup-message" role="status"></p>
</div>

<dialog id="signupAccessDialog" class="signup-dialog auth-access-dialog" aria-labelledby="signupAccessTitle">
    <div class="signup-dialog-content">
        <div class="auth-access-modal-header">
            <h2 id="signupAccessTitle"><i class="fas fa-lock" aria-hidden="true"></i> Request Login Access</h2>
            <button type="button" id="signupCloseAccess" class="auth-modal-close" aria-label="Close request login access">&times;</button>
        </div>
        <p class="signup-help">Enter your phone number and optional email to request authorized login access.</p>
        <div class="auth-cnic-banner"><i class="fas fa-user" aria-hidden="true"></i><strong>CNIC: <span id="signupDisplayCnic"></span></strong></div>
        <form id="signupContactForm" method="POST" action="{{ route('register.otp') }}">
            @csrf
            <div class="field-group">
                <label for="reg-phone">Phone Number *</label>
                <div class="auth-input"><i class="fas fa-phone-alt" aria-hidden="true"></i><input id="reg-phone" class="modern-input" type="tel" name="phone_no" required inputmode="numeric" pattern="[0-9]{11}" maxlength="11" autocomplete="tel" placeholder="Enter your 11-digit phone number"></div>
            </div>
            <div class="field-group">
                <label for="reg-email">Email Address (Optional)</label>
                <div class="auth-input"><i class="fas fa-envelope" aria-hidden="true"></i><input id="reg-email" class="modern-input" type="email" name="email" autocomplete="email" maxlength="255" placeholder="Enter your email address"></div>
            </div>
            <div class="auth-review-note"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Admin will review your request and provide login credentials via SMS/Email after verification.</span></div>
            <p id="signupContactError" class="signup-error" role="status"></p>
            <button type="submit" id="signupSend" class="btn-register-submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit Request</button>
        </form>
    </div>
</dialog>

<dialog id="signupOtpDialog" class="signup-dialog" aria-labelledby="signupOtpTitle">
    <div class="signup-dialog-content">
        <h2 id="signupOtpTitle">Verify your OTP</h2>
        <p class="signup-help">Enter the code sent to your phone. If you provided an email, the same code is sent there too.</p>
        <p id="signupDelivery" class="signup-help"></p>
        <form id="signupOtpForm" action="{{ route('register.verify') }}" method="POST">
            @csrf
            <fieldset class="signup-otp-fieldset">
                <legend>6-digit code</legend>
                <div class="signup-otp-boxes">
                    @for($digit = 0; $digit < 6; $digit++)
                        <input id="signupOtpDigit{{ $digit }}" class="signup-otp-digit" type="text" inputmode="numeric" autocomplete="{{ $digit === 0 ? 'one-time-code' : 'off' }}" pattern="[0-9]" maxlength="1" aria-label="Digit {{ $digit + 1 }} of 6" required>
                    @endfor
                </div>
            </fieldset>
            <input id="signupOtp" name="otp" type="hidden">
            <p id="signupOtpError" class="signup-error" role="alert"></p>
            <button type="submit" id="signupVerify" class="btn-register-submit">Verify &amp; Submit Request</button>
        </form>
        <div class="signup-dialog-actions">
            <button type="button" id="signupResend" class="signup-text-button">Resend OTP</button>
            <button type="button" id="signupClose" class="signup-text-button">Close</button>
        </div>
    </div>
</dialog>
@include('auth.signup-styles')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const byId = id => document.getElementById(id);
    const cnicForm = byId('signupCnicForm');
    const contactForm = byId('signupContactForm');
    const otpForm = byId('signupOtpForm');
    const otpBoxes = Array.from(document.querySelectorAll('.signup-otp-digit'));
    const syncOtp = () => { byId('signupOtp').value = otpBoxes.map(box => box.value).join(''); };
    function fillOtp(value, start) {
        const digits = value.replace(/[^0-9]/g, '').slice(0, 6 - start);
        if (!digits) return;
        for (let index = start; index < otpBoxes.length; index++) {
            otpBoxes[index].value = digits[index - start] || '';
        }
        syncOtp();
        otpBoxes[Math.min(start + digits.length, 5)].focus();
    }
    otpBoxes.forEach((box, index) => {
        box.addEventListener('input', event => {
            const value = (event.data && event.data.length > 1 ? event.data : box.value).replace(/[^0-9]/g, '');
            if (value.length > 1) {
                fillOtp(value, index);
                return;
            }
            box.value = value.slice(0, 1);
            syncOtp();
            if (box.value && index < 5) otpBoxes[index + 1].focus();
        });
        box.addEventListener('paste', event => {
            event.preventDefault();
            fillOtp(event.clipboardData.getData('text'), index);
        });
        box.addEventListener('keydown', event => {
            if (event.key === 'Backspace' && !box.value && index > 0) {
                event.preventDefault();
                otpBoxes[index - 1].value = '';
                otpBoxes[index - 1].focus();
                syncOtp();
            }
            if (event.key === 'ArrowLeft' && index > 0) {
                event.preventDefault();
                otpBoxes[index - 1].focus();
            }
            if (event.key === 'ArrowRight' && index < 5) {
                event.preventDefault();
                otpBoxes[index + 1].focus();
            }
        });
        box.addEventListener('focus', () => box.select());
    });

    const dialog = byId('signupOtpDialog');
    const contactDialog = byId('signupAccessDialog');
    const message = byId('signupMessage');
    let checkedCnic = null;
    let contacts = null;
    let sending = false;

    async function post(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
            body: JSON.stringify(data),
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            const firstError = result.errors && Object.values(result.errors).flat()[0];
            throw new Error(firstError || result.message || 'Please try again.');
        }
        return result;
    }

    byId('reg-cnic').addEventListener('input', event => {
        const digits = event.target.value.replace(/[^0-9]/g, '').slice(0, 13);
        event.target.value = digits;
    });

    cnicForm.addEventListener('submit', async event => {
        event.preventDefault();
        const button = byId('signupCheck');
        checkedCnic = null;
        contacts = null;
        byId('signupAccessStatus').hidden = true;
        button.disabled = true;
        message.textContent = 'Checking current owner records…';
        try {
            const cnic = byId('reg-cnic').value.replace(/[^0-9]/g, '');
            const result = await post(cnicForm.action, { cnic });
            checkedCnic = cnic;
            if (byId('signupTitle')) byId('signupTitle').textContent = 'Login Access';
            if (byId('signupSubtitle')) byId('signupSubtitle').textContent = 'Your CNIC has been verified.';
            cnicForm.hidden = true;
            button.hidden = true;
            byId('reg-cnic').readOnly = true;
            byId('signupVerifiedCnic').textContent = cnic;
            byId('signupAccessStatus').hidden = false;
            byId('signupDisplayCnic').textContent = cnic;
            message.textContent = '';
        } catch (error) {
            message.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });

    byId('signupEditCnic').addEventListener('click', () => {
        checkedCnic = null;
        if (byId('signupTitle')) byId('signupTitle').textContent = 'Ownership Verification';
        if (byId('signupSubtitle')) byId('signupSubtitle').textContent = 'Enter your CNIC to verify your current ownership record';
        contacts = null;
        byId('reg-cnic').readOnly = false;
        byId('signupCheck').hidden = false;
        cnicForm.hidden = false;
        byId('signupAccessStatus').hidden = true;
        if (contactDialog.open) contactDialog.close();
        message.textContent = '';
        byId('reg-cnic').focus();
    });

    byId('signupRequestAccess').addEventListener('click', () => {
        byId('signupContactError').textContent = '';
        contactDialog.showModal();
        byId('reg-phone').focus();
    });
    byId('signupCloseAccess').addEventListener('click', () => contactDialog.close());

    contactForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (sending || !checkedCnic) return;
        sending = true;
        byId('signupSend').disabled = true;
        byId('signupResend').disabled = true;
        byId('signupEditCnic').disabled = true;
        byId('signupVerify').disabled = true;
        byId('signupContactError').textContent = 'Sending verification code…';
        try {
            const data = { cnic: checkedCnic, email: byId('reg-email').value.trim(), phone_no: byId('reg-phone').value.trim() };
            const result = await post(contactForm.action, data);
            contacts = data;
            byId('signupOtpError').textContent = '';
            otpBoxes.forEach(box => { box.value = ''; });
            syncOtp();
            const delivery = [result.sms_sent ? 'SMS sent.' : 'SMS delivery failed.'];
            if (data.email) delivery.push(result.email_sent ? 'Email sent.' : 'Email delivery failed.');
            byId('signupDelivery').textContent = delivery.join(' ');
            message.textContent = 'Enter your OTP to send the registration request.';
            if (contactDialog.open) contactDialog.close();
            if (!dialog.open) dialog.showModal();
            otpBoxes[0].focus();
        } catch (error) {
            message.textContent = error.message;
            byId('signupContactError').textContent = error.message;
            if (dialog.open) byId('signupOtpError').textContent = error.message;
        } finally {
            sending = false;
            byId('signupSend').disabled = false;
            byId('signupResend').disabled = false;
            byId('signupEditCnic').disabled = false;
            byId('signupVerify').disabled = false;
        }
    });

    otpForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (!contacts) return;
        syncOtp();
        if (!/^[0-9]{6}$/.test(byId('signupOtp').value)) {
            byId('signupOtpError').textContent = 'Enter all 6 OTP digits.';
            return;
        }
        byId('signupVerify').disabled = true;
        byId('signupResend').disabled = true;
        byId('signupOtpError').textContent = '';
        try {
            const result = await post(otpForm.action, { ...contacts, otp: byId('signupOtp').value });
            dialog.close();
            cnicForm.hidden = true;
            byId('signupRequestAccess').hidden = true;
            byId('signupEditCnic').hidden = true;
            byId('signupAccessStatus').dataset.state = 'pending';
            byId('signupAccessLabel').textContent = 'Request Pending';
            byId('signupAccessCopy').textContent = result.message;
            message.textContent = '';
        } catch (error) {
            byId('signupOtpError').textContent = error.message;
        } finally {
            byId('signupVerify').disabled = false;
            byId('signupResend').disabled = false;
        }
    });
    byId('signupResend').addEventListener('click', () => contactForm.requestSubmit());
    byId('signupClose').addEventListener('click', () => dialog.close());
});
</script>
