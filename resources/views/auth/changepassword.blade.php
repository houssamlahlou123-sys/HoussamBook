@extends('layouts.masterAuth')
@section('image',  asset('images/bg-lgn3.png') )
@section('title', 'change-password')
@section('page-context','Create a strong new password and get right back to your feed.')

@section('contentAuth')
    <div class="login-box form-box psw">
        <div class="profile-grid row g-4 align-items-start">

    

   
    <div class="col-12 col-lg-12">
        <div class="profile-form-section">
            <div class="profile-section-header">
                <h3>Change Password</h3>
                <p>Enter the new password </p>
            </div>

            <form action="{{ route('email.changePassword') }}" method="POST">
                @csrf
                @method('PUT')

               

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
                        <i class="bi bi-shield-check me-1"></i> Update Password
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
    </div>
    @endsection