<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            OTP &amp; Temporary Passwords
        </h2>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="alert alert-warning" role="alert">
            These credentials are sensitive. Share them only with the matching person and do not leave this page visible.
            OTPs are shown only while unverified and unexpired. Temporary passwords are shown only while they remain the user's current password.
        </div>

        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Active verification OTPs ({{ $otps->count() }})</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>CNIC</th>
                            <th>Phone number</th>
                            <th>OTP</th>
                            <th>Expires at</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($otps as $otp)
                            <tr>
                                <td>{{ $otp->cnic ?? '—' }}</td>
                                <td>{{ $otp->phone_no ?: 'Email only' }}</td>
                                <td><strong>{{ $otp->otp }}</strong></td>
                                <td>{{ \Illuminate\Support\Carbon::parse($otp->expires_at)->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No active, unverified OTPs.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-success card-outline mt-4">
            <div class="card-header">
                <h3 class="card-title">Current temporary login passwords ({{ $temporaryPasswords->count() }})</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>CNIC</th>
                            <th>Phone number</th>
                            <th>Temporary password</th>
                            <th>Generated at</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($temporaryPasswords as $loginRequest)
                            <tr>
                                <td>{{ $loginRequest->user_name }}</td>
                                <td>{{ $loginRequest->cnic }}</td>
                                <td>{{ $loginRequest->phone_no }}</td>
                                <td><strong>{{ $loginRequest->display_temporary_password }}</strong></td>
                               
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No current temporary passwords are available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
