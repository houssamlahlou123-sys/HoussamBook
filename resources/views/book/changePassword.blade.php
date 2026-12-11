@extends('layouts.masterProfile')

@section('profileContent')
<div class="profile-grid row g-4 align-items-start">

    <div class="col-12 col-lg-4">
        <div class="profile-sidebar security-sidebar text-start align-items-start">
            <div class="security-icon-badge">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h4 class="profile-user-name mt-3">Password Security</h4>
            <p class="security-desc">
                Keep your HoussamBook account safe by choosing a strong password you don't use anywhere else.
            </p>

            <ul class="security-tips">
                <li>
                    <i class="bi bi-check2-circle"></i>
                    <span>Use at least 8 characters</span>
                </li>
                <li>
                    <i class="bi bi-check2-circle"></i>
                    <span>Mix uppercase, lowercase & numbers</span>
                </li>
                <li>
                    <i class="bi bi-check2-circle"></i>
                    <span>Avoid using personal info or old passwords</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- الجهة اليمنى: فورم تغيير كلمة المرور -->
    <div class="col-12 col-lg-8">
        <div class="profile-form-section">
            <div class="profile-section-header">
                <h3>Change Password</h3>
                <p>Enter your current password and choose a new one to update your credentials.</p>
            </div>

            <form action="{{ route('profile.changePassword') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Current Password -->
                <div class="mb-3">
                    <label for="current_password" class="form-label profile-label">Current Password</label>
                    <div class="password-input-wrap">
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="form-control custom-input @error('current_password') is-invalid @enderror"
                            placeholder="Enter your current password"
                            required
                        >
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label mb-0"></label>
                            <a href="{{ route('email.email') }}" role="button" class="forgot-link">Forgot password?</a>
                        </div>
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('current_password', this)" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        @foreach($errors->get('current_password') as $message)
                            <div class="field-error">
                                <i class="bi bi-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @endforeach
                    @enderror
                </div>

                <!-- New Password & Confirm New Password -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label profile-label">New Password</label>
                        <div class="password-input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control custom-input @error('password') is-invalid @enderror"
                                placeholder="••••••••••"
                                required
                                oncopy="return false;" 
                                oncut="return false;"
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password', this)" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            @foreach ($errors->get('password') as $message)
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @endforeach
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label profile-label">Confirm New Password</label>
                        <div class="password-input-wrap">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control custom-input @error('password_confirmation') is-invalid @enderror"
                                placeholder="••••••••••"
                                required
                                oncopy="return false;" 
                                oncut="return false;"
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', this)" aria-label="Toggle password visibility" >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            @foreach ($errors->get('password_confirmation') as $message)
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @endforeach
                        @enderror
                    </div>
                </div>

                <!-- زر التحديث -->
                <div class="profile-form-actions">
                    <button type="submit" class="btn btn-profile-save">
                        <i class="bi bi-shield-check me-1"></i> Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endsection